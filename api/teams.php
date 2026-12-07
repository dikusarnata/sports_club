
<?php

// ==================================================
// TEAMS API
// HÄMTA ALLA LAG
// ОТРИМАТИ ВСІ КОМАНДИ
// ==================================================

header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . "/db.php";

try {

    $sql = "
        SELECT
            id,
            team_name AS name,
            coach_id,
            created_at
        FROM teams
        ORDER BY id ASC
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    $teams = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(
        $teams,
        JSON_UNESCAPED_UNICODE
    );

} catch (PDOException $e) {

    http_response_code(500);

    error_log($e->getMessage());

    echo json_encode([
        "success" => false,
        "message" => "Database error"
    ], JSON_UNESCAPED_UNICODE);

}
