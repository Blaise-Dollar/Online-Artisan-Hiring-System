<?php
require 'db_connect.php'; // Include database connection
$message_sent = false;

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $message = trim($_POST["message"]);

    if (!empty($name) && !empty($email) && !empty($message)) {
        // Insert message into the contact_messages table
        $sql = "INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $name, $email, $message);

        if ($stmt->execute()) {
            $message_sent = true; // Flag for success
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - FurniStyle</title>
</head>
<body>
    <style>
        /* General Styles */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f8f8f8;
            color: #333;
        }

        /* Contact Section */
        .contact {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 90vh;
            background: #fff;
            padding: 50px 20px;
        }

        .contact-container {
            max-width: 600px;
            width: 100%;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .contact h1 {
            color: #D4AF37;
            margin-bottom: 10px;
        }

        .contact p {
            font-size: 16px;
            color: #666;
        }

        /* Contact Info */
        .contact-info {
            text-align: center;
            margin: 20px 0;
        }

        .contact-info p {
            margin: 5px 0;
        }

        /* Form Styling */
        .contact-form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .contact-form label {
            font-size: 14px;
            font-weight: bold;
            text-align: left;
        }

        .contact-form input, .contact-form textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
            transition: 0.3s ease;
        }

        .contact-form input:focus, .contact-form textarea:focus {
            border-color: #D4AF37;
            outline: none;
        }

        .contact-form textarea {
            resize: none;
            height: 120px;
        }

        /* Button */
        .btn {
            background-color: #D4AF37;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            text-transform: uppercase;
            transition: 0.3s ease;
        }

        .btn:hover {
            background-color: #b99730;
        }


        /* Success Message */
.success {
    color: #28a745; /* Green color */
    font-weight: bold;
    font-size: 18px;
    background: #d4edda; /* Light green background */
    padding: 10px;
    border-radius: 5px;
    border: 1px solid #155724;
    text-align: center;
    margin-top: 15px;
}


        /* Responsive */
        @media (max-width: 600px) {
            .contact-container {
                padding: 20px;
            }

            .contact-form input, .contact-form textarea {
                font-size: 14px;
            }
        }
        /* Footer */
footer {
    background: #333;
    color: white;
    text-align: center;
    padding: 15px;
    margin-top: 20px;
}
    </style>

    <!-- Navigation Bar -->
    <?php require 'header.php' ?>

    <!-- Contact Section -->
    <section class="contact">
        <div class="contact-container">
            <h1>Contact Us</h1>
            <p>Have questions or need assistance? Feel free to reach out to us.</p>

            <?php if ($message_sent): ?>
                <div class="success">Your message has been sent successfully!</div>
            <?php endif; ?>

            <div class="contact-info">
                <p><strong>Email:</strong> blaisedollar123@gmail.com</p>
                <p><strong>Phone:</strong> +237 681-980-872</p>
                <p><strong>Address:</strong> Yaounde, Cameroon</p>
            </div>

            <!-- Contact Form -->
            <form class="contact-form" method="POST" action="contact us.php">
                <label for="name">Your Name</label>
                <input type="text" id="name" name="name" placeholder="Enter your name" required>

                <label for="email">Your Email</label>
                <input type="email" id="email" name="email" placeholder="Enter your email" required>

                <label for="message">Your Message</label>
                <textarea id="message" name="message" placeholder="Write your message" required></textarea>

                <button type="submit" class="btn">Send Message</button>
            </form>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <?php require 'footer.php' ?>
    </footer>

</body>
</html>
<!DOCTYPE html>
<html>
<head>
    <title>Contact Us</title>
</head>
<body>

<?php include 'header.php'; ?>

<section class="contact">
    <h1>Contact Us</h1>

    <form>
        <input type="text" placeholder="Your Name" required><br><br>

        <input type="email" placeholder="Your Email" required><br><br>

        <textarea placeholder="Your Message" required></textarea><br><br>

        <button type="submit">Send Message</button>
    </form>
</section>

<?php include 'footer.php'; ?>

</body>
</html>

<style>
.contact{
    padding:40px;
    text-align:center;
}

input, textarea{
    width:300px;
    padding:10px;
}

button{
    background:#5D4037;
    color:white;
    padding:10px 20px;
    border:none;
}
</style>ffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffff