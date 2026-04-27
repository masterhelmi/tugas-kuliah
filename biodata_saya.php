<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        table, tr, td {
            border : 1px solid black;
            border-collapse : collapse;
            padding : 5px;
        }
        h1 {
            text-align : center;
        }
        body {
            padding : 20px;
        }
    </style>
</head>
<body>

    <?php
        $nim = 232101150;
        $nama = "Helmi Putra Ramdhani";
        $usia = 21;
        $semester = "III";
        $jurusan = "Informatika";
        $kode = substr($jurusan,0,3);
        $ipk = 3.2;
    ?>

    <h1>Biodata Saya</h1>
    <table>
        <tr>
            <td>NIM</td>
            <td><?php echo $nim ?></td>
        </tr>
        <tr>
            <td>Nama</td>
            <td><?php echo $nama ?></td>
        </tr>
        <tr>
            <td>Usia</td>
            <td><?php echo $usia ?></td>
        </tr>
        <tr>
            <td>Semester</td>
            <td><?php echo $semester ?></td>
        </tr>
        <tr>
            <td>Jurusan</td>
            <td><?php echo $jurusan ?></td>
        </tr>
        <tr>
            <td>Kode Jurusan</td>
            <td><?php echo strtoupper($kode) ?></td>
        </tr>
        <tr>
            <td>IPK terakhir</td>
            <td><?php echo $ipk ?></td>
        </tr>
    </table>
</body>
</html>