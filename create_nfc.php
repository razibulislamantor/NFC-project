<?php
$conn = new mysqli("localhost", "smartintro_db", "smartintro_db", "smartintro_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $result = $conn->query("SELECT * FROM customers WHERE id = $id");

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        $slug = strtolower(str_replace(' ', '-', $row['full_name'])) . '-' . time();
        $filename = "nfc_cards/" . $slug . ".php";

        $nfc_html = "
        <!DOCTYPE html>
        <html lang='en'>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>{$row['full_name']} - NFC Card</title>
            <link href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css' rel='stylesheet'>
            <style>
                body {
                    font-family: 'Segoe UI', sans-serif;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    min-height: 100vh;
                    background: #f4f4f4;
                }
                .card {
                    background: white;
                    padding: 30px;
                    border-radius: 20px;
                    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
                    max-width: 400px;
                    width: 90%;
                    text-align: center;
                }
                .card img {
                    width: 120px;
                    height: 120px;
                    border-radius: 50%;
                    border: 4px solid green;
                    object-fit: cover;
                }
                .card h2 {
                    margin: 10px 0 5px;
                    color: #333;
                }
                .card p.role {
                    color: gray;
                    margin: 0 0 15px;
                }
                .card .btn {
                    padding: 10px 20px;
                    border-radius: 30px;
                    margin: 5px;
                    background: red;
                    color: white;
                    text-decoration: none;
                    display: inline-block;
                }
                .card .info {
                    margin-top: 15px;
                    color: #555;
                    font-size: 16px;
                }
                .card .info i {
                    margin-right: 10px;
                    color: red;
                }
            </style>
        </head>
        
        <body>
        
            <div class='card'>
                <img src='../{$row['profile_image']}' alt='Profile'>
                <h2>{$row['full_name']}</h2>
                <p class='role'>{$row['company_designation']}</p>
                <a href='#' class='btn'><i class='fas fa-wifi'></i> NFC</a>
                <a href='../generate_vcf.php?name=" . urlencode($row["full_name"]) . "&email=" . urlencode($row["email"]) . "&phone=" . urlencode($row["mobile_number"]) . "&address=" . urlencode($row["address"]) . "'
                class='btn' style='background:red;color:white;border-radius:30px;padding:10px 20px;' download>
                <i class='fas fa-address-book'></i> Save Contact
                </a>
                <div class='info'><i class='fas fa-phone'></i>{$row['mobile_number']}</div>
                <div class='info'><i class='fas fa-envelope'></i>{$row['email']}</div>
                <div class='info'><i class='fas fa-map-marker-alt'></i>{$row['address']}</div>
            </div>
        </body>
        </html>";

        file_put_contents($filename, $nfc_html);

        echo "<script>alert('✅ Successfully created NFC Card'); window.location.href='$filename';</script>";
        exit();
    } else {
        echo "<script>alert('❌ Customer not found'); window.history.back();</script>";
    }
} else {
    echo "<script>alert('❌ Invalid Request'); window.history.back();</script>";
}
?>
