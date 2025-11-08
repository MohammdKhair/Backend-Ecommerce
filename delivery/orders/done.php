<?php
include "../../connect.php";

$ordersid = filterRequest("ordersid");
$usersid = filterRequest("usersid");

$data = array(
    "orders_status" => 4
);

$count = updateData("orders", $data, "orders_id = $ordersid AND orders_status = 3", false);

if ($count > 0) {
    echo json_encode(array("status" => "success"));
    insertNotification("Success", "Your Order Has Been deliverd", $usersid, "users$usersid", "none", "orderspending");
    sendGCM("warning" , "The Order Has Been deliverd to the Customer" , "admin" , "none" , "none");
} else {
    echo json_encode(array("status" => "failure"));
}
