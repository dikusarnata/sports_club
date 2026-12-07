
<?php
header("Content-Type: application/json; charset=UTF-8");
require_once __DIR__ . "/db.php";

try {
    $data = json_decode(file_get_contents("php://input"), true);

    $id = trim((string)($data["medlemsnummer"] ?? ""));

    if ($id === "") {
        throw new Exception("Не вказано номер учасника");
    }

    // Перевіряємо, чи існує учасник
    $check = $pdo->prepare(
        "SELECT betald FROM eif_members WHERE medlemsnummer = ?"
    );
    $check->execute([$id]);

    $currentStatus = $check->fetchColumn();

    if ($currentStatus === false) {
        throw new Exception("Учасника не знайдено");
    }

    // Перемикаємо статус оплати
    $stmt = $pdo->prepare("
        UPDATE eif_members
        SET
            betald = CASE
                WHEN COALESCE(betald, 0) = 1 THEN 0
                ELSE 1
            END,
            betaldatum = CASE
                WHEN COALESCE(betald, 0) = 1 THEN NULL
                ELSE CURDATE()
            END,
            arsavgift_ar = COALESCE(arsavgift_ar, YEAR(CURDATE()))
        WHERE medlemsnummer = ?
    ");

    $stmt->execute([$id]);

    // Отримуємо новий статус
    $stmt = $pdo->prepare(
        "SELECT betald FROM eif_members WHERE medlemsnummer = ?"
    );
    $stmt->execute([$id]);

    echo json_encode([
        "success" => true,
        "betald" => (int)$stmt->fetchColumn()
    ], JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {
    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
