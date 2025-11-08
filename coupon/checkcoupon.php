<?php

include "../connect.php";

$couponName = filterRequest("couponname");

$now = date("Y-m-d H:i:s");

getData("coupon" , "coupon_name = '$couponName' And coupon_expiredate > '$now' And coupon_count > 0");
