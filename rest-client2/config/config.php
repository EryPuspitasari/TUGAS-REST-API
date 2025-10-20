<?php
function http_request_get($url) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)');
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    $output = curl_exec($ch);

    if($output === false) {
        $err = curl_error($ch);
        curl_close($ch);
        return json_encode(array("error" => "Curl error: ".$err));
    }
    curl_close($ch);
    return $output;
}
?>
