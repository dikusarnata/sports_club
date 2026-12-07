<?php

header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/db.php';

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        echo json_encode(['success' => false, 'error' => 'Method not allowed']);
        exit;
    }

    $data = json_decode(file_get_contents('php://input'), true);

    $id = (int)($data['id'] ?? 0);
    $name = trim($data['namn'] ?? '');
    $date = $data['datum'] ?? '';
    $time = $data['tid'] ?? '';
    $place = trim($data['plats'] ?? '');

    if ($id <= 0 || $name === '' || $date === '') {
        throw new InvalidArgumentException('Ange namn och datum');
    }

    $dateObject = DateTime::createFromFormat('!Y-m-d', $date);

    if (!$dateObject || $dateObject->format('Y-m-d') !== $date) {
        throw new InvalidArgumentException('Ogiltigt datum');
    }

    if ($time !== '' && !preg_match('/^\d{2}:\d{2}$/', $time)) {
        throw new InvalidArgumentException('Ogiltig tid');
    }

    $stmt = $pdo->prepare("
        UPDATE calendar_events
        SET title = :title,
            event_date = :event_date,
            start_time = :start_time,
            location = :location
        WHERE id = :id
    ");

    $stmt->execute([
        'title' => $name,
        'event_date' => $date,
        'start_time' => $time !== '' ? $time : null,
        'location' => $place !== '' ? $place : null,
        'id' => $id
    ]);

    echo json_encode([
        'success' => true,
        'message' => 'Evenemanget har uppdaterats'
    ], JSON_UNESCAPED_UNICODE);

} catch (InvalidArgumentException $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {
    error_log('Update event error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Kunde inte uppdatera evenemanget'
    ], JSON_UNESCAPED_UNICODE);
}