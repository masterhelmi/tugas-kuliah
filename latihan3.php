<?php

$data = 'IF202021001';

$kodejurusan = substr($data, 0,2);
$tahun_angkatan = substr($data,2,4);
$kode_mahasiswa = substr($data,8,3);

switch ($kodejurusan){
    case "IF":
        $jurusan = 'informatika';
        break;
    case "EK":
        $jurusan = 'ekonomi';
        break;
    case "PS":
        $jurusan = 'psikologi';
        break;
    default:
        echo "tidak ada data";
}

echo "jurusan : $jurusan";
