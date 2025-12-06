<?php
session_start();

require_once '../database/db.php';
require_once '../classes/Artiesten.php';

$artiesten = Artiesten::getAllArtiesten($db);

include '../view/artiesten_view.php';
