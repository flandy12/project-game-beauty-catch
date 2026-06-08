<?php

include '../config/database.php';

$nama_produk = trim($_POST['nama_produk']);
$stok        = (int) $_POST['stok'];
$aktif       = $_POST['aktif'];

$gambar = null;

/*
|--------------------------------------------------------------------------
| Upload Gambar
|--------------------------------------------------------------------------
*/

if (
    isset($_FILES['gambar']) &&
    $_FILES['gambar']['error'] === UPLOAD_ERR_OK
) {

    $folderUpload = '../uploads/produk/';

    // Buat folder jika belum ada
    if (!is_dir($folderUpload)) {
        mkdir($folderUpload, 0755, true);
    }

    $allowedExtension = [
        'jpg',
        'jpeg',
        'png',
        'webp'
    ];

    $extension = strtolower(
        pathinfo(
            $_FILES['gambar']['name'],
            PATHINFO_EXTENSION
        )
    );

    // Validasi ekstensi
    if (!in_array($extension, $allowedExtension)) {
        die('Format gambar harus JPG, JPEG, PNG, atau WEBP');
    }

    // Validasi ukuran (2MB)
    if ($_FILES['gambar']['size'] > 2 * 1024 * 1024) {
        die('Ukuran gambar maksimal 2 MB');
    }

    // Nama file unik
    $namaFile =
        time() .
        '_' .
        uniqid() .
        '.' .
        $extension;

    // Pindahkan file
    if (
        move_uploaded_file(
            $_FILES['gambar']['tmp_name'],
            $folderUpload . $namaFile
        )
    ) {
        // Simpan path relatif ke database
        $gambar = 'uploads/produk/' . $namaFile;
    }
}

/*
|--------------------------------------------------------------------------
| Simpan Produk
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("
    INSERT INTO produk
    (
        nama_produk,
        gambar,
        stok,
        aktif
    )
    VALUES
    (
        ?, ?, ?, ?, ?
    )
");

$stmt->bind_param(
    "ssiis",
    $nama_produk,
    $gambar,
    $stok,
    $aktif
);

if ($stmt->execute()) {

    header("Location: index.php?success=1");
    exit;

} else {

    echo "Gagal menyimpan data: " . $stmt->error;

}

$stmt->close();
$conn->close();