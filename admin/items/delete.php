<?php

include "../../connect.php";

$table = "items";

$itemid = filterRequest("itemid");
$imagename = filterRequest("imagename");

deleteData($table , "items_id = $itemid");

deleteFile("../../upload/items",$imagename);