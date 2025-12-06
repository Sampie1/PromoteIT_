<?php
session_start();

require_once '../database/db.php';
require_once '../classes/Snacks.php';

$snacks = Snacks::getAllSnacks($db);

include '../view/snacks_view.php';
