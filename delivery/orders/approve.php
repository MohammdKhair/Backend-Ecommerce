<?php
include "../../connect.php";

$ordersid = filterRequest("ordersid");
$usersid = filterRequest("usersid");
$deliveryid = filterRequest("deliveryid");

$data = array(
    "orders_status" => 3,
    "orders_delivery" => $deliveryid
);

$count = updateData("orders", $data, "orders_id = $ordersid AND orders_status = 2", false);

if ($count > 0) {
    echo json_encode(array("status" => "success"));
    insertNotification("Success", "Your Order On The Way", $usersid, "users$usersid", "none", "orderspending");
    sendGCM("warning" , "The Order Has Been Approved By Delivery" , "admin" , "none" , "none");
    sendGCM("warning" , "The Order Has Been Approved By " . $deliveryid , "delivery" , "none" , "none");
} else {
    echo json_encode(array("status" => "failure"));
}
