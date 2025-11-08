<?php
include "../connect.php";

$id = filterRequest("id");

getAllData("favoriteview" , "favorite_usersid = ? " , array($id));