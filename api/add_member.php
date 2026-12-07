
<?php

header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . "/db.php";

try {

    // Отримуємо JSON від JavaScript
    $data = json_decode(file_get_contents("php://input"), true);

    if (!is_array($data)) {
        throw new Exception("Некоректні дані");
    }

    // Перевіряємо обов'язкові поля
    $medlemsnummer = trim($data["medlemsnummer"] ?? "");
    $fornamn = trim($data["fornamn"] ?? "");
    $efternamn = trim($data["efternamn"] ?? "");

    if (!$medlemsnummer || !$fornamn || !$efternamn) {
        throw new Exception("Заповніть обов'язкові поля");
    }

    // Підготовка даних
    $fodelsear = $data["fodelsear"] ?? null;
    $kon = trim($data["kon"] ?? "");
    $lag = trim($data["lag"] ?? "");
    $medlem_sedan = $data["medlem_sedan"] ?? null;
    $epost = trim($data["epost"] ?? "");

    // Перевірка дублювання номера учасника
    $check = $pdo->prepare(
        "SELECT medlemsnummer FROM eif_members WHERE medlemsnummer = ?"
    );

    $check->execute([$medlemsnummer]);

    if ($check->fetch()) {
        throw new Exception("Цей номер учасника вже існує");
    }

    // Додавання нового учасника
    $sql = "INSERT INTO eif_members
            (medlemsnummer, fornamn, efternamn, fodelsear,
             kon, lag, medlem_sedan, epost)
            VALUES
            (:medlemsnummer, :fornamn, :efternamn, :fodelsear,
             :kon, :lag, :medlem_sedan, :epost)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":medlemsnummer" => $medlemsnummer,
        ":fornamn" => $fornamn,
        ":efternamn" => $efternamn,
        ":fodelsear" => $fodelsear ?: null,
        ":kon" => $kon ?: null,
        ":lag" => $lag ?: null,
        ":medlem_sedan" => $medlem_sedan ?: null,
        ":epost" => $epost ?: null
    ]);

    echo json_encode([
        "success" => true,
        "message" => "Учасника успішно додано"
    ], JSON_UNESCAPED_UNICODE);

} catch (Exception $e) {

    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);

} catch (PDOException $e) {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Помилка бази даних",
        "details" => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
