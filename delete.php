<?php

$message = "";
$status = "";

if(isset($_GET['file'])){

    $file = $_GET['file'];

    if(file_exists($file)){

        unlink($file);

        $message = "File berhasil dihapus.";
        $status = "success";

    }else{

        $message = "File tidak ditemukan.";
        $status = "error";
    }

}else{

    $message = "Tidak ada file dipilih.";
    $status = "error";
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete File</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial;
        }

        body{
            background:#f4f6f9;
            display:flex;
            justify-content:center;
            align-items:center;
            min-height:100vh;
        }

        .card{
            width:450px;
            background:white;
            padding:40px;
            border-radius:15px;
            text-align:center;
            box-shadow:0 5px 20px rgba(0,0,0,0.1);
        }

        .icon{
            font-size:70px;
            margin-bottom:20px;
        }

        .success{
            color:#28a745;
        }

        .error{
            color:#dc3545;
        }

        h2{
            margin-bottom:15px;
            color:#333;
        }

        p{
            margin-bottom:25px;
            color:#666;
        }

        .btn{
            display:inline-block;
            padding:12px 25px;
            background:#007bff;
            color:white;
            text-decoration:none;
            border-radius:8px;
        }

    </style>

</head>
<body>

<div class="card">

    <?php if($status == "success"){ ?>

        <div class="icon success">✔</div>

    <?php } else { ?>

        <div class="icon error">✖</div>

    <?php } ?>

    <h2><?php echo $message; ?></h2>

    <p>Silakan kembali ke halaman upload.</p>

    <a href="index.html" class="btn">
        Kembali
    </a>

</div>

</body>
</html>