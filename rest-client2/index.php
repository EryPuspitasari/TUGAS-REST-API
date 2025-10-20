<?php
include("config/config.php");

// Ganti dengan API key milikmu
$api_key = "b5b49e7b46524821856bd22c3cb161fe";

// URL API berita
$url = "https://newsapi.org/v2/top-headlines?country=id&apiKey=".$api_key;

// ambil data
$data = http_request_get($url);
$hasil = json_decode($data, true);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>News - REST Client</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>
<nav class="navbar navbar-dark bg-info">
  <span class="navbar-brand mb-0 h1">RestClient - News</span>
</nav>

<div class="container" style="margin-top: 80px;">
    <div class="row">
        <?php
        if(isset($hasil['status']) && $hasil['status']=='ok') {
            foreach($hasil['articles'] as $row) {
        ?>
            <div class="col-md-4" style="margin-bottom:15px;">
                <div class="card h-100">
                    <?php if(!empty($row['urlToImage'])): ?>
                        <img src="<?= htmlspecialchars($row['urlToImage']); ?>" class="card-img-top" style="height:180px; object-fit:cover;">
                    <?php endif; ?>
                    <div class="card-body">
                        <h5 class="card-title"><?= htmlspecialchars($row['title']); ?></h5>
                        <p class="card-text"><small class="text-muted">Oleh <?= htmlspecialchars($row['author'] ?: 'Unknown'); ?></small></p>
                        <a href="<?= htmlspecialchars($row['url']); ?>" target="_blank" class="btn btn-sm btn-primary">Selengkapnya</a>
                    </div>
                </div>
            </div>
        <?php
            }
        } else {
            echo '<div class="col-12"><div class="alert alert-warning">Gagal mengambil berita. Periksa API key atau koneksi. Response: <pre>'.htmlspecialchars($data).'</pre></div></div>';
        }
        ?>
    </div>
</div>

<script src="js/jquery-3.4.1.slim.min.js"></script>
<script src="js/popper.min.js"></script>
<script src="js/bootstrap.min.js"></script>
</body>
</html>
