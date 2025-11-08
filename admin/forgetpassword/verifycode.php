<?php

include "../../connect.php";

$email  = filterRequest("email");

$verifycode = filterRequest("verifycode");


$stmt = $con->prepare("SELECT * FROM `admin` WHERE admin_email = ? AND admin_verifycode = ? ");

$stmt->execute(array($email , $verifycode));

$count = $stmt->rowCount();

result($count);
