<?php

include '../config/database.php';

$stmt = $conn->prepare("
INSERT INTO tingkat_kesulitan
(
    nama_level,
    gravity,
    max_velocity,
    perfect_hit,
    good_hit,
    warna
)
VALUES
(
    ?, ?, ?, ?, ?, ?
)
");

$stmt->bind_param(
    "sddiis",

    $_POST['nama_level'],
    $_POST['gravity'],
    $_POST['max_velocity'],
    $_POST['perfect_hit'],
    $_POST['good_hit'],
    $_POST['warna']
);

$stmt->execute();

header("Location:index.php");
exit;
