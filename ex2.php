<?php


$message = "it is world of php ";
$hash= password_hash($message, PASSWORD_BCRYPT);

echo "the verified message is :" . $hash;
$cal = '$2y$12$r.U3Y/Chjca4a4RhK31Kz.ka9zx2m/LAm6uy9JRcJ2erJX14IE35G';
if(password_verify($message,$cal)){
    echo "correct";
}else{
    echo "incorrect";
}
echo PHP_EOL;
