<?php
include "../connect.php";

$table = "address";

$addressid = filterRequest('addressid');
$name      = filterRequest('name');
$city = filterRequest('city');
$street = filterRequest('street');
$lat = filterRequest('lat');
$log = filterRequest('log');

$data = array(
    "address_city " => $city,
    "address_name" => $name,
    "address_street " => $street,
    "address_lat " => $lat,
    "address_long " => $log
);

updateData($table, $data , "address_id = $addressid");
