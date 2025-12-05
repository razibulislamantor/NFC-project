<?php
$conn = new mysqli("localhost", "smartintro_db", "smartintro_db", "smartintro_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$imagePath = '';
if (isset($_FILES['profileImage']) && $_FILES['profileImage']['error'] === 0) {
    $imageName = time() . '_' . basename($_FILES['profileImage']['name']);
    $imagePath = 'uploads/' . $imageName;
    move_uploaded_file($_FILES['profileImage']['tmp_name'], $imagePath);
}

$stmt = $conn->prepare("INSERT INTO customers (full_name, email, company_name, company_designation, address, profile_image, mobile_number, website_link, facebook_link, tiktok_link, youtube_link, linkedin_link, company_description) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

$stmt->bind_param("sssssssssssss",
    $_POST['fullName'],
    $_POST['email'],
    $_POST['companyName'],
    $_POST['companyDesignation'],
    $_POST['address'],
    $imagePath,
    $_POST['mobileNumber'],
    $_POST['websiteName'],
    $_POST['facebookLink'],
    $_POST['tiktokLink'],
    $_POST['youtubeLink'],
    $_POST['linkedin'],
    $_POST['companyDescription']
);

if ($stmt->execute()) {
    echo "তথ্য সফলভাবে সংরক্ষণ করা হয়েছে!";
} else {
    echo "ভুল হয়েছে: " . $stmt->error;
}
?>

