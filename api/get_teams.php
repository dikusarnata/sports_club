


<?php
// ==================================================
// GET TEAMS API
// HÄMTA LAG FÖR TRÄNARFORMULÄR
// ОТРИМАТИ КОМАНДИ ДЛЯ ФОРМИ ТРЕНЕРА
// ==================================================

header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . "/db.php";

try {

    // Отримуємо всі команди
    $sql = "
        SELECT
            id,
            team_name,
            coach_id
        FROM teams
        ORDER BY team_name ASC
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    $teams = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Повертаємо JSON
    echo json_encode([
        "success" => true,
        "teams" => $teams
    ], JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);

} catch (PDOException $e) {

    http_response_code(500);

    error_log($e->getMessage());

    echo json_encode([
        "success" => false,
        "message" => "Kunde inte hämta lag från databasen."
    ], JSON_UNESCAPED_UNICODE);

}
