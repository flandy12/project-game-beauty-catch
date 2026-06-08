<?php

require_once '../admin/config/database.php';

header('Content-Type: application/json');

try {

    $sql = "
        UPDATE antrian_produk
        SET sudah_tampil = 'N'
    ";

    if (!$conn->query($sql)) {
        throw new Exception($conn->error);
    }

    echo json_encode([
        'success' => true
    ]);

} catch (Exception $e) {

    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}