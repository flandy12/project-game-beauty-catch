<?php

require_once __DIR__ . '/admin/config/database.php';

$durasiGame = 30;

$sql = "
    SELECT nilai
    FROM pengaturan_game
    WHERE nama_pengaturan = 'durasi_game'
    LIMIT 1
";

$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {

    $row = $result->fetch_assoc();

    $durasiGame = (int) $row['nilai'];
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Stop Produk Beauty Game</title>

    <link rel="stylesheet" href="/game/master.css">
    <link rel="stylesheet" href="/game/main.css">
    <script src="/game/script.js"></script>
</head>

<body>

    <div class="w-[950px] relative bg-master px-[100px] py-[100px]">

        <!-- HEADER -->
        <div class="flex justify-between mb-4">

            <div class="relative">
                <img src="/game/asset/WAKTU.png" class="h-20 inline-block">

                <span id="time" class="text-[#f7357d] font-bold text-2xl ml-2 absolute top-[30px] left-[65px]">
                    00:<?= str_pad($durasiGame, 2, '0', STR_PAD_LEFT); ?>
                </span>
            </div>

        </div>

        <!-- GAME AREA -->
        <div class="relative rounded-3xl overflow-hidden bg-side-glow">

            <!-- FALLING PRODUCT -->
            <div id="product" class="absolute left-1/2 -translate-x-1/2 flex items-center justify-center">
            </div>

            <!-- ZONE -->
            <div id="zone">

                <div class="zone-glow"></div>

                <div class="zone-ring"></div>

            </div>

        </div>

        <!-- BUTTON -->
        <div class="flex justify-center mt-6">
            <img src="/game/asset/start-btn-master.png" id="btn">
        </div>

        <!-- RESULT MODAL -->
        <div id="result" class="hidden">

            <!-- SUCCESS -->
            <div id="berhasil" class="relative hidden">

                <img src='/game/asset/success-wrapping-master.png' class='mx-auto mb-4 w-[438px]' />

                <img src='/game/asset/lanjutkan.png' class='mx-auto w-[230px] absolute bottom-12 left-20 cursor-pointer'
                    id="lanjutkan" />

            </div>

            <!-- FAIL -->
            <div id="gagal" class="relative hidden">

                <img id="gagal-image" src='/game/asset/try-again-wrapping-master.png' class='mx-auto mb-4 w-[438px]' />

                <img src='/game/asset/try-again-master.png'
                    class='mx-auto w-[282px] absolute bottom-12 left-20 cursor-pointer z-100' id="try-again" />

            </div>

        </div>

    </div>

    <script>
        let isRunning = false;

        let positionY = -220;
        let velocity = 0;
        let animationId = null;

        var currentProduct = null;

        /* =========================
           GAME SETTINGS
        ========================= */

        var gravity = 0;
        var maxVelocity = 0;

        var perfectHit = 0;
        var goodHit = 0;

        var gameDuration = <?= (int)$durasiGame ?>;

        /* =========================
           ELEMENTS
        ========================= */

        const product = document.getElementById('product');
        const btn = document.getElementById('btn');
        const result = document.getElementById('result');

        const gameArea = document.querySelector('.bg-side-glow');
        const target = document.getElementById('zone');

        const tryAgainBtn = document.getElementById('try-again');
        const continueBtn = document.getElementById('lanjutkan');

        const timeElement = document.getElementById('time');

        /* =========================
           TIMER
        ========================= */

        let timeLeft = gameDuration;
        let timerInterval = null;

        function updateTimerDisplay() {

            const seconds =
                String(timeLeft).padStart(2, '0');

            timeElement.innerText =
                `00:${seconds}`;
        }

        function startTimer() {

            clearInterval(timerInterval);

            timeLeft = gameDuration;

            updateTimerDisplay();

            timerInterval = setInterval(() => {

                timeLeft--;

                updateTimerDisplay();

                if (timeLeft <= 0) {

                    clearInterval(timerInterval);

                    isRunning = false;

                    cancelAnimationFrame(animationId);

                    product.classList.add('hidden');

                    showResult('timeout');
                }

            }, 1000);
        }

        function stopTimer() {

            clearInterval(timerInterval);
        }

        /* =========================
           PRODUCT
        ========================= */

        function loadProduct(callback = null) {

            var xhr = new XMLHttpRequest();

            xhr.open(
                "GET",
                "api/get-product.php",
                true
            );

            xhr.onreadystatechange = function() {

                if (
                    xhr.readyState === 4 &&
                    xhr.status === 200
                ) {

                    var response =
                        JSON.parse(
                            xhr.responseText
                        );

                    if (!response.success) {

                        alert(response.message);

                        return;
                    }

                    currentProduct =
                        response.data;

                    product.innerHTML = `
                <img
                    src="${currentProduct.gambar}"
                    class="product-image"
                    alt="${currentProduct.nama_produk}">
            `;

                    gravity =
                        parseFloat(
                            currentProduct.gravity
                        );

                    maxVelocity =
                        parseFloat(
                            currentProduct.max_velocity
                        );

                    perfectHit =
                        parseInt(
                            currentProduct.perfect_hit
                        );

                    goodHit =
                        parseInt(
                            currentProduct.good_hit
                        );

                    if (callback) {

                        callback();
                    }
                }
            };

            xhr.send();
        }

        /* =========================
           RESET
        ========================= */

        function resetProduct() {

            positionY = -220;
            velocity = 0;

            updatePosition();

            result.classList.remove('show');

            document
                .getElementById('berhasil')
                .classList.add('hidden');

            document
                .getElementById('gagal')
                .classList.add('hidden');

            product.classList.remove('hidden');
        }

        /* =========================
           POSITION
        ========================= */

        function updatePosition() {

            product.style.transform =
                `translateX(-50%) translateY(${positionY}px)`;
        }

        /* =========================
           ANIMATION
        ========================= */

        function animate() {

            if (!isRunning) return;

            const areaHeight =
                gameArea.clientHeight;

            velocity += gravity * 0.20;

            if (velocity > maxVelocity) {

                velocity = maxVelocity;
            }

            positionY += velocity * 0.60;

            if (positionY > areaHeight + 100) {

                positionY = -250;
                velocity = 0;
            }

            updatePosition();

            animationId =
                requestAnimationFrame(
                    animate
                );
        }

        /* =========================
           HIT CHECK
        ========================= */

        function checkHit() {

            const p =
                product.getBoundingClientRect();

            const z =
                target.getBoundingClientRect();

            const pCenter =
                p.top + p.height / 2;

            const zCenter =
                z.top + z.height / 2;

            const diff =
                Math.abs(
                    pCenter - zCenter
                );

            if (diff < perfectHit) {

                return 'PERFECT';
            }

            if (diff < goodHit) {

                return 'GOOD';
            }

            return 'MISS';
        }

        /* =========================
           RESULT
        ========================= */

        function showResult(type) {

            result.classList.add('show');

            product.classList.add('hidden');

            if (type === 'success') {

                document
                    .getElementById('berhasil')
                    .classList.remove('hidden');

                saveResult('PERFECT', 100);
            } else if (type === 'fail') {

                document
                    .getElementById('gagal')
                    .classList.remove('hidden');

                document
                    .getElementById('gagal-image')
                    .src =
                    '/game/asset/try-again-wrapping-master.png';

                saveResult('MISS', 0);
            } else if (type === 'timeout') {

                document
                    .getElementById('gagal')
                    .classList.remove('hidden');

                document
                    .getElementById('gagal-image')
                    .src =
                    '/game/asset/failed-wrapping.png';

                saveResult('MISS', 0);
            }
        }

        /* =========================
           START / STOP
        ========================= */

        btn.onclick = function() {

            if (!currentProduct) {

                alert(
                    'Produk belum dimuat'
                );

                return;
            }

            if (!isRunning) {

                btn.src =
                    '/game/asset/stop-btn-master.png';

                resetProduct();

                isRunning = true;

                startTimer();

                animate();
            } else {

                isRunning = false;

                btn.src =
                    '/game/asset/start-btn-master.png';

                cancelAnimationFrame(
                    animationId
                );

                stopTimer();

                const res = checkHit();

                if (res === 'PERFECT' || res === 'GOOD') {

                    saveResult(
                        res,
                        res === 'PERFECT' ? 100 : 80
                    );

                    showResult('success');

                } else {

                    saveResult(
                        'MISS',
                        0
                    );

                    showResult('fail');
                }
            }
        };

        /* =========================
           TRY AGAIN
        ========================= */

        tryAgainBtn.addEventListener(
            'click',
            function() {

                stopTimer();

                btn.src =
                    '/game/asset/start-btn-master.png';

                btn.classList.remove(
                    'hidden'
                );

                loadProduct(
                    resetProduct
                );
            }
        );

        /* =========================
           CONTINUE
        ========================= */

        continueBtn.addEventListener(
            'click',
            function() {

                stopTimer();

                btn.src =
                    '/game/asset/start-btn-master.png';

                btn.classList.remove(
                    'hidden'
                );

                loadProduct(
                    resetProduct
                );
            }
        );

        /* =========================
           SAVE RESULT
        ========================= */
        function saveResult(
            hasil,
            skor
        ) {

            if (!currentProduct) {
                return;
            }

            var xhr = new XMLHttpRequest();

            xhr.open(
                "POST",
                "api/save-result.php",
                true
            );

            xhr.setRequestHeader(
                "Content-Type",
                "application/x-www-form-urlencoded"
            );

            xhr.onreadystatechange = function() {

                if (xhr.readyState === 4) {


                    if (xhr.status === 200) {

                        try {

                            let response =
                                JSON.parse(
                                    xhr.responseText
                                );

                            if (response.success) {

                                console.log(
                                    "Data berhasil disimpan"
                                );

                            }

                        } catch (e) {

                            console.error(
                                "Response bukan JSON"
                            );
                        }

                    } else {

                        console.error(
                            "HTTP Error:",
                            xhr.status
                        );
                    }
                }
            };

            xhr.send(
                "produk_id=" +
                encodeURIComponent(
                    currentProduct.id
                ) +
                "&hasil=" +
                encodeURIComponent(
                    hasil
                ) +
                "&skor=" +
                encodeURIComponent(
                    skor
                )
            );
        }

        /* =========================
           FIRST LOAD
        ========================= */

        window.onload = function() {

            loadProduct(function() {

                resetProduct();

                updateTimerDisplay();

            });
        };
    </script>

</body>

</html>