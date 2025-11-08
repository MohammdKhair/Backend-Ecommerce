<?php

include "../connect.php";

$userid = filterRequest('userid');
$itemid = filterRequest('itemid');

$stmt = $con->prepare("SELECT COUNT(cart.cart_id) AS countitems FROM `cart` WHERE cart.cart_usersid = $userid AND cart.cart_itemsid = $itemid  AND cart_orders = 0");
$stmt->execute();

$count = $stmt->rowCount();
$data = $stmt->fetchColumn();

if ($count > 0) {
    echo json_encode(array("status" => "success", "data" => $data));
} else {
    echo json_encode(array("status" => "success", "data" => "0"));
}
