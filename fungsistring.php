<?php

$a = "saya sedang senang karena kip cair";

echo strlen($a) . "<br>";
echo str_word_count($a) . "<br>";
echo strtoupper($a) . "<br>";
echo strrev(strtoupper($a)) . "<br>";

$b = explode(" ", $a);
print_r($b);