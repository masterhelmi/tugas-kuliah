<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Input</title>
</head>
<body>
    <form action="latihanoutput.php" method="post">
    <input type="text" name="nama" id="nama" placeholder="input nama">
    <br>
    <select name="kode_jurusan" id="kode_jurusan" required>
            <option value="">Pilih Jurusan</option>
            <option value="INF">Informatika</option>
            <option value="EKO">Ekonomi</option>
            <option value="PSI">Psikologi</option>
    </select>
    <br>
    <input type="email" name="email" id="email" placeholder="email anda">
    <br>
    <label><input type="radio" name="jenis_kelamin" value="laki-laki">laki-laki</label>
    <br>
    <label><input type="radio" name="jenis_kelamin" value="perempuan">perempuan</label>
    <br>
    <input type="number" name="semester" id="semester" placeholder="input semester">
    <br>
    <input type="text" name="jurusan" id="jurusan" placeholder="input jurusan">
    <br>
    <input type="number" name="usia" id="usia" placeholder="Input Usia">
    <br>
    <input type="submit" value="proses">
    </form>
</body>
</html>