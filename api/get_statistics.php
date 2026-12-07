
<?php
header('Content-Type: application/json; charset=utf-8');

require_once 'db.php';

try {

    // Загальна кількість учасників
    $members = $pdo->query("
        SELECT COUNT(*) FROM eif_members
    ")->fetchColumn();

    // Загальна кількість команд
    $teams = $pdo->query("
        SELECT COUNT(*) FROM teams
    ")->fetchColumn();

    // Загальна кількість тренерів
    $coaches = $pdo->query("
        SELECT COUNT(*) FROM coaches
    ")->fetchColumn();

    // Кількість неоплачених внесків
    $unpaid = $pdo->query("
        SELECT COUNT(*)
        FROM eif_members
        WHERE betald = 0
    ")->fetchColumn();

    echo json_encode([
        'success' => true,
        'members' => (int)$members,
        'teams' => (int)$teams,
        'coaches' => (int)$coaches,
        'unpaid' => (int)$unpaid
    ]);

} catch (PDOException $e) {

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Помилка отримання статистики'
    ]);
}
