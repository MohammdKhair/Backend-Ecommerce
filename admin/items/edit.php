<?php

include "../../connect.php";

$table = "items";

$itemid = filterRequest("itemid");
$name = filterRequest("name");
$namear = filterRequest("namear");
$desc = filterRequest("desc");
$descar = filterRequest("descar");
$imagename = imageUpload("../../upload/items", "files");
$count = filterRequest("count");
$active = filterRequest("active");
$price = filterRequest("price");
$discount = filterRequest("discount");
$catid = filterRequest("catid");
$imageold = filterRequest("imageold");

if ($imagename == "empty") {
    $data = array(
        "items_name" => $name,
        "items_name_ar" => $namear,
        "items_desc" => $desc,
        "items_desc_ar" => $descar,
        "items_count" => $count,
        "items_active" => $active,
        "items_price" => $price,
        "items_discount" => $discount,
        "items_categories" => $catid,
    );
} else {
    deleteFile("../../upload/items", $imageold);

    $data = array(
        "items_name" => $name,
        "items_name_ar" => $namear,
        "items_desc" => $desc,
        "items_desc_ar" => $descar,
        "items_image" => $imagename,
        "items_count" => $count,
        "items_active" => $active,
        "items_price" => $price,
        "items_discount" => $discount,
        "items_categories" => $catid,
    );
}

updateData($table, $data, "items_id = $itemid");
