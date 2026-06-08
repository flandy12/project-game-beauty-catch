<?php

include '../config/database.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = $conn->prepare("
    SELECT *
    FROM tingkat_kesulitan
    WHERE id = ?
");

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Level tidak ditemukan");
}

$data = $result->fetch_assoc();

?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Edit Tingkat Kesulitan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100">

    <div class="max-w-3xl mx-auto mt-10">

        <div class="bg-white rounded-xl shadow p-8">

            <h1 class="text-3xl font-bold mb-6">
                Edit Tingkat Kesulitan
            </h1>

            <form action="update.php" method="POST">

                <input
                    type="hidden"
                    name="id"
                    value="<?= $data['id'] ?>">

                <div class="mb-4">

                    <label class="block mb-2">
                        Nama Level
                    </label>

                    <input
                        type="text"
                        name="nama_level"
                        value="<?= htmlspecialchars($data['nama_level']) ?>"
                        class="w-full border rounded-lg p-3">

                </div>

                <div class="mb-4">

                    <label class="block mb-2">
                        Gravity
                    </label>

                    <input
                        type="number"
                        step="0.1"
                        name="gravity"
                        value="<?= $data['gravity'] ?>"
                        class="w-full border rounded-lg p-3">

                </div>

                <div class="mb-4">

                    <label class="block mb-2">
                        Max Velocity
                    </label>

                    <input
                        type="number"
                        step="0.1"
                        name="max_velocity"
                        value="<?= $data['max_velocity'] ?>"
                        class="w-full border rounded-lg p-3">

                </div>

                <div class="mb-4">

                    <label class="block mb-2">
                        Perfect Hit
                    </label>

                    <input
                        type="number"
                        name="perfect_hit"
                        value="<?= $data['perfect_hit'] ?>"
                        class="w-full border rounded-lg p-3">

                </div>

                <div class="mb-4">

                    <label class="block mb-2">
                        Good Hit
                    </label>

                    <input
                        type="number"
                        name="good_hit"
                        value="<?= $data['good_hit'] ?>"
                        class="w-full border rounded-lg p-3">

                </div>


                <button
                    class="bg-pink-600 hover:bg-pink-700 text-white px-6 py-3 rounded-lg">

                    Simpan Perubahan

                </button>

            </form>

        </div>

    </div>

</body>

</html>