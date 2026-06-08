<?php

include '../config/database.php';

$data =
    json_decode(
        file_get_contents(
            'php://input'
        ),
        true
    );

foreach ($data as $item) {

    $stmt = $conn->prepare("
    UPDATE antrian_produk
    SET urutan_tampil=?
    WHERE id=?
    ");

    $stmt->bind_param(
        "ii",
        $item['urutan_tampil'],
        $item['id']
    );

    $stmt->execute();
}

echo json_encode([
    'success' => true
]);
