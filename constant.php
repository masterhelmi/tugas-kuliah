<?php
/**
 * define
 * const
 */

 define("greeting", "halo saya sedang belajar php");

 echo greeting;

 echo "<br>";

const MyCar = "Volvo";
echo MyCar;

echo "<br>";

define("mycar", [
    "garuda",
    "maung",
    "SMK",
]);

print_r(mycar);
echo "<br>";
echo mycar[1];