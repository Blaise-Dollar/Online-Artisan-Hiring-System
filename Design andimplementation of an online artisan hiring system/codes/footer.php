<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FurniStyle</title>
</head>
<body>
    <style>
        * Footer Styles */
footer {
    background-color: #343a40;
    color: white;
    padding: 20px 30px;
}

footer .footer-container {
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
}

footer .footer-section {
    flex: 1;
    margin: 10px;
}

footer .footer-section h4 {
    font-size: 1.2em;
    margin-bottom: 10px;
}
footer .footer-section ul {
    list-style: none;
    padding: 0;
}

footer .footer-section ul li {
    margin: 5px 0;
}

footer .footer-section ul li a {
    color: white;
    text-decoration: none;
    font-size: 0.9em;
}

footer .footer-section ul li a:hover {
    text-decoration: underline;
}

footer .footer-bottom {
    text-align: center;
    margin-top: 20px;
    font-size: 0.9em;
}
.copy{
    text-align: center;
    justify-content: center;
    display: flex;
    flex-direction: column;
}
    </style>
    <!-- Footer -->
 <footer>
    <div class="footer-container">
        <div class="footer-section">
            <h4>About Us</h4>
            <p>FurniStyle provide a space for talented furniture  designers to reach a wider
                 audience and grow their businesses.
            </p>
        </div>
        <div class="footer-section">
            <h4>Quick Links</h4>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="services.php">Services</a></li>
                <li><a href="contact.php">contact</a></li>
                <li><a href="admin_login.php">admin</a></li>

            </ul>
        </div>
        <div class="footer-section">
            <h4>Contact Us</h4>
            <ul>
                <li>Email: blaisedollar123@gmail.com</li>
                <li>Phone: +237 681 980 872</li>
                <li>Address: Cameroon, Yaounde</li>
            </ul>
        </div>
    </div>
   

</body>
</html><footer>
    <p>© <?php echo date("Y"); ?> ArtisanConnect System. All Rights Reserved.</p>
</footer>

<style>
footer{
    background:#333;
    color:white;
    text-align:center;
    padding:15px;
    margin-top:40px;
}
</style>