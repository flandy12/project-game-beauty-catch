<?php

include '../config/database.php';

$id = isset($_POST['id'])
    ? (int)$_POST['id']
    : 0;

$nama_level = trim($_POST['nama_level']);
$gravity = (float)$_POST['gravity'];
$max_velocity = (float)$_POST['max_velocity'];
$perfect_hit = (int)$_POST['perfect_hit'];
$good_hit = (int)$_POST['good_hit'];
/*
|--------------------------------------------------------------------------
| Validasi
|--------------------------------------------------------------------------
*/

if (
    empty($nama_level) ||
    $gravity <= 0 ||
    $max_velocity <= 0 ||
    $perfect_hit <= 0 ||
    $good_hit <= 0
) {
    die('Data tidak valid');
}

/*
|--------------------------------------------------------------------------
| Update Data
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("
    UPDATE tingkat_kesulitan
    SET
        nama_level = ?,
        gravity = ?,
        max_velocity = ?,
        perfect_hit = ?,
        good_hit = ?,

    WHERE id = ?
");

$stmt->bind_param(
    "sddiisi",
    $nama_level,
    $gravity,
    $max_velocity,
    $perfect_hit,
    $good_hit,
    $id
);

$stmt->execute();

header("Location:index.php?success=update");
exit;
