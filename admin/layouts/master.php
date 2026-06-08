<?php

$pageTitle = $pageTitle ?? 'Beauty Game Admin';
$content   = $content ?? '';

include __DIR__ . '/header.php';

?>

<div class="flex min-h-screen">

    <?php include __DIR__ . '/sidebar.php'; ?>

    <main class="flex-1 p-8">

        <?= $content ?>

    </main>

</div>

<?php include __DIR__ . '/footer.php'; ?>