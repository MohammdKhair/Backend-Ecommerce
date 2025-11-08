<?php
include "../connect.php";

$usrsid = filterRequest("usersid");

getAllData("notification" ,"notification_usersid = $usrsid");
