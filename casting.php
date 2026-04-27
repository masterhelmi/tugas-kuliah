<?php

/***
 * (string) convert data to string
 * (int) convert data to integer
 * (float) convert data to float
 * (bool) convert data to boolean
 * (array) convert data to array
 * (object) convert data to object
 * (unset) convert data to null
 */

 echo "<pre>";
 $a = 5;        //integer
 $b = 5.34;     //float
 $c = "1 hello";  //string
 $d = true;     //boolean
 $e = NULL;     //null

$a = (int) $a;
$b = (int) $b;
$c = (int) $c;
$d = (int) $d;
$e = (int) $e;

var_dump($a);
var_dump($b);
var_dump($c);
var_dump($d);
var_dump($e);
 echo "</pre>";