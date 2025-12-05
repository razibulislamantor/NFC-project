<?php
// Receive data
$name = $_GET['name'];
$email = $_GET['email'];
$phone = $_GET['phone'];
$address = $_GET['address'];
$imagePath = 'uploads/default.jpg'; // Default fallback

// Get image from database if passed
if (isset($_GET['image'])) {
    $imagePath = $_GET['image'];
}

// Read and encode image if exists
$photoData = '';
if (file_exists($imagePath)) {
    $imageType = pathinfo($imagePath, PATHINFO_EXTENSION);
    $imageContent = file_get_contents($imagePath);
    $base64Image = base64_encode($imageContent);
    $photoData = "PHOTO;ENCODING=b;TYPE=" . strtoupper($imageType) . ":" . $base64Image . "\n";
}

// Generate vCard content
$vcf = "BEGIN:VCARD\n";
$vcf .= "VERSION:3.0\n";
$vcf .= "FN:$name\n";
$vcf .= "TEL:$phone\n";
$vcf .= "EMAIL:$email\n";
$vcf .= "ADR:$address\n";
$vcf .= $photoData;
$vcf .= "END:VCARD";

// Force download
header('Content-Type: text/vcard');
header('Content-Disposition: attachment; filename="contact.vcf"');
echo $vcf;
exit;
?>

