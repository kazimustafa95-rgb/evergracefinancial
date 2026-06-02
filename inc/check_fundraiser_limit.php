<?php

session_start();
include("../db/config.php");

$userId   = $_SESSION['user']['id'];

return $_SESSION;


