<?php
session_start();

require_once '../database/db.php';
require_once '../classes/Tijdschema.php';

$tijdschemas = Tijdschema::getAll($db);
$podiumData1 = Tijdschema::getPodium1($db);
$podiumData2 = Tijdschema::getPodium2($db);
$podiumData3 = Tijdschema::getPodium3($db);

include '../view/tijdschema_view.php';

