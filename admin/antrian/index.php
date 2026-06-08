<?php

include __DIR__ . '/../config/database.php';

$pageTitle = 'Antrian Produk';

/*
|--------------------------------------------------------------------------
| Ambil Data Antrian
|--------------------------------------------------------------------------
*/

$data = $conn->query("
    SELECT

        a.id,
        a.produk_id,
        a.urutan_tampil,
        a.sudah_tampil,

        p.nama_produk,
        p.gambar,
        p.stok

    FROM antrian_produk a

    INNER JOIN produk p
        ON p.id = a.produk_id

    ORDER BY a.urutan_tampil ASC
");

ob_start();

?>

<div class="flex justify-between items-center mb-6">

    <div>

        <h1 class="text-3xl font-bold text-slate-800">
            Antrian Produk
        </h1>

        <p class="text-slate-500">
            Atur urutan kemunculan produk pada game
        </p>

    </div>

    <a
        href="create.php"
        class="bg-pink-600 hover:bg-pink-700 text-white px-5 py-3 rounded-lg">

        + Tambah Antrian

    </a>

</div>

<div class="bg-white rounded-2xl shadow overflow-hidden">

    <?php if ($data && $data->num_rows > 0): ?>

        <ul id="sortable">

            <?php while ($row = $data->fetch_assoc()) : ?>

                <li
                    data-id="<?= $row['id'] ?>"
                    class="flex items-center justify-between p-5 border-b cursor-move hover:bg-slate-50 transition">

                    <div class="flex items-center gap-4">

                        <div
                            class="w-12 h-12 rounded-full bg-pink-100 text-pink-600 flex items-center justify-center font-bold">

                            <?= $row['urutan_tampil'] ?>

                        </div>

                        <?php if (!empty($row['gambar'])) : ?>

                            <img
                                src="<?= htmlspecialchars($row['gambar']) ?>"
                                class="w-16 h-16 object-cover rounded-lg border">

                        <?php else : ?>

                            <div
                                class="w-16 h-16 rounded-lg border bg-slate-100 flex items-center justify-center">

                                -
                            </div>

                        <?php endif; ?>

                        <div>

                            <div class="font-semibold text-lg">

                                <?= htmlspecialchars($row['nama_produk']) ?>

                            </div>

                            <div class="text-sm text-slate-500">

                                Stok:
                                <?= $row['stok'] ?>

                            </div>

                        </div>

                    </div>

                    <div>

                        <?php if ($row['sudah_tampil'] == 'Y'): ?>

                            <span
                                class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">

                                Sudah Tampil

                            </span>

                        <?php else: ?>

                            <span
                                class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm">

                                Belum Tampil

                            </span>

                        <?php endif; ?>

                    </div>

                </li>

            <?php endwhile; ?>

        </ul>

    <?php else: ?>

        <div class="p-10 text-center text-slate-500">

            Belum ada data antrian

        </div>

    <?php endif; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>

<script>
    const sortable = document.getElementById('sortable');

    if (sortable) {

        new Sortable(sortable, {

            animation: 150,

            onEnd: function() {

                let urutan = [];

                document
                    .querySelectorAll('#sortable li')
                    .forEach((item, index) => {

                        urutan.push({

                            id: item.dataset.id,
                            urutan_tampil: index + 1

                        });

                    });

                fetch(
                        'update-urutan.php', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify(urutan)
                        }
                    )
                    .then(response => response.json())
                    .then(data => {

                        if (data.success) {

                            location.reload();

                        } else {

                            alert('Gagal memperbarui urutan');

                        }

                    })
                    .catch(error => {

                        console.error(error);

                        alert('Terjadi kesalahan');

                    });

            }

        });

    }
</script>

<?php

$content = ob_get_clean();

include __DIR__ . '/../layouts/master.php';
