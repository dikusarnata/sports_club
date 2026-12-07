
<?php

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/db.php';

try {

    // Перевірка HTTP-методу
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);

        echo json_encode([
            'success' => false,
            'error' => 'Method not allowed'
        ], JSON_UNESCAPED_UNICODE);

        exit;
    }

    // Отримання JSON
    $data = json_decode(file_get_contents('php://input'), true);

    if (!is_array($data)) {
        throw new InvalidArgumentException('Некоректні дані');
    }

    // Отримання полів
    $teamId = filter_var(
        $data['team_id'] ?? null,
        FILTER_VALIDATE_INT
    );

    $opponent = trim($data['opponent'] ?? '');
    $matchDate = trim($data['match_date'] ?? '');
    $matchTime = trim($data['match_time'] ?? '');

    $location = trim($data['location'] ?? '');
    $competition = trim($data['competition'] ?? '');
    $description = trim($data['description'] ?? '');

    // Перевірка команди
    if ($teamId === false || $teamId === null || $teamId < 1) {
        throw new InvalidArgumentException('Оберіть команду');
    }

    // Перевірка суперника
    if ($opponent === '') {
        throw new InvalidArgumentException('Вкажіть суперника');
    }

    if (mb_strlen($opponent, 'UTF-8') > 255) {
        throw new InvalidArgumentException('Назва суперника занадто довга');
    }

    // Перевірка дати
    $dateObject = DateTime::createFromFormat('!Y-m-d', $matchDate);

    if (
        !$dateObject ||
        $dateObject->format('Y-m-d') !== $matchDate
    ) {
        throw new InvalidArgumentException('Некоректна дата матчу');
    }

    // Перевірка часу
    if (!preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d(?::[0-5]\d)?$/', $matchTime)) {
        throw new InvalidArgumentException('Некоректний час матчу');
    }

    // Перевірка необов'язкових полів
    if (mb_strlen($location, 'UTF-8') > 255) {
        throw new InvalidArgumentException('Назва місця занадто довга');
    }

    if (mb_strlen($competition, 'UTF-8') > 255) {
        throw new InvalidArgumentException('Назва турніру занадто довга');
    }

    // Перевірка існування команди
    $stmt = $pdo->prepare("
        SELECT id
        FROM teams
        WHERE id = :team_id
        LIMIT 1
    ");

    $stmt->execute([
        'team_id' => $teamId
    ]);

    if (!$stmt->fetch(PDO::FETCH_ASSOC)) {
        throw new InvalidArgumentException('Обрана команда не існує');
    }

    // Нормалізація часу до формату HH:MM:SS
    if (strlen($matchTime) === 5) {
        $matchTime .= ':00';
    }

    // Створення матчу
    $stmt = $pdo->prepare("
        INSERT INTO matches (
            team_id,
            opponent,
            match_date,
            match_time,
            location,
            competition,
            status,
            description
        ) VALUES (
            :team_id,
            :opponent,
            :match_date,
            :match_time,
            :location,
            :competition,
            :status,
            :description
        )
    ");

    $stmt->execute([
        'team_id' => $teamId,
        'opponent' => $opponent,
        'match_date' => $matchDate,
        'match_time' => $matchTime,
        'location' => $location !== '' ? $location : null,
        'competition' => $competition !== '' ? $competition : null,
        'status' => 'scheduled',
        'description' => $description !== '' ? $description : null
    ]);

    // Успішна відповідь
    echo json_encode([
        'success' => true,
        'message' => 'Матч успішно створено',
        'match_id' => (int)$pdo->lastInsertId()
    ], JSON_UNESCAPED_UNICODE);

} catch (InvalidArgumentException $e) {

    http_response_code(400);

    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {

    error_log('Create match error: ' . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'error' => 'Не вдалося створити матч'
    ], JSON_UNESCAPED_UNICODE);
}
