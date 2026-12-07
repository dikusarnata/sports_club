
<?php

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/db.php';

try {

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
        exit;
    }

    $data = json_decode(file_get_contents('php://input'), true);

    if (!is_array($data)) {
        throw new InvalidArgumentException('Ogiltiga data');
    }

    $id = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT);

    $namn = trim($data['namn'] ?? '');
    $kategori = trim($data['kategori'] ?? '');
    $datum = $data['datum'] ?? '';
    $tid = $data['tid'] ?? '';
    $plats = trim($data['plats'] ?? '');
    $max = filter_var(
        $data['max_deltagare'] ?? null,
        FILTER_VALIDATE_INT
    );

    $teamIds = $data['team_ids'] ?? [];

    if (!$id || $id < 1 || $namn === '' || $kategori === '') {
        throw new InvalidArgumentException('Fyll i obligatoriska fält');
    }

    $dateObject = DateTime::createFromFormat('!Y-m-d', $datum);

    if (!$dateObject || $dateObject->format('Y-m-d') !== $datum) {
        throw new InvalidArgumentException('Ogiltigt datum');
    }

    if (!preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $tid)) {
        throw new InvalidArgumentException('Ogiltig tid');
    }

    if ($max === false || $max < 1) {
        throw new InvalidArgumentException('Ogiltigt maxantal');
    }

    if (!is_array($teamIds)) {
        throw new InvalidArgumentException('Ogiltiga lag');
    }

    $teamIds = array_values(array_unique(array_map(
        'intval',
        $teamIds
    )));

    if (in_array(0, $teamIds, true) || in_array(-1, $teamIds, true)) {
        throw new InvalidArgumentException('Ogiltigt lag-ID');
    }

    $weekdayNames = [
        1 => 'Måndag',
        2 => 'Tisdag',
        3 => 'Onsdag',
        4 => 'Torsdag',
        5 => 'Fredag',
        6 => 'Lördag',
        7 => 'Söndag'
    ];

    $weekday = $weekdayNames[(int)$dateObject->format('N')];

    $pdo->beginTransaction();

    $stmt = $pdo->prepare("
        SELECT id
        FROM eif_trainings
        WHERE id = :id
        FOR UPDATE
    ");

    $stmt->execute(['id' => $id]);

    if (!$stmt->fetch()) {
        throw new RuntimeException('Träningen hittades inte');
    }

    if (count($teamIds) > 0) {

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

        if ((int)$stmt->fetchColumn() !== count($teamIds)) {
            throw new InvalidArgumentException('Ett eller flera lag finns inte');
        }
    }

    $stmt = $pdo->prepare("
        UPDATE eif_trainings
        SET
            namn = :namn,
            kategori = :kategori,
            datum = :datum,
            veckodag = :veckodag,
            tid = :tid,
            plats = :plats,
            max_deltagare = :max_deltagare
        WHERE id = :id
    ");

    $stmt->execute([
        'namn' => $namn,
        'kategori' => $kategori,
        'datum' => $datum,
        'veckodag' => $weekday,
        'tid' => $tid,
        'plats' => $plats,
        'max_deltagare' => $max,
        'id' => $id
    ]);

    $stmt = $pdo->prepare("
        DELETE FROM team_trainings
        WHERE training_id = :id
    ");

    $stmt->execute(['id' => $id]);

    if (count($teamIds) > 0) {

        $stmt = $pdo->prepare("
            INSERT INTO team_trainings
                (training_id, team_id)
            VALUES
                (:training_id, :team_id)
        ");

        foreach ($teamIds as $teamId) {

            $stmt->execute([
                'training_id' => $id,
                'team_id' => $teamId
            ]);
        }
    }

    $pdo->commit();

    echo json_encode([
        'success' => true,
        'message' => 'Träningen har uppdaterats'
    ], JSON_UNESCAPED_UNICODE);

} catch (InvalidArgumentException $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    http_response_code(400);

    echo json_encode([
        'error' => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log('Update training error: ' . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        'error' => 'Kunde inte uppdatera träningen'
    ], JSON_UNESCAPED_UNICODE);
}
