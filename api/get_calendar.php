
  
<?php

header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/db.php';

try {
    if (isset($_GET['year'])) {
        $year = $_GET['year'];

        if (!preg_match('/^\d{4}$/', $year) || (int)$year < 1000 || (int)$year > 9999) {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'Ogiltigt år'], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $startDate = $year . '-01-01';
        $endDate = $year . '-12-31';

    } elseif (isset($_GET['month'])) {
        $month = $_GET['month'];

        if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'Ogiltig månad'], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $startDate = $month . '-01';
        $startObject = new DateTime($startDate);
        $endDate = $startObject->modify('last day of this month')->format('Y-m-d');

    } else {
        $date = $_GET['date'] ?? date('Y-m-d');
        $dateObject = DateTime::createFromFormat('!Y-m-d', $date);

        if (!$dateObject || $dateObject->format('Y-m-d') !== $date) {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'Ogiltigt datum'], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $startDate = $date;
        $endDate = $date;
    }

    // 1. Тренування
    $trainingSql = "
        SELECT
            t.id,
            t.namn,
            t.kategori,
            t.datum,
            t.veckodag,
            t.tid,
            t.plats,
            t.max_deltagare,
            t.antal_anmalda,
            GROUP_CONCAT(
                DISTINCT teams.team_name
                ORDER BY teams.team_name
                SEPARATOR ', '
            ) AS team_names
        FROM eif_trainings t
        LEFT JOIN team_trainings tt ON tt.training_id = t.id
        LEFT JOIN teams ON teams.id = tt.team_id
        WHERE t.datum BETWEEN :start_date AND :end_date
        GROUP BY
            t.id, t.namn, t.kategori, t.datum, t.veckodag,
            t.tid, t.plats, t.max_deltagare, t.antal_anmalda
    ";

    $stmt = $pdo->prepare($trainingSql);
    $stmt->execute(['start_date' => $startDate, 'end_date' => $endDate]);
    $trainings = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($trainings as &$training) {
        $training['type'] = 'training';
        $training['record_type'] = 'training';
    }
    unset($training);

    // 2. Звичайні події
    $columnsStmt = $pdo->query("SHOW COLUMNS FROM calendar_events");
    $eventColumns = $columnsStmt->fetchAll(PDO::FETCH_COLUMN);

    $findColumn = function (array $candidates) use ($eventColumns) {
        foreach ($candidates as $candidate) {
            if (in_array($candidate, $eventColumns, true)) {
                return $candidate;
            }
        }
        return null;
    };

    $eventIdColumn = $findColumn(['id']);
    $eventNameColumn = $findColumn(['namn', 'name', 'title', 'event_name']);
    $eventDateColumn = $findColumn(['datum', 'date', 'event_date', 'start_date']);
    $eventTimeColumn = $findColumn(['tid', 'time', 'event_time', 'start_time']);
    $eventPlaceColumn = $findColumn(['plats', 'place', 'location', 'event_location']);

    if (!$eventIdColumn || !$eventNameColumn || !$eventDateColumn) {
        throw new RuntimeException('calendar_events saknar nödvändiga kolumner');
    }

    $quoteColumn = function ($column) {
        return '`' . str_replace('`', '``', $column) . '`';
    };

    $eventSql = "
        SELECT *
        FROM calendar_events
        WHERE " . $quoteColumn($eventDateColumn) . " BETWEEN :start_date AND :end_date
    ";

    $eventStmt = $pdo->prepare($eventSql);
    $eventStmt->execute(['start_date' => $startDate, 'end_date' => $endDate]);
    $eventsFromDatabase = $eventStmt->fetchAll(PDO::FETCH_ASSOC);

    $events = [];

    foreach ($eventsFromDatabase as $event) {
        $events[] = [
            'id' => $event[$eventIdColumn],
            'namn' => $event[$eventNameColumn],
            'datum' => $event[$eventDateColumn],
            'tid' => $eventTimeColumn ? ($event[$eventTimeColumn] ?? '') : '',
            'plats' => $eventPlaceColumn ? ($event[$eventPlaceColumn] ?? '') : '',
            'team_names' => $event['team_names'] ?? '',
            'type' => 'event',
            'record_type' => 'event'
        ];
    }

    // 3. Матчі
    $matchSql = "
        SELECT
            m.id,
            m.team_id,
            m.opponent,
            m.match_date AS datum,
            m.match_time AS tid,
            m.location AS plats,
            m.competition,
            m.status,
            m.score_us,
            m.score_opponent,
            m.description,
            t.team_name,
            CONCAT(t.team_name, ' – ', m.opponent) AS namn
        FROM matches m
        INNER JOIN teams t ON t.id = m.team_id
        WHERE m.match_date BETWEEN :start_date AND :end_date
    ";

    $matchStmt = $pdo->prepare($matchSql);
    $matchStmt->execute(['start_date' => $startDate, 'end_date' => $endDate]);
    $matches = $matchStmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($matches as &$match) {
        $match['team_names'] = $match['team_name'];
        $match['type'] = 'match';
        $match['record_type'] = 'match';
    }
    unset($match);

    // 4. Об'єднання і сортування
    $calendarItems = array_merge($trainings, $events, $matches);

    usort($calendarItems, function ($a, $b) {
        $dateCompare = strcmp((string)($a['datum'] ?? ''), (string)($b['datum'] ?? ''));
        if ($dateCompare !== 0) {
            return $dateCompare;
        }

        $timeCompare = strcmp((string)($a['tid'] ?? ''), (string)($b['tid'] ?? ''));
        if ($timeCompare !== 0) {
            return $timeCompare;
        }

        return strcmp((string)($a['namn'] ?? ''), (string)($b['namn'] ?? ''));
    });

    echo json_encode(
        $calendarItems,
        JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE
    );

} catch (PDOException $e) {
    error_log('Calendar API error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Kunde inte hämta kalendern'], JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {
    error_log('Calendar API error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Kunde inte hämta kalendern'], JSON_UNESCAPED_UNICODE);
}
