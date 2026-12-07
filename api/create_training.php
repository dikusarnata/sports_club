
<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

// Відповідь сервера завжди буде у форматі JSON.
header('Content-Type: application/json; charset=utf-8');

// Підключення до бази даних.
// Файл db.php повинен створювати PDO-з'єднання у змінній $pdo.
require_once __DIR__ . '/db.php';

try {

    // ==================================================
    // 1. ПЕРЕВІРКА МЕТОДУ ЗАПИТУ
    // ==================================================

    // Створення тренування дозволено тільки через POST.
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

        http_response_code(405);

        echo json_encode([
            'success' => false,
            'error' => 'Method not allowed'
        ], JSON_UNESCAPED_UNICODE);

        exit;
    }


    // ==================================================
    // 2. ОТРИМАННЯ JSON ВІД JAVASCRIPT
    // ==================================================

    $data = json_decode(
        file_get_contents('php://input'),
        true
    );

    // Перевіряємо, чи отримали правильний JSON.
    if (!is_array($data)) {
        throw new InvalidArgumentException(
            'Ogiltiga data'
        );
    }


    // ==================================================
    // 3. ОТРИМАННЯ ДАНИХ ТРЕНУВАННЯ
    // ==================================================

    // Назви ключів повинні відповідати JavaScript.
    $name = trim($data['name'] ?? '');
    $category = trim($data['category'] ?? '');
    $trainingDate = trim($data['training_date'] ?? '');
    $trainingTime = trim($data['training_time'] ?? '');
    $location = trim($data['location'] ?? '');

    // Максимальна кількість учасників.
    $maxParticipants = filter_var(
        $data['max_participants'] ?? null,
        FILTER_VALIDATE_INT
    );

    // Список ID вибраних команд.
    $teamIds = $data['team_ids'] ?? [];


    // ==================================================
    // 4. ПЕРЕВІРКА ОБОВ'ЯЗКОВИХ ПОЛІВ
    // ==================================================

    if (
        $name === '' ||
        $category === '' ||
        $trainingDate === '' ||
        $trainingTime === ''
    ) {
        throw new InvalidArgumentException(
            'Fyll i alla obligatoriska fält'
        );
    }

    // Перевірка довжини назви.
    if (mb_strlen($name) > 150) {
        throw new InvalidArgumentException(
            'Träningens namn är för långt'
        );
    }

    // Перевірка довжини категорії.
    if (mb_strlen($category) > 100) {
        throw new InvalidArgumentException(
            'Kategorin är för lång'
        );
    }

    // Перевірка довжини місця проведення.
    if (mb_strlen($location) > 255) {
        throw new InvalidArgumentException(
            'Platsens namn är för långt'
        );
    }


    // ==================================================
    // 5. ПЕРЕВІРКА ДАТИ
    // ==================================================

    $dateObject = DateTime::createFromFormat(
        '!Y-m-d',
        $trainingDate
    );

    if (
        !$dateObject ||
        $dateObject->format('Y-m-d') !== $trainingDate
    ) {
        throw new InvalidArgumentException(
            'Ogiltigt datum'
        );
    }


    // ==================================================
    // 6. ПЕРЕВІРКА ЧАСУ
    // ==================================================

    if (
        !preg_match(
            '/^(?:[01]\d|2[0-3]):[0-5]\d$/',
            $trainingTime
        )
    ) {
        throw new InvalidArgumentException(
            'Ogiltig tid'
        );
    }


    // ==================================================
    // 7. ПЕРЕВІРКА МАКСИМАЛЬНОЇ КІЛЬКОСТІ УЧАСНИКІВ
    // ==================================================

    // Якщо поле порожнє, використовуємо значення 20.
    if (
        !isset($data['max_participants']) ||
        $data['max_participants'] === ''
    ) {
        $maxParticipants = 20;
    }

    if (
        $maxParticipants === false ||
        $maxParticipants === null ||
        $maxParticipants < 1 ||
        $maxParticipants > 32767
    ) {
        throw new InvalidArgumentException(
            'Ogiltigt maxantal'
        );
    }


    // ==================================================
    // 8. ПЕРЕВІРКА СПИСКУ КОМАНД
    // ==================================================

    if (!is_array($teamIds)) {
        throw new InvalidArgumentException(
            'Ogiltiga lag'
        );
    }

    // Перетворюємо ID на цілі числа та прибираємо дублікати.
    $teamIds = array_values(array_unique(array_map(
        'intval',
        $teamIds
    )));

    // Для створення тренування потрібна хоча б одна команда.
    if (count($teamIds) === 0) {
        throw new InvalidArgumentException(
            'Välj minst ett lag'
        );
    }

    foreach ($teamIds as $teamId) {

        if ($teamId < 1) {
            throw new InvalidArgumentException(
                'Ogiltigt lag-ID'
            );
        }
    }


    // ==================================================
    // 9. ВИЗНАЧЕННЯ ДНЯ ТИЖНЯ
    // ==================================================

    // Назви днів тижня шведською мовою.
    $weekdayNames = [
        1 => 'Måndag',
        2 => 'Tisdag',
        3 => 'Onsdag',
        4 => 'Torsdag',
        5 => 'Fredag',
        6 => 'Lördag',
        7 => 'Söndag'
    ];

    $weekday = $weekdayNames[
        (int)$dateObject->format('N')
    ];


    // ==================================================
    // 10. ПОЧАТОК ТРАНЗАКЦІЇ
    // ==================================================

    // Якщо будь-який запит завершиться помилкою,
    // усі зміни в базі даних будуть скасовані.
    $pdo->beginTransaction();


    // ==================================================
    // 11. ПЕРЕВІРКА ІСНУВАННЯ КОМАНД
    // ==================================================

    $placeholders = implode(
        ',',
        array_fill(0, count($teamIds), '?')
    );

    $stmt = $pdo->prepare("
        SELECT COUNT(*)
        FROM teams
        WHERE id IN ($placeholders)
    ");

    $stmt->execute($teamIds);

    $existingTeams = (int)$stmt->fetchColumn();

    if ($existingTeams !== count($teamIds)) {
        throw new InvalidArgumentException(
            'Ett eller flera lag finns inte'
        );
    }


    // ==================================================
    // 12. ЗБЕРЕЖЕННЯ ТРЕНУВАННЯ
    // ==================================================

    // Увага:
    // Назви колонок тут відповідають структурі таблиці
    // eif_trainings із твого початкового PHP-коду.
    $stmt = $pdo->prepare("
        INSERT INTO eif_trainings (
            namn,
            kategori,
            datum,
            veckodag,
            tid,
            plats,
            max_deltagare,
            antal_anmalda
        ) VALUES (
            :namn,
            :kategori,
            :datum,
            :veckodag,
            :tid,
            :plats,
            :max_deltagare,
            0
        )
    ");

    $stmt->execute([
        'namn' => $name,
        'kategori' => $category,
        'datum' => $trainingDate,
        'veckodag' => $weekday,
        'tid' => $trainingTime,
        'plats' => $location,
        'max_deltagare' => $maxParticipants
    ]);


    // ==================================================
    // 13. ОТРИМАННЯ ID СТВОРЕНОГО ТРЕНУВАННЯ
    // ==================================================

    $trainingId = (int)$pdo->lastInsertId();

    if ($trainingId < 1) {
        throw new RuntimeException(
            'Kunde inte hämta tränings-ID'
        );
    }


    // ==================================================
    // 14. ПРИВ'ЯЗКА ТРЕНУВАННЯ ДО КОМАНД
    // ==================================================

    $stmt = $pdo->prepare("
        INSERT INTO team_trainings (
            training_id,
            team_id
        ) VALUES (
            :training_id,
            :team_id
        )
    ");

    foreach ($teamIds as $teamId) {

        $stmt->execute([
            'training_id' => $trainingId,
            'team_id' => $teamId
        ]);
    }


    // ==================================================
    // 15. ПІДТВЕРДЖЕННЯ ТРАНЗАКЦІЇ
    // ==================================================

    $pdo->commit();


    // ==================================================
    // 16. УСПІШНА JSON-ВІДПОВІДЬ
    // ==================================================

    echo json_encode([
        'success' => true,
        'message' => 'Träningen har skapats',
        'training_id' => $trainingId
    ], JSON_UNESCAPED_UNICODE);


} catch (InvalidArgumentException $e) {

    // Скасування транзакції, якщо дані неправильні.
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }

    http_response_code(400);

    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);


} catch (Throwable $e) {

    // Скасування транзакції при системній помилці.
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }

    // Деталі помилки записуються в серверний журнал.
    error_log(
        'Create training error: ' . $e->getMessage()
    );

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'error' => 'Kunde inte skapa träningen'
    ], JSON_UNESCAPED_UNICODE);

}
