<?php
include "../../connect.php";

$verifycode     = rand(10000,99999);
$email = filterRequest("email");

$data = array(
    "delivery_verifycode" => $verifycode
);

updateData("delivery" ,$data ,"delivery_email = '$email' ")

// sendEmail($email,"verify code ecommerce", "Verify Code $verifycode");
?>