<?php

include __DIR__ . '/../config/database.php';

$pageTitle = 'Produk';

$produk = $conn->query("
    SELECT *
    FROM produk
    ORDER BY id ASC
");

ob_start();

?>

<div class="flex justify-between items-center mb-8">

    <div>

        <h1 class="text-3xl font-bold">
            Manajemen Produk
        </h1>

        <p class="text-slate-500">
            Kelola produk yang akan muncul pada game
        </p>

    </div>

    <a
        href="create.php"
        class="bg-pink-600 hover:bg-pink-700 text-white px-5 py-3 rounded-lg">

        + Tambah Produk

    </a>

</div>

<div class="bg-white rounded-2xl shadow overflow-hidden">

    <table class="w-full">

        <thead>

            <tr class="bg-slate-50">

                <th class="p-4 text-left">
                    Gambar
                </th>

                <th class="p-4 text-left">
                    Produk
                </th>

                <th class="p-4 text-left">
                    Stok
                </th>


                <th class="p-4 text-left">
                    Status
                </th>

                <th class="p-4 text-center">
                    Aksi
                </th>

            </tr>

        </thead>

        <tbody>

            <?php if($produk && $produk->num_rows > 0): ?>

                <?php while($row = $produk->fetch_assoc()): ?>

                <tr class="border-b hover:bg-slate-50">

                    <td class="p-4">

                        <?php if(!empty($row['gambar'])): ?>

                            <img
                                src="<?= htmlspecialchars($row['gambar']) ?>"
                                class="w-20 h-20 rounded-lg object-cover border">

                        <?php else: ?>

                            <div
                                class="w-20 h-20 bg-slate-200 rounded-lg flex items-center justify-center">

                                -

                            </div>

                        <?php endif; ?>

                    </td>

                    <td class="p-4">

                        <div class="font-semibold">

                            <?= htmlspecialchars($row['nama_produk']) ?>

                        </div>

                    </td>

                    <td class="p-4">

                        <?= $row['stok'] ?>

                    </td>

                    <td class="p-4">

                        <?php if($row['aktif'] == 'Y'): ?>

                            <span
                                class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">

                                Aktif

                            </span>

                        <?php else: ?>

                            <span
                                class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm">

                                Nonaktif

                            </span>

                        <?php endif; ?>

                    </td>

                    <td class="p-4 text-center space-x-2">

                        <a
                            href="edit.php?id=<?= $row['id'] ?>"
                            class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">

                            Edit

                        </a>

                        <a
                            href="delete.php?id=<?= $row['id'] ?>"
                            onclick="return confirm('Yakin ingin menghapus produk ini?')"
                            class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded">

                            Hapus

                        </a>

                    </td>

                </tr>

                <?php endwhile; ?>

            <?php else: ?>

                <tr>

                    <td
                        colspan="6"
                        class="text-center p-8 text-slate-500">

                        Belum ada produk

                    </td>

                </tr>

            <?php endif; ?>

        </tbody>

    </table>

</div>

<?php

$content = ob_get_clean();

include __DIR__ . '/../layouts/master.php';