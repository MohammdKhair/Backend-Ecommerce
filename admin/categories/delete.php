<?php

include "../../connect.php";

$table = "categories";

$catid = filterRequest("catid");
$imagename = filterRequest("imagename");

deleteData($table , "categories_id = $catid");

deleteFile("../../upload/categories",$imagename);