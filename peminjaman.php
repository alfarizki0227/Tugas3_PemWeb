<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Status Peminjaman</title>
    <style>
        body {
            font-family: Arial;
            background-color: #f2f2f2;
            padding: 20px;
        }
        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            width: 400px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2 {
            color: #333;
        }
        .warning {
            color: red;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="card">
    <h2>Status Peminjaman</h2>

    <?php
    // 1. Data anggota
    $nama_anggota = "Budi Santoso";
    $total_pinjaman = 2;
    $buku_terlambat = 1;
    $hari_keterlambatan = 5;

    // 2. Hitung denda
    $denda_per_hari = 1000;
    $maks_denda = 50000;

    $total_denda = $buku_terlambat * $hari_keterlambatan * $denda_per_hari;

    if ($total_denda > $maks_denda) {
        $total_denda = $maks_denda;
    }

    // 3. Tentukan status peminjaman (IF-ELSEIF-ELSE)
    if ($buku_terlambat > 0) {
        $status = "Tidak bisa meminjam (ada keterlambatan)";
    } elseif ($total_pinjaman >= 3) {
        $status = "Tidak bisa meminjam (batas maksimal tercapai)";
    } else {
        $status = "Boleh meminjam buku";
    }

    // 4. Tentukan level member (SWITCH)
    switch (true) {
        case ($total_pinjaman <= 5):
            $level = "Bronze";
            break;
        case ($total_pinjaman <= 15):
            $level = "Silver";
            break;
        default:
            $level = "Gold";
    }

    // OUTPUT
    echo "<p><b>Nama Anggota:</b> $nama_anggota</p>";
    echo "<p><b>Total Pinjaman:</b> $total_pinjaman buku</p>";
    echo "<p><b>Level Member:</b> $level</p>";

    echo "<p><b>Status:</b> $status</p>";

    // Peringatan keterlambatan
    if ($buku_terlambat > 0) {
        echo "<p class='warning'>Ada $buku_terlambat buku terlambat selama $hari_keterlambatan hari!</p>";
        echo "<p><b>Total Denda:</b> Rp " . number_format($total_denda, 0, ',', '.') . "</p>";
    } else {
        echo "<p>Tidak ada keterlambatan.</p>";
    }
    ?>
</div>

</body>
</html>