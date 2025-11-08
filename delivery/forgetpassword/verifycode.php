<?php

include "../../connect.php";

$email  = filterRequest("email");

$verifycode = filterRequest("verifycode");


$stmt = $con->prepare("SELECT * FROM delivery WHERE delivery_email = ? AND delivery_verifycode = ? ");

$stmt->execute(array($email , $verifycode));

$count = $stmt->rowCount();

result($count);
