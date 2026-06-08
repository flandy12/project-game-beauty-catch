<?php

require_once '../admin/config/database.php';

header('Content-Type: application/json');

$data = [];

$sql = "
    SELECT
        nama_pengaturan,
        nilai
    FROM pengaturan_game
";

$result = $conn->query($sql);

if (!$result) {

    echo json_encode([
        'success' => false,
        'message' => $conn->error
    ]);

    exit;
}

while ($row = $result->fetch_assoc()) {

    $data[$row['nama_pengaturan']] =
        $row['nilai'];
}

echo json_encode([
    'success' => true,
    'data' => $data
]);