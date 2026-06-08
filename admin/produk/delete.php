<?php

include '../config/database.php';

$id = isset($_GET['id'])
    ? (int)$_GET['id']
    : 0;

if ($id <= 0) {

    header("Location:index.php");
    exit;
}

/*
|--------------------------------------------------------------------------
| Ambil Data Produk
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("
    SELECT gambar
    FROM produk
    WHERE id = ?
");

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {

    header("Location:index.php");
    exit;
}

$produk = $result->fetch_assoc();

/*
|--------------------------------------------------------------------------
| Hapus Gambar
|--------------------------------------------------------------------------
*/

if (
    !empty($produk['gambar']) &&
    file_exists($produk['gambar'])
) {

    unlink($produk['gambar']);
}

/*
|--------------------------------------------------------------------------
| Hapus Produk
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("
    DELETE FROM produk
    WHERE id = ?
");

$stmt->bind_param("i", $id);

$stmt->execute();

/*
|--------------------------------------------------------------------------
| Redirect
|--------------------------------------------------------------------------
*/

header("Location:index.php?success=delete");
exit;
