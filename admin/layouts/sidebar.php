<?php

require_once __DIR__ . '/../config/app.php';

$current = trim($_SERVER['REQUEST_URI'], '/');

?>

<aside class="w-72 bg-[#94b7b2] text-white min-h-screen">

    <div class="p-6 border-b border-pink-600">

        <h1 class="text-2xl font-bold">
            Beauty Game
        </h1>

        <p class="text-pink-200 text-sm">
            Admin Panel
        </p>

    </div>

    <nav class="p-4">

        <a
            href="<?= BASE_URL ?>/dashboard"
            class="block p-3 rounded mb-2 <?= str_contains($current, 'dashboard') ? 'bg-[#cce4e1]' : 'hover:bg-[#cce4e1]' ?>">

            📊 Dashboard

        </a>

        <a
            href="<?= BASE_URL ?>/produk"
            class="block p-3 rounded mb-2 <?= str_contains($current, 'produk') ? 'bg-[#cce4e1]' : 'hover:bg-[#cce4e1]' ?>">

            🎁 Produk

        </a>

        <a
            href="<?= BASE_URL ?>/kesulitan"
            class="block p-3 rounded mb-2 <?= str_contains($current, 'kesulitan') ? 'bg-[#cce4e1]' : 'hover:bg-[#cce4e1]' ?>">

            ⚡ Tingkat Kesulitan

        </a>

        <a
            href="<?= BASE_URL ?>/antrian"
            class="block p-3 rounded mb-2 <?= str_contains($current, 'antrian') ? 'bg-[#cce4e1]' : 'hover:bg-[#cce4e1]' ?>">

            🔄 Urutan Produk

        </a>

        <a
            href="<?= BASE_URL ?>/laporan"
            class="block p-3 rounded mb-2 <?= str_contains($current, 'laporan') ? 'bg-[#cce4e1]' : 'hover:bg-[#cce4e1]' ?>">

            📈 Laporan

        </a>

    </nav>

</aside>