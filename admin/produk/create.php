<!DOCTYPE html>
<html>

<head>
    <script src="https://cdn.tailwindcss.com"></script>

    <?php

    include '../config/database.php';

    $level = $conn->query("
    SELECT *
    FROM tingkat_kesulitan
    ORDER BY nama_level ASC
");

    if (!$level) {
        die("Query Error: " . $conn->error);
    }

    ?>
</head>

<body class="bg-slate-100">

    <div class="max-w-3xl mx-auto mt-10 bg-white p-8 rounded-2xl shadow">

        <h1 class="text-2xl font-bold mb-6">
            Tambah Produk
        </h1>

        <form
            action="store.php"
            method="POST"
            enctype="multipart/form-data">

            <div class="mb-4">

                <label>Nama Produk</label>

                <input
                    type="text"
                    name="nama_produk"
                    class="w-full border rounded-lg p-3">

            </div>

            <div class="mb-4">

                <label>Gambar</label>

                <input
                    type="file"
                    name="gambar"
                    class="w-full border rounded-lg p-3">

            </div>

            <div class="mb-4">

                <label>Stok</label>

                <input
                    type="number"
                    name="stok"
                    value="0"
                    class="w-full border rounded-lg p-3">

            </div>

            <div class="mb-6">

                <label>Status</label>

                <select
                    name="aktif"
                    class="w-full border rounded-lg p-3">

                    <option value="Y">
                        Aktif
                    </option>

                    <option value="N">
                        Nonaktif
                    </option>

                </select>

            </div>

            <div class="mb-6">
                <select
                    name="tingkat_kesulitan_id"
                    class="w-full border rounded-lg p-3"
                    required>

                    <option value="">
                        -- Pilih Tingkat Kesulitan --
                    </option>

                    <?php while ($item = $level->fetch_assoc()) : ?>

                        <option value="<?= $item['id']; ?>">

                            <?= htmlspecialchars($item['nama_level']); ?>

                        </option>

                    <?php endwhile; ?>

                </select>
            </div>

            <button
                class="bg-pink-600 text-white px-6 py-3 rounded-lg">

                Simpan Produk

            </button>

        </form>

    </div>

</body>

</html>