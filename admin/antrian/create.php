<?php

include '../config/database.php';

$produk = $conn->query("
SELECT *
FROM produk
WHERE aktif='Y'
ORDER BY nama_produk
");

?>

<!DOCTYPE html>
<html>

<head>

    <script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="bg-slate-100">

    <div class="max-w-xl mx-auto mt-10">

        <div class="bg-white p-8 rounded-xl shadow">

            <h1 class="text-2xl font-bold mb-6">
                Tambah Antrian
            </h1>

            <form action="store.php" method="POST">

                <div class="mb-4">

                    <label class="block mb-2">
                        Produk
                    </label>

                    <select
                        name="produk_id"
                        class="w-full border rounded-lg p-3">

                        <?php while ($item = $produk->fetch_assoc()) : ?>

                            <option value="<?= $item['id'] ?>">

                                <?= $item['nama_produk'] ?>

                            </option>

                        <?php endwhile; ?>

                    </select>

                </div>

                <div class="mb-6">

                    <label class="block mb-2">
                        Jumlah Kemunculan
                    </label>

                    <input
                        type="number"
                        name="jumlah"
                        value="1"
                        min="1"
                        class="w-full border rounded-lg p-3">

                </div>

                <button
                    class="bg-pink-600 text-white px-6 py-3 rounded-lg">

                    Simpan

                </button>

            </form>

        </div>

    </div>

</body>

</html>