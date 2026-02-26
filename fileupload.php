<?php
include "connection.php";

$message = "";

if(isset($_POST['upload'])){

    if(isset($_FILES['file']) && $_FILES['file']['error'] == 0){

        $filename = $_FILES['file']['name'];
        $filetype = $_FILES['file']['type'];
        $tempname = $_FILES['file']['tmp_name'];

        $allowed = "application/pdf";

        if($filetype == $allowed){

            // Check if there is already 1 file uploaded
            $check = $conn->query("SELECT id FROM uploads LIMIT 1");

            if($check->num_rows > 0){
                $message = "Only one upload is allowed!";
            } else {

                $filedata = file_get_contents($tempname);

                $stmt = $conn->prepare("INSERT INTO uploads (filename, filetype, filedata) VALUES (?, ?, ?)");
                $stmt->bind_param("sss", $filename, $filetype, $filedata);

                if($stmt->execute()){
                    $message = "File uploaded successfully!";
                } else {
                    $message = "Upload failed.";
                }
            }

        } else {
            $message = "Only PDF files are allowed!";
        }

    } else {
        $message = "Please select a file.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Upload PDF</title>

<style>
body{
    margin:0;
    font-family:Segoe UI, sans-serif;
    background: linear-gradient(135deg,#c3b091,#bfa77a);

    /* Center everything */
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.container{
    background:#f5f0e1;
    padding:40px;
    width:420px;
    border-radius:15px;
    box-shadow:0 8px 20px rgba(0,0,0,0.2);
    text-align:center;
}

h2{
    color:#5a4a2f;
}

input[type=file]{
    margin:20px 0;
    padding:10px;
    width:100%;
    border-radius:8px;
    border:1px solid #bfa77a;
    background:#fffaf0;
}

button{
    background:#a68a64;
    color:white;
    border:none;
    padding:12px 25px;
    border-radius:8px;
    font-size:16px;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    background:#8c734f;
    transform:scale(1.05);
}

.message{
    margin-top:15px;
    font-weight:bold;
    color:#6b5b3e;
}
</style>

</head>

<body>

<div class="container">
    <h2>Upload PDF File</h2>

    <form method="POST" enctype="multipart/form-data">
        <input type="file" name="file" accept="application/pdf" required>
        <br>
        <button type="submit" name="upload">Upload</button>
    </form>

    <?php if($message != ""): ?>
        <div class="message"><?php echo $message; ?></div>
    <?php endif; ?>
</div>

</body>
</html>