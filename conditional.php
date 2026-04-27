<?php
//latihan 1

$jk = 'p';

if(strtolower($jk) == 'p'){
    echo "perempuan";
}else {
    echo "laki laki";
}

//latihan 2

echo "<br>";

$jk = 'L';
$umur = 18;

if(($jk == 'P' || $jk == 'p') && $umur >= 18){
    echo "perempuan sudah bisa dapat sim";
}else if (($jk == 'L' || $jk == 'l') && $umur >= 17) {
    echo "laki laki sudah bisa dapat sim";
} else {
    echo "belum bisa dapat SIM";
}





