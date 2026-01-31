<?php
require "faceit.php";
$u=upcoming();
echo empty($u['items'])?0:1;
?>