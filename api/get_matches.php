
<?php

require_once 'db.php';

header('Content-Type: application/json; charset=utf-8');

try {
    $sql = "
        SELECT
            m.id,
            m.team_id,
            t.team_name,
            m.opponent,
            m.match_date,
            m.match_time,
            m.location,
            m.competition,
            m.status,
            m.score_us,
            m.score_opponent,
            m.description,
            m.created_at
        FROM matches m
        LEFT JOIN teams t ON m.team_id = t.id
        ORDER BY m.match_date ASC, m.match_time ASC
    ";

    $stmt = $pdo->query($sql);
    $matches = $stmt->fetchAll();

    echo json_encode([
        'success' => true,
        'matches' => $matches
    ], JSON_UNESCAPED_UNICODE);

} catch (PDOException $e) {

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Помилка отримання матчів'
    ], JSON_UNESCAPED_UNICODE);
}
