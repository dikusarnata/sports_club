
<?php

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/db.php';

try {

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        echo json_encode([
            'success' => false,
            'error' => 'Method not allowed'
        ]);
        exit;
    }

    $data = json_decode(file_get_contents('php://input'), true);

    if (!is_array($data)) {
        throw new InvalidArgumentException('Невірні дані');
    }

    $name = trim($data['namn'] ?? '');
    $date = $data['datum'] ?? '';
    $time = $data['tid'] ?? '';
    $place = trim($data['plats'] ?? '');

    if ($name === '' || $date === '') {
        throw new InvalidArgumentException(
            'Вкажіть назву та дату події'
        );
    }

    $dateObject = DateTime::createFromFormat('!Y-m-d', $date);

    if (!$dateObject || $dateObject->format('Y-m-d') !== $date) {
        throw new InvalidArgumentException('Невірна дата');
    }

    if ($time !== '' && !preg_match('/^\d{2}:\d{2}$/', $time)) {
        throw new InvalidArgumentException('Невірний час');
    }

    $stmt = $pdo->prepare("
        INSERT INTO calendar_events
            (title, event_type, event_date, start_time, location)
        VALUES
            (:title, :event_type, :event_date, :start_time, :location)
    ");

    $stmt->execute([
        'title' => $name,
        'event_type' => 'Свята клубу',
        'event_date' => $date,
        'start_time' => $time !== '' ? $time : null,
        'location' => $place !== '' ? $place : null
    ]);

    echo json_encode([
        'success' => true,
        'id' => $pdo->lastInsertId(),
        'message' => 'Подію успішно створено'
    ], JSON_UNESCAPED_UNICODE);

} catch (InvalidArgumentException $e) {

    http_response_code(400);

    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {

    error_log('Create event error: ' . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'error' => 'Не вдалося створити подію'
    ], JSON_UNESCAPED_UNICODE);
}
