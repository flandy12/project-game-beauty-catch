<?php

include '../config/database.php';

/*
|--------------------------------------------------------------------------
| Ringkasan
|--------------------------------------------------------------------------
*/

$summary = $conn->query("
    SELECT
        COUNT(*) AS total_produk,
        COALESCE(SUM(stok),0) AS total_stok,
        SUM(CASE WHEN aktif='Y' THEN 1 ELSE 0 END) AS produk_aktif,
        SUM(CASE WHEN aktif='N' THEN 1 ELSE 0 END) AS produk_nonaktif
    FROM produk
")->fetch_assoc();

/*
|--------------------------------------------------------------------------
| Data Produk
|--------------------------------------------------------------------------
*/

$produk = $conn->query("
    SELECT *
    FROM produk
    ORDER BY id ASC
");

ob_start();

?>

<div class="flex justify-between items-center mb-6">

    <div>
        <h1 class="text-3xl font-bold text-gray-800">
            Laporan Produk
        </h1>

        <p class="text-gray-500 mt-1">
            Ringkasan data seluruh produk
        </p>
    </div>

    <button
        onclick="window.print()"
        class="bg-pink-600 hover:bg-pink-700 text-white px-5 py-2 rounded-lg print:hidden">
        Cetak Laporan
    </button>

</div>

<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">

    <div class="bg-white shadow rounded-xl p-5">
        <p class="text-gray-500 text-sm">
            Total Produk
        </p>

        <h2 class="text-3xl font-bold text-pink-600">
            <?= $summary['total_produk'] ?>
        </h2>
    </div>

    <div class="bg-white shadow rounded-xl p-5">
        <p class="text-gray-500 text-sm">
            Total Stok
        </p>

        <h2 class="text-3xl font-bold text-blue-600">
            <?= number_format($summary['total_stok']) ?>
        </h2>
    </div>

    <div class="bg-white shadow rounded-xl p-5">
        <p class="text-gray-500 text-sm">
            Produk Aktif
        </p>

        <h2 class="text-3xl font-bold text-green-600">
            <?= $summary['produk_aktif'] ?>
        </h2>
    </div>

    <div class="bg-white shadow rounded-xl p-5">
        <p class="text-gray-500 text-sm">
            Produk Nonaktif
        </p>

        <h2 class="text-3xl font-bold text-red-600">
            <?= $summary['produk_nonaktif'] ?>
        </h2>
    </div>

</div>

<div class="bg-white rounded-xl shadow overflow-hidden">

    <div class="p-4 border-b">

        <h2 class="font-semibold text-lg">
            Daftar Produk
        </h2>

    </div>

    <div class="overflow-x-auto">

        <table class="w-full">

            <thead class="bg-gray-50">

                <tr>

                    <th class="text-left p-4">
                        No
                    </th>

                    <th class="text-left p-4">
                        Gambar
                    </th>

                    <th class="text-left p-4">
                        Nama Produk
                    </th>

                    <th class="text-center p-4">
                        Stok
                    </th>

                    <th class="text-center p-4">
                        Status
                    </th>

                </tr>

            </thead>

            <tbody>

                <?php
                $no = 1;

                while($row = $produk->fetch_assoc()) :
                ?>

                <tr class="border-t hover:bg-gray-50">

                    <td class="p-4">
                        <?= $no++ ?>
                    </td>

                    <td class="p-4">

                        <?php if(!empty($row['gambar'])) : ?>

                            <img
                                src="<?= htmlspecialchars($row['gambar']) ?>"
                                alt="<?= htmlspecialchars($row['nama_produk']) ?>"
                                class="w-16 h-16 rounded-lg object-cover border">

                        <?php else : ?>

                            <span class="text-gray-400">
                                Tidak ada gambar
                            </span>

                        <?php endif; ?>

                    </td>

                    <td class="p-4 font-medium">
                        <?= htmlspecialchars($row['nama_produk']) ?>
                    </td>

                    <td class="p-4 text-center">
                        <?= number_format($row['stok']) ?>
                    </td>

                    <td class="p-4 text-center">

                        <?php if($row['aktif'] == 'Y') : ?>

                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
                                Aktif
                            </span>

                        <?php else : ?>

                            <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm">
                                Nonaktif
                            </span>

                        <?php endif; ?>

                    </td>

                </tr>

                <?php endwhile; ?>

            </tbody>

        </table>

    </div>

</div>

<div class="mt-6 text-sm text-gray-500">

    Dicetak pada :
    <?= date('d-m-Y H:i:s') ?>

</div>

<?php

$content = ob_get_clean();

$pageTitle = 'Laporan Produk';

include '../layouts/master.php';