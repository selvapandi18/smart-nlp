<?php
session_start();
include 'db.php';

/* 1️⃣ Get logged-in user email */
$email = $_SESSION['email'] ?? '';
$product_id = $_POST['product_id'] ?? '';

/* 2️⃣ Get form data */
$complaint = $_POST['complaint'] ?? '';
$product_rating = (int)($_POST['product_rating'] ?? 0);
$service_rating = (int)($_POST['service_rating'] ?? 0);
$phone = $_POST['phone'] ?? '';

/* 3️⃣ ML-Based NLP Sentiment Function */
function getSentimentML($text) {
    $url = "http://127.0.0.1:5000/predict"; // Flask ML API

    $data = json_encode(["text" => $text]);

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Content-Type: application/json"
    ]);

    $response = curl_exec($ch);

    if ($response === false) {
        curl_close($ch);
        return "Neutral"; // fallback
    }

    curl_close($ch);
    $result = json_decode($response, true);

    return $result['sentiment'] ?? 'Neutral';
}

/* 🔥 Call ML Model */
$sentiment = getSentimentML($complaint);

/* 4️⃣ Validate ratings */
if ($product_rating < 1 || $product_rating > 5) {
    die("Invalid product rating");
}
if ($service_rating < 1 || $service_rating > 5) {
    die("Invalid service rating");
}

/* 5️⃣ File upload */
$filePath = "";
if (isset($_FILES['file']) && $_FILES['file']['error'] === 0) {
    if (!is_dir("uploads")) {
        mkdir("uploads", 0777, true);
    }
    $filePath = "uploads/" . time() . "_" . basename($_FILES['file']['name']);
    move_uploaded_file($_FILES['file']['tmp_name'], $filePath);
}

/* 6️⃣ Insert into database */
$sql = "INSERT INTO complaints 
(email, product_id, complaint, product_rating, service_rating, phone, file, sentiment)
VALUES 
('$email', '$product_id', '$complaint', $product_rating, $service_rating, '$phone', '$filePath', '$sentiment')";

if ($conn->query($sql)) {
    header("Location: success.html");
    exit();
} else {
    echo "Database Error: " . $conn->error;
}
?>
