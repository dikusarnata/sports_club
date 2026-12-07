
<?php

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/db.php';

// 1. Перевірка методу запиту
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);

    echo json_encode([
        'success' => false,
        'message' => 'Неправильний метод запиту'
    ], JSON_UNESCAPED_UNICODE);

    exit;
}

// 2. Отримання POST-даних
$name = trim($_POST['name'] ?? '');
$coachId = trim($_POST['coach_id'] ?? '');
$memberIdsInput = trim($_POST['member_ids'] ?? '');

// 3. Перевірка назви команди
if ($name === '') {
    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => 'Вкажіть назву команди'
    ], JSON_UNESCAPED_UNICODE);

    exit;
}

// 4. Перевірка ID тренера
if (
    $coachId === '' ||
    !ctype_digit($coachId) ||
    (int)$coachId <= 0
) {
    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => 'Вкажіть правильний ID тренера'
    ], JSON_UNESCAPED_UNICODE);

    exit;
}

$coachId = (int)$coachId;

// 5. Обробка ID учасників
$memberIds = [];

if ($memberIdsInput !== '') {

    $rawIds = explode(',', $memberIdsInput);

    foreach ($rawIds as $id) {

        $id = trim($id);

        if (
            $id === '' ||
            !ctype_digit($id) ||
            (int)$id <= 0
        ) {
            http_response_code(400);

            echo json_encode([
                'success' => false,
                'message' => 'Некоректний ID учасника'
            ], JSON_UNESCAPED_UNICODE);

            exit;
        }

        $memberIds[] = (int)$id;
    }
}

// Видалення повторних ID
$memberIds = array_values(array_unique($memberIds));

try {

    // 6. Початок транзакції
    $pdo->beginTransaction();

    // 7. Перевірка тренера
    $checkCoach = $pdo->prepare(
        "SELECT id
         FROM coaches
         WHERE id = ?
         FOR UPDATE"
    );

    $checkCoach->execute([$coachId]);

    if (!$checkCoach->fetchColumn()) {
        throw new Exception('Тренера з таким ID не знайдено');
    }

    // 8. Перевірка учасників
    $placeholders = '';

    if (!empty($memberIds)) {

        $placeholders = implode(
            ',',
            array_fill(0, count($memberIds), '?')
        );

        $checkMembers = $pdo->prepare(
            "SELECT medlemsnummer
             FROM eif_members
             WHERE medlemsnummer IN ($placeholders)
             FOR UPDATE"
        );

        $checkMembers->execute($memberIds);

        $existingIds = array_map(
            'intval',
            $checkMembers->fetchAll(PDO::FETCH_COLUMN)
        );

        $missingIds = array_diff(
            $memberIds,
            $existingIds
        );

        if (!empty($missingIds)) {
            throw new Exception(
                'Учасників не знайдено: ' .
                implode(', ', $missingIds)
            );
        }
    }

    // 9. Перевірка наявності команди
    $findTeam = $pdo->prepare(
        "SELECT id, coach_id
         FROM teams
         WHERE team_name = ?
         LIMIT 1
         FOR UPDATE"
    );

    $findTeam->execute([$name]);

    $existingTeam = $findTeam->fetch(PDO::FETCH_ASSOC);

    if ($existingTeam) {

        // Команда існує — оновлюємо її тренера

        $teamId = (int)$existingTeam['id'];

        $updateCoach = $pdo->prepare(
            "UPDATE teams
             SET coach_id = ?
             WHERE id = ?"
        );

        $updateCoach->execute([
            $coachId,
            $teamId
        ]);

        $actualCoachId = $coachId;

        $teamCreated = false;

    } else {

        // Команди немає — створюємо нову

        $createTeam = $pdo->prepare(
            "INSERT INTO teams (team_name, coach_id)
             VALUES (?, ?)"
        );

        $createTeam->execute([
            $name,
            $coachId
        ]);

        $teamId = (int)$pdo->lastInsertId();

        $actualCoachId = $coachId;

        $teamCreated = true;
    }

    // 10. Видалення старих зв'язків учасників
    // Учасник може належати лише до однієї команди

    if (!empty($memberIds)) {

        $deleteOld = $pdo->prepare(
            "DELETE FROM team_members
             WHERE medlemsnummer IN ($placeholders)
             AND team_id <> ?"
        );

        $deleteOld->execute([
            ...$memberIds,
            $teamId
        ]);
    }

    // 11. Додавання учасників до команди

    $insertMember = $pdo->prepare(
        "INSERT IGNORE INTO team_members
         (team_id, medlemsnummer)
         VALUES (?, ?)"
    );

    foreach ($memberIds as $memberId) {

        $insertMember->execute([
            $teamId,
            $memberId
        ]);
    }

    // 12. Оновлення назви команди в учасників

    if (!empty($memberIds)) {

        $updateMember = $pdo->prepare(
            "UPDATE eif_members
             SET lag = ?
             WHERE medlemsnummer = ?"
        );

        foreach ($memberIds as $memberId) {

            $updateMember->execute([
                $name,
                $memberId
            ]);
        }
    }

    // 13. Завершення транзакції
    $pdo->commit();

    // 14. Успішна відповідь сервера
    echo json_encode([

        'success' => true,

        'message' => $teamCreated
            ? 'Нову команду успішно створено'
            : 'Команду успішно оновлено',

        'team_id' => $teamId,

        'team' => $name,

        'team_created' => $teamCreated,

        'coach_id' => $actualCoachId,

        'members_count' => count($memberIds),

        'members' => $memberIds

    ], JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {

    // 15. Скасування транзакції у разі помилки

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log('add_team.php: ' . $e->getMessage());

    http_response_code(400);

    echo json_encode([

        'success' => false,

        'message' => $e->getMessage()

    ], JSON_UNESCAPED_UNICODE);
}
?>
