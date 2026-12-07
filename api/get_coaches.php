
<?php

header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/db.php';

try {

    $sql = "
        SELECT
            c.id AS coach_id,
            c.coach_name,
            c.coach_email,
            c.coach_phone,
            t.id AS team_id,
            t.team_name,
            COUNT(DISTINCT tm.medlemsnummer) AS player_count
        FROM coaches c
        LEFT JOIN coach_teams ct
            ON ct.coach_id = c.id
        LEFT JOIN teams t
            ON t.id = ct.team_id
        LEFT JOIN team_members tm
            ON tm.team_id = t.id
        GROUP BY
            c.id,
            c.coach_name,
            c.coach_email,
            c.coach_phone,
            t.id,
            t.team_name
        ORDER BY c.id DESC, t.team_name ASC
    ";

    $stmt = $pdo->query($sql);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $coaches = [];

    foreach ($rows as $row) {

        $id = (int)$row['coach_id'];

        if (!isset($coaches[$id])) {
            $coaches[$id] = [
                'id' => $id,
                'coach_name' => $row['coach_name'],
                'coach_email' => $row['coach_email'],
                'coach_phone' => $row['coach_phone'],
                'teams' => [],
                'team_name' => '',
                'player_count' => 0,
                'players_count' => 0
            ];
        }

        if ($row['team_id'] !== null) {

            $players = (int)$row['player_count'];

            $coaches[$id]['teams'][] = [
                'id' => (int)$row['team_id'],
                'team_name' => $row['team_name'],
                'player_count' => $players
            ];

            $coaches[$id]['player_count'] += $players;
            $coaches[$id]['players_count'] += $players;
        }
    }

    foreach ($coaches as &$coach) {
        $names = array_column($coach['teams'], 'team_name');
        $coach['team_name'] = implode(', ', $names);
    }

    unset($coach);

    echo json_encode([
        'success' => true,
        'coaches' => array_values($coaches)
    ], JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {

    http_response_code(500);
    error_log('get_coaches.php: ' . $e->getMessage());

    echo json_encode([
        'success' => false,
        'message' => 'Помилка завантаження тренерів'
    ], JSON_UNESCAPED_UNICODE);
}
