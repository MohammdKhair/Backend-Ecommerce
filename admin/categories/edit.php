<?php

include "../../connect.php";

$table = "categories";

$catid = filterRequest("catid");
$name = filterRequest("name");
$namear = filterRequest("namear");
$imagename = imageUpload("../../upload/categories", "files");
$imageold = filterRequest("imageold");

if ($imagename == "empty") {
    $data = array(
        "categories_name" => $name,
        "categories_name_ar" => $namear,
    );
} else {
    deleteFile("../../upload/categories", $imageold);

    $data = array(
        "categories_name" => $name,
        "categories_name_ar" => $namear,
        "categories_image" => $imagename
    );
}

updateData($table, $data, "categories_id = $catid");
