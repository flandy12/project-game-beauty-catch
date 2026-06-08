<?php


include __DIR__ . '/../config/database.php';

$pageTitle = 'Kesulitan';
$data = $conn->query("
    SELECT *
    FROM tingkat_kesulitan
    ORDER BY id ASC
");


ob_start();

?>
<div class="flex justify-between mb-6">

    <div>

        <h1 class="text-3xl font-bold">
            Tingkat Kesulitan
        </h1>

        <p class="text-slate-500">
            Pengaturan kecepatan game
        </p>

    </div>

    <a
        href="create.php"
        class="bg-pink-600 text-white px-5 py-3 rounded-lg">

        Tambah Level

    </a>

</div>

<div class="bg-white rounded-xl shadow">

    <table class="w-full">

        <thead>

            <tr class="bg-slate-50">

                <th class="p-4 text-left">
                    Level
                </th>

                <th class="p-4 text-left">
                    Gravity
                </th>

                <th class="p-4 text-left">
                    Max Speed
                </th>

                <th class="p-4 text-left">
                    Perfect Hit
                </th>

                <th class="p-4 text-left">
                    Good Hit
                </th>

                <th class="p-4 text-center">
                    Aksi
                </th>

            </tr>

        </thead>

        <tbody>

            <?php while ($row = $data->fetch_assoc()): ?>

                <tr class="border-b">

                    <td class="p-4">

                        <span class="px-3 py-1 rounded ">

                            <?= $row['nama_level'] ?>

                        </span>

                    </td>

                    <td class="p-4">
                        <?= $row['gravity'] ?>
                    </td>

                    <td class="p-4">
                        <?= $row['max_velocity'] ?>
                    </td>

                    <td class="p-4">
                        <?= $row['perfect_hit'] ?>
                    </td>

                    <td class="p-4">
                        <?= $row['good_hit'] ?>
                    </td>

                    <td class="p-4 text-center">

                        <a
                            href="edit.php?id=<?= $row['id'] ?>"
                            class="bg-blue-500 text-white px-4 py-2 rounded">

                            Edit

                        </a>

                    </td>

                </tr>

            <?php endwhile; ?>

        </tbody>

    </table>

</div>

<?php

$content = ob_get_clean();

include __DIR__ . '/../layouts/master.php';
