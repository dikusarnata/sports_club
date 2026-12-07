

<?php
header("Content-Type: application/json; charset=UTF-8");
require_once __DIR__ . "/db.php";

try {
    $data = json_decode(file_get_contents("php://input"), true);

    $id = trim($data["medlemsnummer"] ?? "");
    $first = trim($data["fornamn"] ?? "");
    $last = trim($data["efternamn"] ?? "");
    $team = trim($data["lag"] ?? "");
    $email = trim($data["epost"] ?? "");

    $betald = $data["betald"] ?? null;

    if (!$id || !$first || !$last) {
        throw new Exception("Fyll i obligatoriska fält");
    }

    if (!in_array((string)$betald, ["0", "1"], true)) {
        throw new Exception("Ogiltig betalningsstatus");
    }

    $stmt = $pdo->prepare("
        UPDATE eif_members
        SET fornamn = ?,
            efternamn = ?,
            lag = ?,
            epost = ?,
            betald = ?
        WHERE medlemsnummer = ?
    ");

    $stmt->execute([
        $first,
        $last,
        $team ?: null,
        $email ?: null,
        (int)$betald,
        $id
    ]);

    echo json_encode([
        "success" => true,
        "message" => "Medlemsuppgifterna har uppdaterats"
    ], JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {
    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
