<?php

include "../../connect.php";

$deliveryid = filterRequest("deliveryid");

getAllData("ordersview", "1 = 1 AND orders_status = 4 OR  AND orders_delivery = $deliveryid");
