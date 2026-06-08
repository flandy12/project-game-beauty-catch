<?php

include '../config/database.php';

$id = isset($_GET['id'])
    ? (int)$_GET['id']
    : 0;

$stmt = $conn->prepare("
    SELECT *
    FROM produk
    WHERE id = ?
");

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Produk tidak ditemukan");
}

$produk = $result->fetch_assoc();

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <title>Edit Produk</title>

    <script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="bg-slate-100">

<div class="max-w-4xl mx-auto mt-10">

    <div class="bg-white rounded-2xl shadow p-8">

        <div class="flex justify-between items-center mb-8">

            <div>

                <h1 class="text-3xl font-bold">
                    Edit Produk
                </h1>

                <p class="text-slate-500">
                    Ubah data produk game
                </p>

            </div>

            <a
                href="index.php"
                class="bg-slate-500 text-white px-5 py-3 rounded-lg">

                Kembali

            </a>

        </div>

        <form
            action="update.php"
            method="POST"
            enctype="multipart/form-data">

            <input
                type="hidden"
                name="id"
                value="<?= $produk['id'] ?>">

            <!-- Nama Produk -->
            <div class="mb-5">

                <label class="block mb-2 font-medium">
                    Nama Produk
                </label>

                <input
                    type="text"
                    name="nama_produk"
                    value="<?= htmlspecialchars($produk['nama_produk']) ?>"
                    required
                    class="w-full border rounded-lg p-3">

            </div>

            <!-- Gambar Lama -->
            <div class="mb-5">

                <label class="block mb-2 font-medium">
                    Gambar Saat Ini
                </label>

                <?php if(!empty($produk['gambar'])): ?>

                    <img
                        src="<?= $produk['gambar'] ?>"
                        class="w-32 h-32 rounded-lg border object-cover">

                <?php else: ?>

                    <div class="text-red-500">
                        Belum ada gambar
                    </div>

                <?php endif; ?>

            </div>

            <!-- Upload Baru -->
            <div class="mb-5">

                <label class="block mb-2 font-medium">
                    Ganti Gambar
                </label>

                <input
                    type="file"
                    name="gambar"
                    class="w-full border rounded-lg p-3">

                <small class="text-slate-500">
                    Kosongkan jika tidak ingin mengganti gambar
                </small>

            </div>

            <!-- Stok -->
            <div class="mb-5">

                <label class="block mb-2 font-medium">
                    Stok
                </label>

                <input
                    type="number"
                    name="stok"
                    min="0"
                    value="<?= $produk['stok'] ?>"
                    class="w-full border rounded-lg p-3">

            </div>

            <!-- Status -->
            <div class="mb-8">

                <label class="block mb-2 font-medium">
                    Status
                </label>

                <select
                    name="aktif"
                    class="w-full border rounded-lg p-3">

                    <option
                        value="Y"
                        <?= $produk['aktif'] == 'Y' ? 'selected' : '' ?>>
                        Aktif
                    </option>

                    <option
                        value="N"
                        <?= $produk['aktif'] == 'N' ? 'selected' : '' ?>>
                        Nonaktif
                    </option>

                </select>

            </div>

            <button
                type="submit"
                class="bg-pink-600 hover:bg-pink-700 text-white px-8 py-3 rounded-lg">

                Simpan Perubahan

            </button>

        </form>

    </div>

</div>

</body>

</html>