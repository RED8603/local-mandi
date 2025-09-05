<?php
error_reporting(0);
define('DB_NAME','sabzimandi');
define('DB_USER','root');
define('DB_PASSWORD','');
define('DB_HOST','localhost');
define('DB_CHARSET','utf8');
define('DB_COLLATE','');
$con = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);

// Check connection
if ($con->connect_errno) {
    die("Failed to connect to MySQL: " . $con->connect_error);
}else{
session_start();
$tital =' الرحمت کمیشن شاپ سبزی و فروٹ کمیشن ایجنٹس ';

$marka ="alrehmant";
$ow1 ="چوہدری محمد اصغر ";
$p1 ="03017138699-03340792590";
$ow2="چوہدری محمد بوٹا";
$p2 ='03084943684-03427792044';

$ow3="ملک ارشد ";
$p3 ='03009371359-03451700460';

$ow4=" عباس اصغر ";
$p4='03002529025-03301029025';



$ad='دکان نمبر13,دکان نمبر 207, سبزی منڈی جھنگ روڈ سدھار فیصل آباد';
$nar ="فروٹ ویجیٹیبل کمیشن ایجنٹس ";
}

?>