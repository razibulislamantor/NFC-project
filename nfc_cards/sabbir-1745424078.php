
        <!DOCTYPE html>
        <html lang='en'>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>Sabbir - NFC Card</title>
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
                <img src='../uploads/1745424056_mizan.JPG' alt='Profile'>
                <h2>Sabbir</h2>
                <p class='role'>Business Developer</p>
                <a href='#' class='btn'><i class='fas fa-wifi'></i> NFC</a>
                <a href='../generate_vcf.php?name=Sabbir&email=sabbir%40gmail.com&phone=01959297700&address=House+%2313%2CRoad+%2304%2CLane%2305+Block-K%2C+Halishahar+H%2FA%2C+Chattogram%2C+Bangladesh.'
                class='btn' style='background:red;color:white;border-radius:30px;padding:10px 20px;' download>
                <i class='fas fa-address-book'></i> Save Contact
                </a>
                <div class='info'><i class='fas fa-phone'></i>01959297700</div>
                <div class='info'><i class='fas fa-envelope'></i>sabbir@gmail.com</div>
                <div class='info'><i class='fas fa-map-marker-alt'></i>House #13,Road #04,Lane#05 Block-K, Halishahar H/A, Chattogram, Bangladesh.</div>
            </div>
        </body>
        </html>