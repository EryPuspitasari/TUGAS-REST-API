<?php
function http_request_get($url) {
    $ch = curl_init(); // mulai koneksi
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1); // agar hasil dikembalikan, bukan langsung ditampilkan
    curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0'); // opsional
    $output = curl_exec($ch);

    // cek jika ada error
    if ($output === false) {
        $err = curl_error($ch);
        curl_close($ch);
        return json_encode(array("error" => "Curl error: ".$err));
    }

    curl_close($ch);
    return $output;
}
?>
