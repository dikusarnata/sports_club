
<?php

header("Content-Type: application/json; charset=UTF-8");

require_once "db.php";

try {
   $sql = "SELECT
    medlemsnummer,
    fornamn,
    efternamn,
    fodelsear,
    kon,
    lag,
    medlem_sedan,
    epost,
    arsavgift_ar,
    belopp_eur,
    betald,
    betaldatum,
    betalningssatt
FROM eif_members
ORDER BY efternamn, fornamn";

    $stmt = $pdo->query($sql);

    $members = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(
        $members,
        JSON_UNESCAPED_UNICODE
    );

} catch (PDOException $e) {

    http_response_code(500);

    echo json_encode([
        "error" => "Не вдалося отримати учасників",
        "details" => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
