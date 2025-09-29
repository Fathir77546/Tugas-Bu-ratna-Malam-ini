<?php

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $penghasilan = $_POST['penghasilan'];
    $listrik = $_POST['listrik'];
    $jumlahAnak = $_POST['anak']; 

    $subsidiPendidikan = 0;
    $bantuanSosial = 0;

    $subsidiPendidikan = 300000 * $jumlahAnak;

    if($penghasilan < 1000000 && $listrik < 100000){
        $subsidiPendidikan += (150000 * $jumlahAnak);

        $bantuanSosial = 250000;
    }

    $totalBantuan = $subsidiPendidikan + $bantuanSosial;

    echo "<h2 style='color:black;'>Penghasilan: Rp. $penghasilan</h2>";
    echo "<h2 style='color:black;'>Biaya Listrik: Rp. $listrik</h2>";
    echo "<h2 style='color:black;'>Jumlah Anak: $jumlahAnak</h2>";
    echo "<h2 style='color:black;'>Subsidi Pendidikan: Rp. $subsidiPendidikan</h2>";
    echo "<h2 style='color:black;'>Bantuan Sosial: Rp. $bantuanSosial</h2>";
    echo "<h2 style='color:black;'>Total Bantuan: Rp. $totalBantuan</h2>";
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hitung Subsidi Pendidikan</title>
</head>
<body>
    <h1>Form Hitung Subsidi Pendidikan</h1>
    <form method="POST">
        <label>Penghasilan per Bulan:</label><br>
        <input type="number" name="penghasilan" required><br><br>

        <label>Pengeluaran Listrik per Bulan:</label><br>
        <input type="number" name="listrik" required><br><br>

        <label>Jumlah Anak (usia 6–17 tahun):</label><br>
        <input type="number" name="anak" required><br><br>

        <button type="submit">Hitung</button>
    </form>
</body>
</html>