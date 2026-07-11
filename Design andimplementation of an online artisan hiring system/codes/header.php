<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ArtisanConnect</title>
    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            color: #5d4037;
        }
        header {
            background: linear-gradient(to right,rgb(226, 226, 221),rgb(27, 22, 6));
            color: white;
            padding: 15px 10%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        header h1 {
            margin: 0;
            font-size: 1.5rem;
            color:rgb(3, 1, 15);
        }
        nav ul {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            gap: 20px;
        }
        nav ul li {
            display: inline;
        }
        nav ul li a {
            text-decoration: none;
            color: white;
            font-weight: bold;
            transition: color 0.3s;
        }
        nav ul li a:hover {
            color:rgb(11, 12, 1);
        }
        .auth-buttons {
            display: flex;
            gap: 10px;
        }
        .auth-buttons a {
            text-decoration: none;
            color: white;
            background: black;
            padding: 8px 15px;
            border-radius: 5px;
            font-weight: bold;
            transition: background 0.3s;
        }
        .auth-buttons a:hover {
            background:rgb(23, 58, 10);
        }

        /* Responsive styles */
        @media (max-width: 768px) {
            header {
                flex-wrap: wrap;
                padding: 10px 5%;
            }
            nav ul {
                flex-direction: column;
                gap: 10px;
                align-items: flex-start;
            }
            nav ul li {
                margin: 5px 0;
            }
            .auth-buttons {
                flex-direction: column;
                gap: 5px;
                align-items: flex-start;
                margin-top: 10px;
            }
        }

        @media (max-width: 480px) {
            header h1 {
                font-size: 1.2rem;
            }
            nav ul {
                gap: 5px;
            }
            .auth-buttons a {
                padding: 5px 10px;
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>
    <header>
        <h1>ArtisanConnect</h1>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="services.php">Services</a></li>
                <li><a href="contact.php">Contact</a></li>
                <li><a href="about.php">About</a></li>
                </ul>
            </ul>
        </nav>
        <div class="auth-buttons">
            <a href="login.php">Login</a>
            <a href="signup.php">Sign Up</a>
        </div>


    </header>
</body>
</html>