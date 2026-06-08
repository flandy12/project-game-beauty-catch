<?php

include __DIR__ . '/../config/database.php';

$pageTitle = 'Dashboard';

/*
|--------------------------------------------------------------------------
| Statistik Dashboard
|--------------------------------------------------------------------------
*/

$totalProduk = 0;
$totalStok = 0;
$produkHabis = 0;
$totalMainHariIni = 0;
$totalAntrian = 0;

/*
|--------------------------------------------------------------------------
| Total Produk
|--------------------------------------------------------------------------
*/

$result = $conn->query("
    SELECT COUNT(*) total
    FROM produk
");

if ($result) {
    $totalProduk = $result->fetch_assoc()['total'];
}

/*
|--------------------------------------------------------------------------
| Total Stok
|--------------------------------------------------------------------------
*/

$result = $conn->query("
    SELECT COALESCE(SUM(stok),0) total
    FROM produk
");

if ($result) {
    $totalStok = $result->fetch_assoc()['total'];
}

/*
|--------------------------------------------------------------------------
| Produk Habis
|--------------------------------------------------------------------------
*/

$result = $conn->query("
    SELECT COUNT(*) total
    FROM produk
    WHERE stok <= 0
");

if ($result) {
    $produkHabis = $result->fetch_assoc()['total'];
}

/*
|--------------------------------------------------------------------------
| Total Antrian
|--------------------------------------------------------------------------
*/

$cekAntrian = $conn->query("
    SHOW TABLES LIKE 'antrian_produk'
");

if ($cekAntrian && $cekAntrian->num_rows > 0) {

    $result = $conn->query("
        SELECT COUNT(*) total
        FROM antrian_produk
    ");

    if ($result) {
        $totalAntrian = $result->fetch_assoc()['total'];
    }
}

/*
|--------------------------------------------------------------------------
| Main Hari Ini
|--------------------------------------------------------------------------
*/

$cekRiwayat = $conn->query("
    SHOW TABLES LIKE 'riwayat_permainan'
");

if ($cekRiwayat && $cekRiwayat->num_rows > 0) {

    $result = $conn->query("
        SELECT COUNT(*) total
        FROM riwayat_permainan
        WHERE DATE(created_at) = CURDATE()
    ");

    if ($result) {
        $totalMainHariIni = $result->fetch_assoc()['total'];
    }
}

/*
|--------------------------------------------------------------------------
| Produk Terbaru
|--------------------------------------------------------------------------
*/

$produkTerbaru = $conn->query("
    SELECT *
    FROM produk
    ORDER BY id DESC
    LIMIT 5
");

ob_start();

?>

<div>

    <div class="mb-8">

        <h1 class="text-3xl font-bold text-slate-800">
            Dashboard
        </h1>

        <p class="text-slate-500 mt-2">
            Ringkasan aktivitas Beauty Game
        </p>

    </div>

    <!-- CARD -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-5 gap-6 mb-8">

        <div class="bg-white rounded-2xl p-6 shadow">

            <div class="text-slate-500">
                Total Produk
            </div>

            <div class="text-4xl font-bold text-pink-600 mt-2">
                <?= $totalProduk ?>
            </div>

        </div>

        <div class="bg-white rounded-2xl p-6 shadow">

            <div class="text-slate-500">
                Total Stok
            </div>

            <div class="text-4xl font-bold text-blue-600 mt-2">
                <?= $totalStok ?>
            </div>

        </div>

        <div class="bg-white rounded-2xl p-6 shadow">

            <div class="text-slate-500">
                Produk Habis
            </div>

            <div class="text-4xl font-bold text-red-600 mt-2">
                <?= $produkHabis ?>
            </div>

        </div>

        <div class="bg-white rounded-2xl p-6 shadow">

            <div class="text-slate-500">
                Main Hari Ini
            </div>

            <div class="text-4xl font-bold text-green-600 mt-2">
                <?= $totalMainHariIni ?>
            </div>

        </div>

        <div class="bg-white rounded-2xl p-6 shadow">

            <div class="text-slate-500">
                Total Antrian
            </div>

            <div class="text-4xl font-bold text-purple-600 mt-2">
                <?= $totalAntrian ?>
            </div>

        </div>

    </div>

    <!-- TABEL PRODUK -->
    <div class="bg-white rounded-2xl shadow overflow-hidden">

        <div class="p-6 border-b">

            <h2 class="text-xl font-bold">
                Produk Terbaru
            </h2>

        </div>

        <div class="overflow-x-auto">

            <table class="w-full">

                <thead>

                    <tr class="bg-slate-50">

                        <th class="text-left p-4">
                            Gambar
                        </th>

                        <th class="text-left p-4">
                            Nama Produk
                        </th>

                        <th class="text-left p-4">
                            Stok
                        </th>

                        <th class="text-left p-4">
                            Status
                        </th>

                    </tr>

                </thead>

                <tbody>

                    <?php if($produkTerbaru && $produkTerbaru->num_rows > 0): ?>

                        <?php while($row = $produkTerbaru->fetch_assoc()): ?>

                        <tr class="border-b">

                            <td class="p-4">

                                <?php if(!empty($row['gambar'])): ?>

                                    <img
                                        src="<?= $row['gambar'] ?>"
                                        class="w-14 h-14 rounded-lg object-cover border">

                                <?php else: ?>

                                    <div
                                        class="w-14 h-14 rounded-lg bg-slate-200 flex items-center justify-center">

                                        -

                                    </div>

                                <?php endif; ?>

                            </td>

                            <td class="p-4 font-medium">

                                <?= htmlspecialchars($row['nama_produk']) ?>

                            </td>

                            <td class="p-4">

                                <?= $row['stok'] ?>

                            </td>

                            <td class="p-4">

                                <?php if($row['stok'] > 0): ?>

                                    <span
                                        class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">

                                        Tersedia

                                    </span>

                                <?php else: ?>

                                    <span
                                        class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm">

                                        Habis

                                    </span>

                                <?php endif; ?>

                            </td>

                        </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>

                            <td
                                colspan="4"
                                class="text-center p-8 text-slate-500">

                                Belum ada produk

                            </td>

                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<?php

$content = ob_get_clean();

include __DIR__ . '/../layouts/master.php';