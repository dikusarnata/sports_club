
<?php
header('Content-Type: application/json; charset=utf-8');

require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false]);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

$id = (int)($data['id'] ?? 0);
$name = trim($data['coach_name'] ?? '');
$email = trim($data['coach_email'] ?? '');
$phone = trim($data['coach_phone'] ?? '');
$teamId = $data['team_id'] ?? null;

if ($id <= 0 || $name === '') {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Invalid coach data'
    ]);
    exit;
}

if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Invalid email'
    ]);
    exit;
}

try {
    $stmt = $pdo->prepare("
        UPDATE coaches
        SET
            coach_name = :name,
            coach_email = :email,
            coach_phone = :phone,
            team_id = :team_id
        WHERE id = :id
    ");

    $stmt->execute([
        ':name' => $name,
        ':email' => $email ?: null,
        ':phone' => $phone ?: null,
        ':team_id' => ($teamId !== null && $teamId !== '')
            ? (int)$teamId
            : null,
        ':id' => $id
    ]);

    echo json_encode(['success' => true]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Could not update coach'
    ]);
}
