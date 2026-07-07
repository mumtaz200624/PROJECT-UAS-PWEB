<?php
$gender = isset($_POST['gender']) ? $_POST['gender'] : 'M';
$height = isset($_POST['height']) ? floatval($_POST['height']) : 0;
$weight = isset($_POST['weight']) ? floatval($_POST['weight']) : 0;

if ($height <= 0 || $weight <= 0 || $height < 50 || $height > 250 || $weight < 10 || $weight > 300) {
    header("Location: index.html?error=invalid");
    exit;
}

$heightM = $height / 100;
$bmi = $weight / ($heightM * $heightM);

if ($bmi < 18.5) {
    $category = "Berat Badan Kurus";
    $categoryColor = "#3498db";
    $advice = "Anda perlu menambah asupan nutrisi dan kalori. Konsumsi makanan bergizi seimbang dan lakukan olahraga teratur.";
    
} elseif ($bmi < 25.0) {
    $category = "Normal (Ideal)";
    $categoryColor = "#2ecc71";
    $advice = "Selamat! Berat badan Anda ideal. Pertahankan pola makan sehat dan rutin berolahraga.";
   
} elseif ($bmi < 30.0) {
    $category = "Kelebihan Berat Badan";
    $categoryColor = "#f39c12";
    $advice = "Anda perlu menurunkan berat badan. Kurangi makanan tinggi lemak dan gula, serta tingkatkan aktivitas fisik.";
    
} else {
    $category = "Obesitas";
    $categoryColor = "#e74c3c";
    $advice = "Segera konsultasikan dengan dokter. Obesitas dapat meningkatkan risiko penyakit jantung dan diabetes.";
    ;
}

$baseWeight = $height - 100;
$idealWeight = ($gender == 'M') ? $baseWeight - (0.10 * $baseWeight) : $baseWeight - (0.15 * $baseWeight);
$idealWeightMin = round($idealWeight - 2, 1);
$idealWeightMax = round($idealWeight + 2, 1);

$params = http_build_query([
    'gender' => $gender,
    'height' => $height,
    'weight' => $weight,
    'bmi' => round($bmi, 1),
    'category' => $category,
    'categoryColor' => urlencode($categoryColor),
    'advice' => urlencode($advice),
    'idealMin' => $idealWeightMin,
    'idealMax' => $idealWeightMax,
    'emoji' => urlencode($emoji)
]);

header("Location: result.php?" . $params);
exit;
?>