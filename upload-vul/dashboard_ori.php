<?php
// Misalnya data statis untuk demo
$packageName = "ChatGPT Team";
$features = [
    "Akses ke GPT-4 dengan jendela konteks 32K",
    "Alat seperti DALL·E 3, Vision, Penjelajahan, Analisis Data Tingkat Lanjut",
    "Workspace aman untuk tim Anda",
    "Konsol admin untuk manajemen workspace dan tim",
    "Tidak ada pelatihan yang menggunakan data bisnis Anda"
];
$priceMonthly = "$30/bulan per pengguna (ditagih bulanan)";
$priceAnnual = "$25/bulan per pengguna (ditagih tahunan)";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - <?= htmlspecialchars($packageName) ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f6f8;
            margin: 0;
            padding: 0;
        }
        header {
            background-color: #002d72;
            color: white;
            padding: 20px;
            text-align: center;
        }
        .container {
            max-width: 900px;
            margin: 30px auto;
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        h1 {
            margin-bottom: 10px;
        }
        .features ul {
            list-style-type: disc;
            padding-left: 20px;
        }
        .pricing {
            margin-top: 20px;
            padding: 15px;
            background-color: #e8f0fe;
            border-left: 4px solid #1a73e8;
        }
        .button {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #1a73e8;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }
        .button:hover {
            background-color: #1558b0;
        }
    </style>
</head>
<body>
    <header>
        <h1>Dashboard Paket <?= htmlspecialchars($packageName) ?></h1>
    </header>

    <div class="container">
        <section class="overview">
            <h2>Ikhtisar</h2>
            <p>Paket <strong><?= htmlspecialchars($packageName) ?></strong> memberikan akses ke model-terdepan, workspace kolaboratif, dan alat admin untuk tim Anda. :contentReference[oaicite:2]{index=2}</p>
        </section>

        <section class="features">
            <h2>Fitur Utama</h2>
            <ul>
                <?php foreach($features as $f): ?>
                    <li><?= htmlspecialchars($f) ?></li>
                <?php endforeach; ?>
            </ul>
        </section>

        <section class="pricing">
            <h2>Harga</h2>
            <p>Penagihan bulanan: <strong><?= htmlspecialchars($priceMonthly) ?></strong></p>
            <p>Penagihan tahunan: <strong><?= htmlspecialchars($priceAnnual) ?></strong></p>
            <a class="button" href="https://chatgpt.com" target="_blank">Mulai Sekarang</a>
        </section>
    </div>
</body>
</html>
