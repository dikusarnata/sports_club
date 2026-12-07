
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

    $id = filter_var(
        $data['id'] ?? null,
        FILTER_VALIDATE_INT
    );

    if (!$id || $id < 1) {
        http_response_code(400);
        echo json_encode(['error' => 'Ogiltigt tränings-ID']);
        exit;
    }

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

    $stmt = $pdo->prepare("
        DELETE FROM team_trainings
        WHERE training_id = :id
    ");

    $stmt->execute(['id' => $id]);

    $stmt = $pdo->prepare("
        DELETE FROM eif_trainings
        WHERE id = :id
    ");

    $stmt->execute(['id' => $id]);

    $pdo->commit();

    echo json_encode([
        'success' => true,
        'message' => 'Träningen har tagits bort'
    ], JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log('Delete training error: ' . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        'error' => 'Kunde inte ta bort träningen'
    ], JSON_UNESCAPED_UNICODE);
}
