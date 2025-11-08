<?php

include "../../connect.php";

$username = filterRequest("username");
$email = filterRequest("email");
$password = sha1($_POST['password']);
$phone = filterRequest("phone");
$verifycode     = rand(10000,99999);

$stmt = $con->prepare("SELECT * FROM delivery WHERE delivery_email = ? OR delivery_phone = ? ");
$stmt->execute(array($email, $phone));
$count = $stmt->rowCount();
if ($count > 0) {
    printFailure("PHONE OR EMAIL");
} else {

    $data = array(
        "delivery_name" => $username,
        "delivery_password" =>  $password,
        "delivery_email" => $email,
        "delivery_phone" => $phone,
        "delivery_verifiycode" => $verifycode,
    );
    // sendEmail($email,"verify code ecommerce", "Verify Code $verifycode");
    insertData("delivery" , $data) ; 

}

?>