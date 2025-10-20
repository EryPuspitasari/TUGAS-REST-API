php
<?php
// Contoh API sederhana mengembalikan data JSON
$data = array(
    array("id"=>"1","nama"=>"Ani","alamat"=>"Jakarta","gender"=>"P","gaji"=>"5000000"),
    array("id"=>"2","nama"=>"Budi","alamat"=>"Bandung","gender"=>"L","gaji"=>"4500000"),
    array("id"=>"3","nama"=>"Citra","alamat"=>"Surabaya","gender"=>"P","gaji"=>"4800000")
);

header('Content-Type: application/json');
echo json_encode($data);
?>