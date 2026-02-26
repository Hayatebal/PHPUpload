<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "journal_system";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Upload PDF</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #c3b091, #bfa77a);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            background: #f5f0e1;
            padding: 40px;
            width: 400px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
            text-align: center;
        }

        h2 {
            margin-bottom: 25px;
            color: #5a4a2f;
        }

        input[type="file"] {
            margin: 20px 0;
            padding: 10px;
            width: 100%;
            border-radius: 8px;
            border: 1px solid #bfa77a;
            background-color: #fffaf0;
        }

        button {
            background-color: #a68a64;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s ease;
        }

        button:hover {
            background-color: #8c734f;
            transform: scale(1.05);
        }

        .footer {
            margin-top: 20px;
            font-size: 13px;
            color: #6b5b3e;
        }
    </style>

</head>
<body>

    <div class="container">
        <h2>Upload PDF of Picture</h2>
        
        <form method="POST" enctype="multipart/form-data">
            <input type="file" name="file" accept="application/pdf" required>
            <br>
            <button type="submit" name="upload">Upload</button>
        </form>

        <div class="footer">
            Journal System © <?php echo date("Y"); ?>
        </div>
    </div>

</body>
</html>