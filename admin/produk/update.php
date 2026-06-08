<?php

include '../config/database.php';

$id          = (int) $_POST['id'];
$nama_produk = trim($_POST['nama_produk']);
$stok        = (int) $_POST['stok'];
$aktif       = $_POST['aktif'];

/*
|--------------------------------------------------------------------------
| Ambil gambar lama
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("
    SELECT gambar
    FROM produk
    WHERE id = ?
");

$stmt->bind_param("i", $id);
$stmt->execute();

$produk = $stmt
    ->get_result()
    ->fetch_assoc();

$gambar = $produk['gambar'];

/*
|--------------------------------------------------------------------------
| Upload gambar baru
|--------------------------------------------------------------------------
*/

if (
    isset($_FILES['gambar']) &&
    $_FILES['gambar']['error'] == 0
) {

    $ext = strtolower(
        pathinfo(
            $_FILES['gambar']['name'],
            PATHINFO_EXTENSION
        )
    );

    $allowed = [
        'jpg',
        'jpeg',
        'png',
        'webp'
    ];

    if (!in_array($ext, $allowed)) {

        die("Format gambar tidak valid");
    }

    $namaFile =
        uniqid() . '.' . $ext;

    $target =
        "../uploads/" . $namaFile;

    move_uploaded_file(
        $_FILES['gambar']['tmp_name'],
        $target
    );

    if (
        !empty($gambar) &&
        file_exists($gambar)
    ) {
        @unlink($gambar);
    }

    $gambar = $target;
}

/*
|--------------------------------------------------------------------------
| Update Database
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("
    UPDATE produk
    SET
        nama_produk = ?,
        gambar = ?,
        stok = ?,
        aktif = ?
    WHERE id = ?
");

$stmt->bind_param(
    "ssiisi",
    $nama_produk,
    $gambar,
    $stok,
    $aktif,
    $id
);

$stmt->execute();

header("Location:index.php");
exit;
