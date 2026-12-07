
<?php
header('Content-Type: application/json; charset=utf-8');

require_once 'db.php';

try {
    $sql = "
        SELECT
            c.id,
            c.coach_name,
            c.coach_email,
            c.coach_phone,
            c.team_id,
            t.team_name,
            COUNT(tm.medlemsnummer) AS player_count
        FROM coaches c
        LEFT JOIN teams t
            ON c.team_id = t.id
        LEFT JOIN team_members tm
            ON tm.team_id = c.team_id
        GROUP BY
            c.id,
            c.coach_name,
            c.coach_email,
            c.coach_phone,
            c.team_id,
            t.team_name
        ORDER BY c.coach_name ASC
    ";

    $stmt = $pdo->query($sql);
    $coaches = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'coaches' => $coaches
    ]);

} catch (PDOException $e) {
    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Could not load coaches'
    ]);
}
