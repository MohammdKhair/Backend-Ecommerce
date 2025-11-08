<?php
include "../../connect.php";

$ordersid = filterRequest("ordersid");
$usersid = filterRequest("usersid");
$type = filterRequest("ordertype");

if ($type == 0) {
    $data = array(
        "orders_status" => 2
    );
} else {
    $data = array(
        "orders_status" => 4
    );
}

$count = updateData("orders", $data, "orders_id = $ordersid AND orders_status = 1", false);

if ($count > 0) {
    echo json_encode(array("status" => "success"));
    insertNotification("Success", "The Order Has been prepared", $usersid, "users$usersid", "none", "orderspending");
    if ($type == 0) {
        sendGCM("warning", "there is an orders awaiting approval", "delivery", "none", "none");
    }
} else {
    echo json_encode(array("status" => "failure"));
}
