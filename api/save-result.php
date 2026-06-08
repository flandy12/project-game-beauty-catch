<?php

require_once '../admin/config/database.php';

header('Content-Type: application/json');

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$produkId = isset($_POST['produk_id'])
    ? (int)$_POST['produk_id']
    : 0;

$hasil = isset($_POST['hasil'])
    ? trim($_POST['hasil'])
    : 'MISS';

$skor = isset($_POST['skor'])
    ? (int)$_POST['skor']
    : 0;

if ($produkId <= 0) {

    echo json_encode([
        'success' => false,
        'message' => 'Produk tidak valid'
    ]);

    exit;
}

try {

    $conn->begin_transaction();

    /*
     * Simpan riwayat permainan
     */
    $stmt = $conn->prepare("
        INSERT INTO riwayat_permainan
        (
            produk_id,
            hasil,
            skor
        )
        VALUES (?, ?, ?)
    ");

    $stmt->bind_param(
        "isi",
        $produkId,
        $hasil,
        $skor
    );

    $stmt->execute();
    $stmt->close();

    /*
     * Kurangi stok hanya jika menang
     */
    if ($hasil === 'PERFECT' || $hasil === 'GOOD') {

        $stmt = $conn->prepare("
            UPDATE produk
            SET stok = stok - 1
            WHERE id = ?
            AND stok > 0
        ");

        $stmt->bind_param(
            "i",
            $produkId
        );

        $stmt->execute();
        $stmt->close();

        /*
         * Ambil stok terbaru
         */
        $stmt = $conn->prepare("
            SELECT stok
            FROM produk
            WHERE id = ?
        ");

        $stmt->bind_param(
            "i",
            $produkId
        );

        $stmt->execute();

        $stmt->bind_result($stok);
        $stmt->fetch();
        $stmt->close();

        /*
         * Jika stok habis
         */
        if ((int)$stok <= 0) {

            $stmt = $conn->prepare("
                UPDATE antrian_produk
                SET sudah_tampil = 'Y'
                WHERE produk_id = ?
            ");

            $stmt->bind_param(
                "i",
                $produkId
            );

            $stmt->execute();
            $stmt->close();
        }
    }

    $conn->commit();

    echo json_encode([
        'success' => true
    ]);

} catch (Exception $e) {

    $conn->rollback();

    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}