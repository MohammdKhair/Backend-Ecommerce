<?php
include "../../connect.php";

$verifycode     = rand(10000,99999);
$email = filterRequest("email");

$data = array(
    "admin_verifycode" => $verifycode
);

updateData("admin" ,$data ,"admin_email = '$email' ")

// sendEmail($email,"verify code ecommerce", "Verify Code $verifycode");
?>