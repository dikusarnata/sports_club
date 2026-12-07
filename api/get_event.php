<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/db.php';

try {
    // 1. Беремо id з адреси (?id=5) і перевіряємо, що це число
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

    if (!$id || $id < 1) {
        http_response_code(400);
        echo json_encode(['error' => 'Ogiltigt evenemangs-ID']);
        exit;
    }

    // 2. Шукаємо подію в базі (prepare + execute захищають від SQL-ін'єкцій)
    $stmt = $pdo->prepare("
        SELECT
            id,
            title      AS namn,
            event_date AS datum,
            start_time AS tid,
            location   AS plats
        FROM calendar_events
        WHERE id = :id
        LIMIT 1
    ");
    $stmt->execute(['id' => $id]);
    $event = $stmt->fetch(PDO::FETCH_ASSOC);

    // 3. Якщо такої події немає, відповідаємо кодом 404
    if (!$event) {
        http_response_code(404);
        echo json_encode(['error' => 'Evenemanget hittades inte']);
        exit;
    }

    // 4. Віддаємо подію як JSON
    echo json_encode($event, JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {
    error_log('Get event error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Kunde inte hämta evenemanget']);
}