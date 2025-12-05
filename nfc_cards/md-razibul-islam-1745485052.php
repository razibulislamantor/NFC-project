
        <!DOCTYPE html>
        <html lang='en'>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>Md Razibul Islam - NFC Card</title>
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
                <img src='../uploads/1745485045_mizan.JPG' alt='Profile'>
                <h2>Md Razibul Islam</h2>
                <p class='role'>East delta university</p>
                <a href='#' class='btn'><i class='fas fa-wifi'></i> NFC</a>
                <a href='../generate_vcf.php?name=Md+Razibul+Islam&email=razibulislamantor%40gmail.com&phone=01959297700&address=Abdullah+Al+Noman+Road%2C+Noman+Society%2C+East+Nasirabad%2C+Khulshi%2C+Chattogram%3A+4209%28East+delta+university%29'
                class='btn' style='background:red;color:white;border-radius:30px;padding:10px 20px;' download>
                <i class='fas fa-address-book'></i> Save Contact
                </a>
                <div class='info'><i class='fas fa-phone'></i>01959297700</div>
                <div class='info'><i class='fas fa-envelope'></i>razibulislamantor@gmail.com</div>
                <div class='info'><i class='fas fa-map-marker-alt'></i>Abdullah Al Noman Road, Noman Society, East Nasirabad, Khulshi, Chattogram: 4209(East delta university)</div>
            </div>
        </body>
        </html>