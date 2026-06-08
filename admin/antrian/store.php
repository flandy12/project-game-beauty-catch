<?php

include '../config/database.php';

$produk_id = (int)$_POST['produk_id'];
$jumlah = (int)$_POST['jumlah'];

$getUrutan = $conn->query("
SELECT
COALESCE(MAX(urutan_tampil),0)
AS terakhir
FROM antrian_produk
");

$terakhir =
    $getUrutan
        ->fetch_assoc()['terakhir'];

for ($i = 1; $i <= $jumlah; $i++) {

    $terakhir++;

    $stmt = $conn->prepare("
    INSERT INTO antrian_produk
    (
        produk_id,
        urutan_tampil
    )
    VALUES
    (
        ?,
        ?
    )
    ");

    $stmt->bind_param(
        "ii",
        $produk_id,
        $terakhir
    );

    $stmt->execute();
}

header("Location:index.php");
exit;
