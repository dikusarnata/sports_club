
<?php

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/db.php';

try {

    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

    if (!$id || $id < 1) {
        http_response_code(400);
        echo json_encode(['error' => 'Ogiltigt tränings-ID']);
        exit;
    }

    $stmt = $pdo->prepare("
        SELECT
            id,
            namn,
            kategori,
            datum,
            veckodag,
            tid,
            plats,
            max_deltagare,
            antal_anmalda
        FROM eif_trainings
        WHERE id = :id
        LIMIT 1
    ");

    $stmt->execute(['id' => $id]);

    $training = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$training) {
        http_response_code(404);
        echo json_encode(['error' => 'Träningen hittades inte']);
        exit;
    }

    $stmt = $pdo->prepare("
        SELECT team_id
        FROM team_trainings
        WHERE training_id = :id
    ");

    $stmt->execute(['id' => $id]);

    $training['team_ids'] = array_map(
        'intval',
        $stmt->fetchAll(PDO::FETCH_COLUMN)
    );

    $stmt = $pdo->query("
        SELECT id, team_name
        FROM teams
        ORDER BY team_name ASC
    ");

    $training['teams'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(
        $training,
        JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE
    );

} catch (Throwable $e) {

    error_log('Get training error: ' . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        'error' => 'Kunde inte hämta träningen'
    ], JSON_UNESCAPED_UNICODE);
}
