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

    if (!is_array($data)) {
        throw new InvalidArgumentException('Ogiltiga data');
    }

    $id = (int)($data['id'] ?? 0);
    $teamId = (int)($data['team_id'] ?? 0);
    $opponent = trim($data['opponent'] ?? '');
    $date = $data['match_date'] ?? '';
    $time = $data['match_time'] ?? '';
    $location = trim($data['location'] ?? '');
    $competition = trim($data['competition'] ?? '');
    $status = trim($data['status'] ?? '');
    $scoreUs = $data['score_us'] ?? null;
    $scoreOpponent = $data['score_opponent'] ?? null;
    $description = trim($data['description'] ?? '');

    if ($id <= 0 || $teamId <= 0 || $opponent === '' || $date === '') {
        throw new InvalidArgumentException('Fyll i lag, motståndare och datum');
    }

    $dateObject = DateTime::createFromFormat('!Y-m-d', $date);

    if (!$dateObject || $dateObject->format('Y-m-d') !== $date) {
        throw new InvalidArgumentException('Ogiltigt datum');
    }

    if ($time !== '' && !preg_match('/^\d{2}:\d{2}$/', $time)) {
        throw new InvalidArgumentException('Ogiltig tid');
    }

    $scoreUs = ($scoreUs === '' || $scoreUs === null) ? null : (int)$scoreUs;
    $scoreOpponent = ($scoreOpponent === '' || $scoreOpponent === null)
        ? null
        : (int)$scoreOpponent;

    $stmt = $pdo->prepare("
        UPDATE matches
        SET
            team_id = :team_id,
            opponent = :opponent,
            match_date = :match_date,
            match_time = :match_time,
            location = :location,
            competition = :competition,
            status = :status,
            score_us = :score_us,
            score_opponent = :score_opponent,
            description = :description
        WHERE id = :id
    ");

    $stmt->execute([
        'team_id' => $teamId,
        'opponent' => $opponent,
        'match_date' => $date,
        'match_time' => $time !== '' ? $time : null,
        'location' => $location !== '' ? $location : null,
        'competition' => $competition !== '' ? $competition : null,
        'status' => $status !== '' ? $status : null,
        'score_us' => $scoreUs,
        'score_opponent' => $scoreOpponent,
        'description' => $description !== '' ? $description : null,
        'id' => $id
    ]);

    echo json_encode([
        'success' => true,
        'message' => 'Matchen har uppdaterats'
    ], JSON_UNESCAPED_UNICODE);

} catch (InvalidArgumentException $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {
    error_log('Update match error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Kunde inte uppdatera matchen'
    ], JSON_UNESCAPED_UNICODE);
}