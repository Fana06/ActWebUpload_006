<?php

$target_dir = "uploads/";

if (!file_exists($target_dir)) {
    mkdir($target_dir, 0777, true);
}

$uploadOk = 1;

$message = "";

$file_name = basename($_FILES["fileToUpload"]["name"]);

$new_file_name = time() . "_" . $file_name;

$target_file = $target_dir . $new_file_name;

$fileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

// Validasi gambar
$check = getimagesize($_FILES["fileToUpload"]["tmp_name"]);

if($check === false){

    $message = "File bukan gambar!";
    $uploadOk = 0;
}

// Validasi ukuran
if ($_FILES["fileToUpload"]["size"] > 500000) {

    $message = "Ukuran file terlalu besar!";
    $uploadOk = 0;
}

// Validasi ekstensi
$allowed_types = ["jpg", "jpeg", "png", "gif"];

if (!in_array($fileType, $allowed_types)) {

    $message = "Format file tidak didukung!";
    $uploadOk = 0;
}

// Upload file
if ($uploadOk == 1) {

    if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {

        $message = "File berhasil diupload!";

    } else {

        $message = "Terjadi kesalahan saat upload.";
        $uploadOk = 0;
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Upload</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial;
        }

        body{
            background:#f4f6f9;
            padding:40px;
        }

        .container{
            max-width:1000px;
            margin:auto;
        }

        .card{
            background:white;
            padding:30px;
            border-radius:15px;
            box-shadow:0 5px 20px rgba(0,0,0,0.1);
        }

        h2{
            margin-bottom:20px;
            color:#333;
        }

        .success{
            color:green;
            margin-bottom:20px;
        }

        .error{
            color:red;
            margin-bottom:20px;
        }

        img.preview{
            width:300px;
            border-radius:10px;
            margin-bottom:20px;
        }

        .btn{
            display:inline-block;
            padding:10px 18px;
            margin:5px;
            border-radius:8px;
            text-decoration:none;
            color:white;
        }

        .download{
            background:#28a745;
        }

        .delete{
            background:#dc3545;
        }

        .back{
            background:#007bff;
        }

    </style>

</head>
<body>

<div class="container">

    <div class="card">

        <h2>📤 Hasil Upload</h2>

        <?php if($uploadOk == 1){ ?>

            <p class="success"><?php echo $message; ?></p>

            <img class="preview" src="<?php echo $target_file; ?>">

            <br>

            <a class="btn download" href="<?php echo $target_file; ?>" download>
                Download
            </a>

            <a class="btn delete" href="delete.php?file=<?php echo $target_file; ?>">
                Delete
            </a>

        <?php } else { ?>

            <p class="error"><?php echo $message; ?></p>

        <?php } ?>

        <br><br>

        <a class="btn back" href="index.html">
            Kembali
        </a>

        <a class="btn back" href="list.php">
            Daftar Upload
        </a>

    </div>

</div>

</body>
</html>