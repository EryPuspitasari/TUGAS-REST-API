<?php
include("config.php");

// URL API lokal
$url = "http://localhost/rest-api/tampil_data.php";

// ambil data JSON dari API
$data = http_request_get($url);

// ubah JSON menjadi array
$hasil = json_decode($data, true);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tampil Data - REST Client</title>
</head>
<body>
    <h1>Data Pengurus (dari REST API lokal)</h1>
    <table border="1" cellpadding="6">
        <tr>
            <th>ID</th><th>Nama</th><th>Alamat</th><th>Gender</th><th>Gaji</th>
        </tr>
        <?php if(is_array($hasil)) : ?>
            <?php foreach($hasil as $row): ?>
            <tr>
                <td><?= htmlspecialchars($row['id']); ?></td>
                <td><?= htmlspecialchars($row['nama']); ?></td>
                <td><?= htmlspecialchars($row['alamat']); ?></td>
                <td><?= htmlspecialchars($row['gender']); ?></td>
                <td><?= htmlspecialchars($row['gaji']); ?></td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="5">Data tidak tersedia atau terjadi error</td></tr>
        <?php endif; ?>
    </table>
</body>
</html>
