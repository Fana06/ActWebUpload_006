<?php

$files = scandir("uploads");

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Upload</title>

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
            max-width:1100px;
            margin:auto;
        }

        .card{
            background:white;
            padding:30px;
            border-radius:15px;
            box-shadow:0 5px 20px rgba(0,0,0,0.1);
        }

        h2{
            margin-bottom:25px;
            color:#333;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        table th{
            background:#007bff;
            color:white;
            padding:12px;
        }

        table td{
            padding:12px;
            border-bottom:1px solid #ddd;
        }

        tr:hover{
            background:#f9f9f9;
        }

        img{
            width:100px;
            border-radius:8px;
        }

        .btn{
            display:inline-block;
            padding:8px 15px;
            border-radius:6px;
            color:white;
            text-decoration:none;
            margin:2px;
        }

        .download{
            background:#28a745;
        }

        .delete{
            background:#dc3545;
        }

        .back{
            background:#007bff;
            margin-top:20px;
        }

        .status{
            color:green;
            font-weight:bold;
        }

    </style>

</head>
<body>

<div class="container">

    <div class="card">

        <h2>📂 Daftar File Upload</h2>

        <table>

            <tr>
                <th>No</th>
                <th>Preview</th>
                <th>Nama File</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>

            <?php

            $no = 1;

            foreach($files as $file){

                if($file != "." && $file != ".."){

                    echo "
                    <tr>

                        <td>$no</td>

                        <td>
                            <img src='uploads/$file'>
                        </td>

                        <td>$file</td>

                        <td class='status'>
                            Berhasil
                        </td>

                        <td>

                            <a 
                                class='btn download'
                                href='uploads/$file'
                                download
                            >
                                Download
                            </a>

                            <a 
                                class='btn delete'
                                href='delete.php?file=uploads/$file'
                            >
                                Delete
                            </a>

                        </td>

                    </tr>
                    ";

                    $no++;
                }
            }

            ?>

        </table>

        <a href="index.html" class="btn back">
            Kembali
        </a>

    </div>

</div>

</body>
</html>