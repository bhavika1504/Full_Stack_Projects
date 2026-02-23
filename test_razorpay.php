<?php
$ch = curl_init();

curl_setopt_array($ch, [
    CURLOPT_URL => "https://api.razorpay.com/v1/orders",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_USERPWD => "rzp_test_kSXnk7oOmHTdwd:Wv8UDMYRNXdeMh6SXJ5gEA6s"
]);

$response = curl_exec($ch);
$error = curl_error($ch);
curl_close($ch);

if ($error) {
    echo "cURL Error: " . $error;
} else {
    echo "<pre>";
    print_r(json_decode($response, true));
    echo "</pre>";
}
?>
