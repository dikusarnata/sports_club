
<?php

// ==================================================
// DELETE TEAM API
// TA BORT LAG
// ВИДАЛИТИ КОМАНДУ
// ==================================================

header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . "/db.php";

try {

    $data = json_decode(
        file_get_contents("php://input"),
        true
    );

    if (!is_array($data)) {
        throw new Exception("Ogiltig begäran.");
    }

    $id = filter_var(
        $data["id"] ?? null,
        FILTER_VALIDATE_INT
    );

    if (!$id || $id <= 0) {
        throw new Exception("Ogiltigt lag-ID.");
    }

    $stmt = $pdo->prepare(
        "DELETE FROM teams WHERE id = :id"
    );

    $stmt->execute([
        ":id" => $id
    ]);

    if ($stmt->rowCount() === 0) {
        throw new Exception("Laget hittades inte.");
    }

    echo json_encode([
        "success" => true,
        "message" => "Laget har tagits bort."
    ], JSON_UNESCAPED_UNICODE);

} catch (PDOException $e) {

    http_response_code(500);

    error_log($e->getMessage());

    echo json_encode([
        "success" => false,
        "message" => "Kunde inte ta bort laget. Kontrollera om laget är kopplat till tränare eller deltagare."
    ], JSON_UNESCAPED_UNICODE);

} catch (Exception $e) {

    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);

}
