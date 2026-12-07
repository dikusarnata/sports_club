
<?php
header("Content-Type: application/json; charset=UTF-8");
require_once __DIR__ . "/db.php";

try {
    $data = json_decode(file_get_contents("php://input"), true);
    $id = trim($data["medlemsnummer"] ?? "");

    if (!$id) {
        throw new Exception("Не вказано номер учасника");
    }

    $stmt = $pdo->prepare(
        "DELETE FROM eif_members WHERE medlemsnummer = ?"
    );

    $stmt->execute([$id]);

    if ($stmt->rowCount() === 0) {
        throw new Exception("Учасника не знайдено");
    }

    echo json_encode([
        "success" => true,
        "message" => "Учасника видалено"
    ], JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
