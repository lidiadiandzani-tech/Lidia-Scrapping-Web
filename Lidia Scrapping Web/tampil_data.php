<?php
// 1. Ambil data dari file JSON
$json_data = file_get_contents('data_negara.json');

// 2. Ubah JSON menjadi Array PHP
$countries = json_decode($json_data, true);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Negara Hasil Scraping</title>
    <style>
        table { border-collapse: collapse; width: 80%; margin: 20px auto; font-family: sans-serif; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #4CAF50; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
    </style>
</head>
<body>

<h2 style="text-align:center">Daftar Negara - Hasil Scraping</h2>

<table>
    <tr>
        <th>Negara</th>
        <th>Ibu Kota</th>
        <th>Populasi</th>
        <th>Luas (km²)</th>
    </tr>
    <?php foreach ($countries as $c): ?>
    <tr>
        <td><?php echo $c['negara']; ?></td>
        <td><?php echo $c['ibu_kota']; ?></td>
        <td><?php echo number_format((float)$c['populasi']); ?></td>
        <td><?php echo $c['luas_wilayah']; ?></td>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>