
<?php
header('Content-Type: text/plain; charset=utf-8');

try {
    $pdo = new PDO(
        'mysql:host=localhost;dbname=sports_club;charset=utf8mb4',
        'root',
        '',
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]
    );

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Помилка: очікується POST-запит.');
    }

    $data = json_decode(
        file_get_contents('php://input'),
        true,
        512,
        JSON_THROW_ON_ERROR
    );

    $pdo->beginTransaction();

    // ІМПОРТ УЧАСНИКІВ
    $s = $pdo->prepare("
        INSERT INTO eif_members
        (medlemsnummer, fornamn, efternamn, fodelsear, kon, lag,
         medlem_sedan, epost, arsavgift_ar, belopp_eur, betald,
         betaldatum, betalningssatt, vardnadshavare)
        SELECT ?,?,?,?,?,?,?,?,?,?,?,?,?,?
        FROM DUAL
        WHERE NOT EXISTS (
            SELECT 1 FROM eif_members WHERE medlemsnummer = ?
        )
    ");

    $n = 0;

    foreach ($data['members']['medlemmar'] as $r) {
        $a = $r['arsavgift'];

        $s->execute([
            $r['medlemsnummer'],
            $r['fornamn'],
            $r['efternamn'],
            $r['fodelsear'],
            $r['kon'],
            $r['lag'],
            $r['medlem_sedan'],
            $r['epost'],
            $a['ar'],
            $a['belopp_eur'],
            $a['betald'] ? 1 : 0,
            $a['betaldatum'] ?? null,
            $a['betalningssatt'] ?? null,
            $r['vardnadshavare'] ?? null,
            $r['medlemsnummer']
        ]);

        $n += $s->rowCount();
    }

    echo "eif_members: $n нових\n";

    // ІМПОРТ ТРЕНУВАНЬ
    $s = $pdo->prepare("
        INSERT INTO eif_trainings
        (id, namn, kategori, datum, veckodag, tid, plats,
         max_deltagare, antal_anmalda)
        SELECT ?,?,?,?,?,?,?,?,?
        FROM DUAL
        WHERE NOT EXISTS (
            SELECT 1 FROM eif_trainings WHERE id = ?
        )
    ");

    $n = 0;

    foreach ($data['trainings']['aktiviteter'] as $r) {
        $s->execute([
            $r['id'],
            $r['namn'],
            $r['kategori'],
            $r['datum'],
            $r['veckodag'],
            $r['tid'],
            $r['plats'],
            $r['max_deltagare'],
            $r['antal_anmälda'],
            $r['id']
        ]);

        $n += $s->rowCount();
    }

    echo "eif_trainings: $n нових\n";

    $pdo->commit();

    echo "\nІМПОРТ УСПІШНО ЗАВЕРШЕНО!";

} catch (Throwable $e) {

    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }

    http_response_code(500);

    echo "\nПОМИЛКА: " . $e->getMessage();
}
