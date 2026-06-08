<!DOCTYPE html>
<html>

<head>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100">

    <div class="max-w-2xl mx-auto mt-10">

        <div class="bg-white p-8 rounded-xl shadow">

            <h1 class="text-2xl font-bold mb-6">
                Tambah Tingkat Kesulitan
            </h1>

            <form action="store.php" method="POST">

                <div class="mb-4">

                    <label>Nama Level</label>

                    <input
                        type="text"
                        name="nama_level"
                        class="w-full border rounded p-3">

                </div>

                <div class="mb-4">

                    <label>Gravity</label>

                    <input
                        type="number"
                        step="0.1"
                        name="gravity"
                        class="w-full border rounded p-3">

                </div>

                <div class="mb-4">

                    <label>Max Velocity</label>

                    <input
                        type="number"
                        step="0.1"
                        name="max_velocity"
                        class="w-full border rounded p-3">

                </div>

                <div class="mb-4">

                    <label>Perfect Hit</label>

                    <input
                        type="number"
                        name="perfect_hit"
                        class="w-full border rounded p-3">

                </div>

                <div class="mb-4">

                    <label>Good Hit</label>

                    <input
                        type="number"
                        name="good_hit"
                        class="w-full border rounded p-3">

                </div>

                <div class="mb-6">

                    <label>Warna</label>

                    <select
                        name="warna"
                        class="w-full border rounded p-3">

                        <option value="green">Hijau</option>
                        <option value="yellow">Kuning</option>
                        <option value="orange">Orange</option>
                        <option value="red">Merah</option>
                        <option value="blue">Biru</option>

                    </select>

                </div>

                <button
                    class="bg-pink-600 text-white px-6 py-3 rounded">

                    Simpan

                </button>

            </form>

        </div>

    </div>

</body>

</html>