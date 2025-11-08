<?php

include "../connect.php";

$usersid         = filterRequest("usersid");
$addressid       = filterRequest("addressid");
$orderstype      = filterRequest("orderstype");
$pricedelivery   = filterRequest("pricedelivery");
$ordersprice     = filterRequest("ordersprice");
$couponid        = filterRequest("couponid");
$paymentmethod   = filterRequest("paymentmethod");
$discountcoupon  = filterRequest("discountcoupon");

if ($orderstype == "1") {
    $pricedelivery = 0;
}

$totalprice = $ordersprice + $pricedelivery;

// checkcoupon
$now = date("Y-m-d H:i:s");

$checkcoupon = getData("coupon" , "coupon_id = $couponid And coupon_expiredate > '$now' And coupon_count > 0",null,false);
if ($checkcoupon > 0) {
    $totalprice = $totalprice - $ordersprice * $discountcoupon / 100;
    $stmt = $con->prepare("UPDATE `coupon` SET coupon_count = coupon_count - 1 WHERE coupon_id = ?");
    $stmt->execute([$couponid]);
}

$data = array(
    "orders_usersid" => $usersid,
    "orders_address" => $addressid,
    "orders_type" => $orderstype,
    "orders_pricedelivery" => $pricedelivery,
    "orders_price" => $ordersprice,
    "orders_totalprice" => $totalprice,
    "orders_coupon" => $couponid,
    "orders_paymentmethod" => $paymentmethod
);

$count =  insertData("orders" ,$data ,false);

if ($count > 0) {
    $stmt = $con->prepare("SELECT MAX(orders_id) from orders");
    $stmt->execute();
    $maxid = $stmt->fetchColumn();

    $data = array("cart_orders" => $maxid);

    updateData("cart" , $data ,"cart_usersid = $usersid  AND cart_orders = 0");

}