<?php
include "../connect.php";

$userid = filterRequest('userid');
$itemid = filterRequest('itemid');

$count = getData("cart", "cart_itemsid = $itemid AND cart_usersid = $userid AND cart_orders = 0",null, false);

$data = array(
    "cart_itemsid" => $itemid,
    "cart_usersid" => $userid
);
insertData("cart", $data);
