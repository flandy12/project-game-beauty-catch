<?php

require_once '../admin/config/database.php';

header('Content-Type: application/json');

try {

    $sql = "
        SELECT
            p.id,
            p.nama_produk,
            p.gambar,
            p.stok,
            p.tingkat_kesulitan_id,

            COALESCE(k.gravity, 1.5) AS gravity,
            COALESCE(k.max_velocity, 12) AS max_velocity,
            COALESCE(k.perfect_hit, 40) AS perfect_hit,
            COALESCE(k.good_hit, 80) AS good_hit,

            ap.id AS antrian_id,
            ap.urutan_tampil

        FROM antrian_produk ap

        INNER JOIN produk p
            ON p.id = ap.produk_id

        LEFT JOIN tingkat_kesulitan k
            ON k.id = p.tingkat_kesulitan_id

        WHERE
            ap.sudah_tampil = 'N'
            AND p.aktif = 'Y'
            AND p.stok > 0

        ORDER BY ap.urutan_tampil ASC

        LIMIT 1
    ";

    $result = $conn->query($sql);

    if (!$result) {
        throw new Exception($conn->error);
    }

    $data = $result->fetch_assoc();

    if (!$data) {

        echo json_encode([
            'success' => false,
            'message' => 'Produk habis'
        ]);
        exit;
    }

    if (!empty($data['gambar'])) {

        $data['gambar'] =
            '/game/admin/' .
            ltrim(
                $data['gambar'],
                './'
            );
    }

    echo json_encode([
        'success' => true,
        'data' => $data
    ]);

} catch (Exception $e) {

    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}