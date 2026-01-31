<?php
require __DIR__ . '/../config/database.php';

function fetchGroupedRows(PDO $pdo, string $tableName) {
    $stmt = $pdo->query("
        SELECT 
            code,
            title,
            col1,
            col2,
            col3,
            entry_date
        FROM $tableName
        ORDER BY entry_date ASC
    ");

    $grouped = [];

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $dateKey = $row['entry_date'];

        unset($row['entry_date']);

        if (!isset($grouped[$dateKey])) {
            $grouped[$dateKey] = [];
        }

        $grouped[$dateKey][] = $row;
    }

    return $grouped;
}

$general = fetchGroupedRows($pdo, 'grant_in_aid_general');
$capital = fetchGroupedRows($pdo, 'capital_assets_grants');
$salary  = fetchGroupedRows($pdo, 'grant_in_aid_salary');

$allDates = array_unique(array_merge(
    array_keys($general),
    array_keys($capital),
    array_keys($salary)
));

sort($allDates);

$snapshots = [];

foreach ($allDates as $date) {
    $snapshots[] = [
        "lastUpdated" => $date,
        "tables" => [
            [
                "priority"  => 1,
                "code"      => "31",
                "tableName" => "Grant-in-aid General",
                "data"      => $general[$date] ?? []
            ],
            [
                "priority"  => 2,
                "code"      => "35",
                "tableName" => "Grants for creation of Capital Assets",
                "data"      => $capital[$date] ?? []
            ],
            [
                "priority"  => 3,
                "code"      => "36",
                "tableName" => "Grant-in-aid Salary",
                "data"      => $salary[$date] ?? []
            ]
        ]
    ];
}

echo json_encode($snapshots);
