<?php
include "connection.php";

$sql = "SELECT * FROM uploads ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Uploaded Files</title>

    <style>
        body {
            margin: 0;
            padding: 30px;
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #c3b091, #bfa77a);
        }

        h1 {
            text-align: center;
            color: #5a4a2f;
            margin-bottom: 40px;
        }

        .gallery {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 25px;
        }

        .card {
            background: #f5f0e1;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
            transition: 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .filename {
            font-weight: bold;
            margin-bottom: 15px;
            color: #6b5b3e;
            word-break: break-all;
        }

        embed, img {
            width: 100%;
            border-radius: 10px;
        }

        hr {
            border: none;
        }
    </style>
</head>

<body>

<h1>Uploaded Files</h1>

<div class="gallery">

<?php
while($row = mysqli_fetch_assoc($result)) {
?>

    <div class="card">
        <div class="filename"><?php echo $row['filename']; ?></div>

        <?php if($row['filetype'] == "application/pdf") { ?>
            <embed src="data:application/pdf;base64,<?php echo base64_encode($row['filedata']); ?>" 
                   height="400" type="application/pdf">
        <?php } else { ?>
            <img src="data:<?php echo $row['filetype']; ?>;base64,<?php echo base64_encode($row['filedata']); ?>" 
                 alt="<?php echo $row['filename']; ?>">
        <?php } ?>

    </div>

<?php
}
?>

</div>

</body>
</html>