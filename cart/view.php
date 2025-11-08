<?php

include "../connect.php";

$userid = filterRequest('userid');

$data = getAllData("cartview", "cart_usersid = $userid", null, false);

$stmt = $con->prepare("SELECT SUM(itemsprice) AS totalprice , COUNT(countitems) AS totalcount FROM `cartview`
WHERE cartview.cart_usersid = $userid
GROUP BY cart_usersid");

$stmt->execute();

$datacountprice = $stmt->fetch(PDO::FETCH_ASSOC);

$count = $stmt->rowCount();

if ($count > 0) {
    echo json_encode(array(
        "status" => "success",
        "datacart" => $data,
        "countprice" => $datacountprice
    ));
} else {
    echo json_encode(array("status" => "failure"));
}

