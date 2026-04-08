<?php

$message = "it is world of php ";
$hash= md5($message);
//echo "the md5 hash of the message is : " . $hash;

if($hash == "fd4a8d10d6fc73d62cb21a2f683f2b55"){
    echo "the message is correct";
}
else{
    echo "the message is incorrect";
}