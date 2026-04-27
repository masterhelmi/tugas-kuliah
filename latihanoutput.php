<?php 

//proses

$nama = $_POST['nama'];
$email = $_POST['email'];
$jk = $_POST['jenis_kelamin'];
$semester = $_POST['semester'];
$jurusan = $_POST['jurusan'];
$usia = $_POST['usia'];

if (empty($nama)) {
    header ("location:javascript://history.go(-1)"); 
}

$jur = ['informatika', 'ekonomi', 'psikologi'];
if (!in_array($jurusan, $jur)){
    echo "jurusan tidak tersedia";
}

$pattern = "/^[a-zA-Z]+$/";
if (!preg_match($pattern, $nama)){
    echo "valid input : Only letters allowed.";
}

// Ambil tahun saat ini 
$tahun_sekarang = 2024;  

// Hitung tahun lahir 
$tahun_lahir = $tahun_sekarang - $usia; 

echo $nama, "<br>";
echo $email, "<br>";
echo $jk, "<br>";
echo $semester, "<br>";
echo $jurusan, "<br>";
echo $usia, "<br>";
echo $tahun_lahir;