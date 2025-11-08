<?php
include "../../connect.php";

$ordersid = filterRequest("ordersid");
$usersid = filterRequest("usersid");

$data = array(
    "orders_status" => 1
);

$count = updateData("orders", $data, "orders_id = $ordersid AND orders_status = 0", false);

if ($count > 0) {
    echo json_encode(array("status" => "success"));
    insertNotification("Success", "The Order Has been Approved", $usersid, "users$usersid", "none", "orderspending");
} else {
    echo json_encode(array("status" => "failure"));
}

// 0 - wait
// 1 - prepare
// 2 - delivery man
// 3 - on the way
// 4 - archive