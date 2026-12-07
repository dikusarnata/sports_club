
<?php
session_start();

/*
|--------------------------------------------------------------------------
| 1. ПІДКЛЮЧЕННЯ ДО БАЗИ ДАНИХ
|--------------------------------------------------------------------------
| Замініть db.php на назву вашого реального файлу підключення.
| Файл повинен створювати PDO-з'єднання у змінній $pdo.
*/

require_once __DIR__ . '/db.php';

if (!isset($pdo) || !($pdo instanceof PDO)) {
    die('Помилка: PDO-з’єднання з базою даних не знайдено.');
}

$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

/*
|--------------------------------------------------------------------------
| 2. ПЕРЕВІРКА АДМІНІСТРАТОРА
|--------------------------------------------------------------------------
| Якщо у вашій системі інші назви сесійних змінних,
| адаптуйте цю перевірку.
*/

$role = $_SESSION['role'] ?? $_SESSION['user_role'] ?? '';

$isAdmin = (
    $role === 'admin' ||
    $role === 'administrator' ||
    !empty($_SESSION['is_admin'])
);

if (!$isAdmin) {
    http_response_code(403);
    exit('Доступ заборонено. Тільки адміністратор може керувати подіями.');
}

/*
|--------------------------------------------------------------------------
| 3. НАЛАШТУВАННЯ
|--------------------------------------------------------------------------
*/

$eventTypes = [
    'Змагання',
    'Ігри та матчі',
    'Свята клубу',
    'Важливі події',
    'Загальні збори'
];

$colors = [
    'Змагання'       => '#dc3545',
    'Ігри та матчі'  => '#fd7e14',
    'Свята клубу'    => '#198754',
    'Важливі події'  => '#ffc107',
    'Загальні збори' => '#0d6efd'
];

$months = [
    1 => 'Січень',
    2 => 'Лютий',
    3 => 'Березень',
    4 => 'Квітень',
    5 => 'Травень',
    6 => 'Червень',
    7 => 'Липень',
    8 => 'Серпень',
    9 => 'Вересень',
    10 => 'Жовтень',
    11 => 'Листопад',
    12 => 'Грудень'
];

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function redirectCalendar($year, $month) {
    header(
        'Location: dmin_calendar.php?year=' .
        (int)$year . '&month=' . (int)$month
    );
    exit;
}

/*
|--------------------------------------------------------------------------
| 4. CSRF-ЗАХИСТ
|--------------------------------------------------------------------------
*/

if (empty($_SESSION['calendar_csrf'])) {
    $_SESSION['calendar_csrf'] = bin2hex(random_bytes(32));
}

$csrf = $_SESSION['calendar_csrf'];

/*
|--------------------------------------------------------------------------
| 5. РІК ТА МІСЯЦЬ
|--------------------------------------------------------------------------
*/

$year = filter_input(INPUT_GET, 'year', FILTER_VALIDATE_INT);
$month = filter_input(INPUT_GET, 'month', FILTER_VALIDATE_INT);

$year = $year ?: (int)date('Y');
$month = $month ?: (int)date('n');

if ($year < 2000 || $year > 2100) {
    $year = (int)date('Y');
}

if ($month < 1 || $month > 12) {
    $month = (int)date('n');
}

$firstDay = new DateTimeImmutable(
    sprintf('%04d-%02d-01', $year, $month)
);

$daysInMonth = (int)$firstDay->format('t');

// Понеділок = 0, неділя = 6
$startOffset = (int)$firstDay->format('N') - 1;

$today = date('Y-m-d');

/*
|--------------------------------------------------------------------------
| 6. СПИСОК КОМАНД
|--------------------------------------------------------------------------
| Назву команди визначаємо автоматично серед поширених назв колонок.
*/

$teams = [];
$teamNameColumn = null;

try {
    $columns = $pdo->query("SHOW COLUMNS FROM teams")->fetchAll();

    $columnNames = array_column($columns, 'Field');

    foreach (['name', 'team_name', 'title', 'team'] as $candidate) {
        if (in_array($candidate, $columnNames, true)) {
            $teamNameColumn = $candidate;
            break;
        }
    }

    if (in_array('id', $columnNames, true) && $teamNameColumn) {
        $sql = "SELECT id, `$teamNameColumn` AS team_name
                FROM teams
                ORDER BY `$teamNameColumn`";

        $teams = $pdo->query($sql)->fetchAll();
    }

} catch (PDOException $e) {
    $teams = [];
}

/*
|--------------------------------------------------------------------------
| 7. ОБРОБКА ФОРМ
|--------------------------------------------------------------------------
*/

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (
        !isset($_POST['csrf']) ||
        !hash_equals($csrf, $_POST['csrf'])
    ) {
        die('Помилка безпеки CSRF.');
    }

    $action = $_POST['action'] ?? '';

    try {

        // ВИДАЛЕННЯ ПОДІЇ
        if ($action === 'delete') {

            $id = (int)($_POST['id'] ?? 0);

            $stmt = $pdo->prepare(
                "DELETE FROM calendar_events WHERE id = ?"
            );

            $stmt->execute([$id]);

            redirectCalendar($year, $month);
        }

        // ДОДАВАННЯ АБО РЕДАГУВАННЯ
        if ($action === 'save') {

            $id = (int)($_POST['id'] ?? 0);

            $title = trim($_POST['title'] ?? '');
            $type = $_POST['event_type'] ?? '';

            $date = $_POST['event_date'] ?? '';
            $endDate = $_POST['end_date'] ?? '';

            $startTime = $_POST['start_time'] ?? '';
            $endTime = $_POST['end_time'] ?? '';

            $location = trim($_POST['location'] ?? '');
            $description = trim($_POST['description'] ?? '');

            $teamId = $_POST['team_id'] ?? '';

            if ($title === '') {
                throw new Exception('Введіть назву події.');
            }

            if (!in_array($type, $eventTypes, true)) {
                throw new Exception('Невідомий тип події.');
            }

            $dateObject = DateTime::createFromFormat('!Y-m-d', $date);

            if (!$dateObject || $dateObject->format('Y-m-d') !== $date) {
                throw new Exception('Неправильна дата події.');
            }

            if ($endDate !== '') {
                $endObject = DateTime::createFromFormat('!Y-m-d', $endDate);

                if (
                    !$endObject ||
                    $endObject->format('Y-m-d') !== $endDate ||
                    $endDate < $date
                ) {
                    throw new Exception('Перевірте дату завершення.');
                }
            }

            if (
                $startTime !== '' &&
                !preg_match('/^\d{2}:\d{2}$/', $startTime)
            ) {
                throw new Exception('Неправильний час початку.');
            }

            if (
                $endTime !== '' &&
                !preg_match('/^\d{2}:\d{2}$/', $endTime)
            ) {
                throw new Exception('Неправильний час завершення.');
            }

            if (
                $startTime !== '' &&
                $endTime !== '' &&
                $endTime <= $startTime &&
                ($endDate === '' || $endDate === $date)
            ) {
                throw new Exception('Час завершення має бути пізніше.');
            }

            $teamId = $teamId === '' ? null : (int)$teamId;

            if ($teamId !== null) {
                $stmt = $pdo->prepare(
                    "SELECT id FROM teams WHERE id = ?"
                );
                $stmt->execute([$teamId]);

                if (!$stmt->fetch()) {
                    throw new Exception('Обрана команда не існує.');
                }
            }

            $createdBy = $_SESSION['user_id'] ?? null;

            if ($id > 0) {

                // Перевіряємо існування події
                $check = $pdo->prepare(
                    "SELECT id FROM calendar_events WHERE id = ?"
                );
                $check->execute([$id]);

                if (!$check->fetch()) {
                    throw new Exception('Подію не знайдено.');
                }

                $stmt = $pdo->prepare("
                    UPDATE calendar_events SET
                        team_id = ?,
                        title = ?,
                        event_type = ?,
                        event_date = ?,
                        end_date = ?,
                        start_time = ?,
                        end_time = ?,
                        location = ?,
                        description = ?
                    WHERE id = ?
                ");

                $stmt->execute([
                    $teamId,
                    $title,
                    $type,
                    $date,
                    $endDate ?: null,
                    $startTime ?: null,
                    $endTime ?: null,
                    $location ?: null,
                    $description ?: null,
                    $id
                ]);

            } else {

                $stmt = $pdo->prepare("
                    INSERT INTO calendar_events (
                        team_id,
                        title,
                        event_type,
                        event_date,
                        end_date,
                        start_time,
                        end_time,
                        location,
                        description,
                        created_by
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                ");

                $stmt->execute([
                    $teamId,
                    $title,
                    $type,
                    $date,
                    $endDate ?: null,
                    $startTime ?: null,
                    $endTime ?: null,
                    $location ?: null,
                    $description ?: null,
                    $createdBy
                ]);
            }

            redirectCalendar(
                (int)substr($date, 0, 4),
                (int)substr($date, 5, 2)
            );
        }

    } catch (Throwable $e) {
        $message = $e->getMessage();
    }
}

/*
|--------------------------------------------------------------------------
| 8. ОТРИМАННЯ ПОДІЙ
|--------------------------------------------------------------------------
*/

$monthStart = sprintf('%04d-%02d-01', $year, $month);
$monthEnd = $firstDay->modify('last day of this month')->format('Y-m-d');

$stmt = $pdo->prepare("
    SELECT
        e.*,
        t.id AS related_team_id,
        t.`" . ($teamNameColumn ?: 'id') . "` AS team_name
    FROM calendar_events e
    LEFT JOIN teams t ON e.team_id = t.id
    WHERE e.event_date <= ?
      AND COALESCE(e.end_date, e.event_date) >= ?
    ORDER BY e.event_date, e.start_time, e.id
");

$stmt->execute([$monthEnd, $monthStart]);
$events = $stmt->fetchAll();

$eventsByDate = [];

foreach ($events as $event) {

    $eventStart = new DateTimeImmutable($event['event_date']);
    $eventEnd = new DateTimeImmutable(
        $event['end_date'] ?: $event['event_date']
    );

    $rangeStart = max($eventStart, $firstDay);
    $rangeEnd = min(
        $eventEnd,
        $firstDay->modify('last day of this month')
    );

    for (
        $day = $rangeStart;
        $day <= $rangeEnd;
        $day = $day->modify('+1 day')
    ) {
        $key = $day->format('Y-m-d');
        $eventsByDate[$key][] = $event;
    }
}

/*
|--------------------------------------------------------------------------
| 9. РЕДАГУВАННЯ
|--------------------------------------------------------------------------
*/

$editEvent = null;

if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare(
        "SELECT * FROM calendar_events WHERE id = ?"
    );
    $stmt->execute([(int)$_GET['edit']]);
    $editEvent = $stmt->fetch();
}

$selectedDate = $_GET['date'] ?? $today;

if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $selectedDate)) {
    $selectedDate = $today;
}

if ($editEvent) {
    $selectedDate = $editEvent['event_date'];
}

/*
|--------------------------------------------------------------------------
| 10. ПОДІЇ ОБРАНОГО ДНЯ
|--------------------------------------------------------------------------
*/

$selectedEvents = $eventsByDate[$selectedDate] ?? [];

$previousMonth = $firstDay->modify('-1 month');
$nextMonth = $firstDay->modify('+1 month');

?>
<!DOCTYPE html>
<html lang="uk">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Адміністративний календар</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    padding: 20px;
    background: #f3f5f9;
    color: #263445;
    font-family: Arial, sans-serif;
}

.container {
    max-width: 1250px;
    margin: auto;
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 20px;
}

h1 {
    margin: 0;
    font-size: 27px;
}

.panel {
    background: white;
    padding: 20px;
    border-radius: 12px;
    margin-bottom: 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,.05);
}

.navigation {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 15px;
    margin-bottom: 20px;
}

.navigation a,
.btn {
    display: inline-block;
    padding: 10px 15px;
    border: 0;
    border-radius: 7px;
    text-decoration: none;
    cursor: pointer;
    font-size: 14px;
}

.navigation a {
    background: #edf2f8;
    color: #263445;
}

.navigation strong {
    font-size: 20px;
}

.calendar {
    display: grid;
    grid-template-columns: repeat(7, minmax(0, 1fr));
    gap: 5px;
}

.weekday {
    text-align: center;
    padding: 10px 2px;
    font-weight: bold;
    color: #64748b;
}

.day {
    min-height: 115px;
    padding: 8px;
    border: 1px solid #e4e9f0;
    border-radius: 7px;
    background: white;
    text-decoration: none;
    color: #263445;
    overflow: hidden;
}

.day:hover {
    background: #f0f6ff;
}

.day.today {
    border: 2px solid #0d6efd;
}

.day.selected {
    background: #eaf2ff;
    border: 2px solid #0d6efd;
}

.day-number {
    font-weight: bold;
    margin-bottom: 7px;
}

.event {
    display: block;
    padding: 4px 5px;
    margin: 3px 0;
    border-radius: 4px;
    color: white;
    font-size: 11px;
    overflow-wrap: anywhere;
}

.event-more {
    font-size: 11px;
    color: #64748b;
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 14px;
}

.field {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.field.full {
    grid-column: 1 / -1;
}

input, select, textarea {
    width: 100%;
    padding: 11px;
    border: 1px solid #d5dce5;
    border-radius: 6px;
    font-size: 14px;
}

textarea {
    min-height: 90px;
    resize: vertical;
}

.btn-primary {
    background: #0d6efd;
    color: white;
}

.btn-danger {
    background: #dc3545;
    color: white;
}

.btn-secondary {
    background: #64748b;
    color: white;
}

.event-card {
    border-left: 5px solid #0d6efd;
    background: #f8fafc;
    padding: 13px;
    border-radius: 6px;
    margin: 10px 0;
}

.event-card h3 {
    margin: 0 0 8px;
}

.actions {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    margin-top: 10px;
}

.alert {
    background: #fff0f0;
    color: #b42318;
    padding: 12px;
    border-radius: 7px;
    margin-bottom: 15px;
}

.legend {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: 18px;
}

.legend span {
    font-size: 12px;
}

.dot {
    display: inline-block;
    width: 10px;
    height: 10px;
    border-radius: 50%;
    margin-right: 4px;
}

@media(max-width: 700px) {
    body {
        padding: 10px;
    }

    .day {
        min-height: 75px;
        padding: 4px;
    }

    .event {
        font-size: 9px;
        padding: 3px;
    }

    .form-grid {
        grid-template-columns: 1fr;
    }

    .weekday {
        font-size: 11px;
    }

    .header h1 {
        font-size: 21px;
    }
}
</style>
</head>

<body>

<div class="container">

<div class="header">
    <h1>📅 Адміністративний календар</h1>
    <a class="btn btn-secondary" href="admin.php">
        ← До панелі адміністратора
    </a>
</div>

<?php if ($message): ?>
    <div class="alert"><?= h($message) ?></div>
<?php endif; ?>

<div class="panel">

<div class="navigation">

    <a href="?year=<?= $previousMonth->format('Y') ?>&month=<?= $previousMonth->format('n') ?>">
        ❮
    </a>

    <strong>
        <?= h($months[$month]) ?> <?= $year ?>
    </strong>

    <a href="?year=<?= $nextMonth->format('Y') ?>&month=<?= $nextMonth->format('n') ?>">
        ❯
    </a>

</div>

<form method="get" style="display:flex;gap:10px;justify-content:center;margin-bottom:20px;">

    <select name="month" style="max-width:160px;">
        <?php foreach ($months as $number => $name): ?>
            <option value="<?= $number ?>" <?= $month === $number ? 'selected' : '' ?>>
                <?= h($name) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <select name="year" style="max-width:120px;">
        <?php for ($y = 2020; $y <= 2100; $y++): ?>
            <option value="<?= $y ?>" <?= $year === $y ? 'selected' : '' ?>>
                <?= $y ?>
            </option>
        <?php endfor; ?>
    </select>

    <button class="btn btn-primary">Показати</button>

</form>

<div class="calendar">

    <?php foreach (['Пн','Вт','Ср','Чт','Пт','Сб','Нд'] as $weekday): ?>
        <div class="weekday"><?= $weekday ?></div>
    <?php endforeach; ?>

    <?php for ($i = 0; $i < $startOffset; $i++): ?>
        <div></div>
    <?php endfor; ?>

    <?php for ($day = 1; $day <= $daysInMonth; $day++): ?>

        <?php
        $dateKey = sprintf('%04d-%02d-%02d', $year, $month, $day);

        $classes = 'day';

        if ($dateKey === $today) {
            $classes .= ' today';
        }

        if ($dateKey === $selectedDate) {
            $classes .= ' selected';
        }

        $dayEvents = $eventsByDate[$dateKey] ?? [];
        ?>

        <a class="<?= $classes ?>"
           href="?year=<?= $year ?>&month=<?= $month ?>&date=<?= h($dateKey) ?>">

            <div class="day-number"><?= $day ?></div>

            <?php foreach (array_slice($dayEvents, 0, 3) as $event): ?>

                <span class="event"
                      style="background:<?= h($colors[$event['event_type']] ?? '#64748b') ?>">

                    <?= h($event['title']) ?>

                </span>

            <?php endforeach; ?>

            <?php if (count($dayEvents) > 3): ?>
                <div class="event-more">
                    +<?= count($dayEvents) - 3 ?> ще
                </div>
            <?php endif; ?>

        </a>

    <?php endfor; ?>

</div>

<div class="legend">
    <?php foreach ($colors as $type => $color): ?>
        <span>
            <i class="dot" style="background:<?= h($color) ?>"></i>
            <?= h($type) ?>
        </span>
    <?php endforeach; ?>
</div>

</div>

<!-- ПОДІЇ ОБРАНОГО ДНЯ -->

<div class="panel">

<h2>Події: <?= h($selectedDate) ?></h2>

<?php if (!$selectedEvents): ?>

    <p>На цю дату подій немає.</p>

<?php else: ?>

    <?php foreach ($selectedEvents as $event): ?>

        <div class="event-card"
             style="border-color:<?= h($colors[$event['event_type']] ?? '#64748b') ?>">

            <h3><?= h($event['title']) ?></h3>

            <p><strong>Тип:</strong> <?= h($event['event_type']) ?></p>

            <p>
                <strong>Команда:</strong>
                <?= h($event['team_name'] ?? 'Увесь клуб') ?>
            </p>

            <p>
                <strong>Дата:</strong>
                <?= h($event['event_date']) ?>
                <?= $event['end_date'] ? ' — ' . h($event['end_date']) : '' ?>
            </p>

            <?php if ($event['start_time']): ?>
                <p>
                    <strong>Час:</strong>
                    <?= h(substr($event['start_time'], 0, 5)) ?>
                    <?= $event['end_time'] ? ' — ' . h(substr($event['end_time'], 0, 5)) : '' ?>
                </p>
            <?php endif; ?>

            <?php if ($event['location']): ?>
                <p><strong>Місце:</strong> <?= h($event['location']) ?></p>
            <?php endif; ?>

            <?php if ($event['description']): ?>
                <p><?= nl2br(h($event['description'])) ?></p>
            <?php endif; ?>

            <div class="actions">

                <a class="btn btn-primary"
                   href="?year=<?= $year ?>&month=<?= $month ?>&edit=<?= (int)$event['id'] ?>">
                    ✏️ Редагувати
                </a>

                <form method="post"
                      onsubmit="return confirm('Видалити цю подію?');">

                    <input type="hidden" name="csrf" value="<?= h($csrf) ?>">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= (int)$event['id'] ?>">

                    <button class="btn btn-danger">🗑 Видалити</button>

                </form>

            </div>

        </div>

    <?php endforeach; ?>

<?php endif; ?>

</div>

<!-- ФОРМА СТВОРЕННЯ / РЕДАГУВАННЯ -->

<div class="panel">

<h2>
    <?= $editEvent ? '✏️ Редагування події' : '➕ Створити нову подію' ?>
</h2>

<form method="post">

    <input type="hidden" name="csrf" value="<?= h($csrf) ?>">
    <input type="hidden" name="action" value="save">

    <input type="hidden" name="id"
           value="<?= (int)($editEvent['id'] ?? 0) ?>">

    <div class="form-grid">

        <div class="field full">
            <label>Назва події *</label>
            <input type="text"
                   name="title"
                   maxlength="255"
                   required
                   value="<?= h($editEvent['title'] ?? '') ?>"
                   placeholder="Наприклад: Чемпіонат клубу">
        </div>

        <div class="field">
            <label>Тип події *</label>

            <select name="event_type" required>

                <?php foreach ($eventTypes as $type): ?>
                    <option value="<?= h($type) ?>"
                        <?= ($editEvent['event_type'] ?? '') === $type ? 'selected' : '' ?>>

                        <?= h($type) ?>

                    </option>
                <?php endforeach; ?>

            </select>
        </div>

        <div class="field">
            <label>Команда</label>

            <select name="team_id">
                <option value="">Увесь клуб</option>

                <?php foreach ($teams as $team): ?>
                    <option value="<?= (int)$team['id'] ?>"
                        <?= (string)($editEvent['team_id'] ?? '') === (string)$team['id'] ? 'selected' : '' ?>>

                        <?= h($team['team_name']) ?>

                    </option>
                <?php endforeach; ?>

            </select>
        </div>

        <div class="field">
            <label>Дата початку *</label>

            <input type="date"
                   name="event_date"
                   required
                   value="<?= h($editEvent['event_date'] ?? $selectedDate) ?>">
        </div>

        <div class="field">
            <label>Дата завершення</label>

            <input type="date"
                   name="end_date"
                   value="<?= h($editEvent['end_date'] ?? '') ?>">
        </div>

        <div class="field">
            <label>Час початку</label>

            <input type="time"
                   name="start_time"
                   value="<?= h(isset($editEvent['start_time']) ? substr($editEvent['start_time'], 0, 5) : '') ?>">
        </div>

        <div class="field">
            <label>Час завершення</label>

            <input type="time"
                   name="end_time"
                   value="<?= h(isset($editEvent['end_time']) ? substr($editEvent['end_time'], 0, 5) : '') ?>">
        </div>

        <div class="field full">
            <label>Місце проведення</label>

            <input type="text"
                   name="location"
                   maxlength="255"
                   value="<?= h($editEvent['location'] ?? '') ?>"
                   placeholder="Спортивний зал, стадіон тощо">
        </div>

        <div class="field full">
            <label>Опис події</label>

            <textarea name="description"
                      placeholder="Додаткова інформація..."><?= h($editEvent['description'] ?? '') ?></textarea>
        </div>

    </div>

    <div class="actions">

        <button type="submit" class="btn btn-primary">
            <?= $editEvent ? 'Зберегти зміни' : 'Створити подію' ?>
        </button>

        <?php if ($editEvent): ?>

            <a class="btn btn-secondary"
               href="?year=<?= $year ?>&month=<?= $month ?>&date=<?= h($selectedDate) ?>">
                Скасувати
            </a>

        <?php endif; ?>

    </div>

</form>

</div>

</div>

</body>
</html>
