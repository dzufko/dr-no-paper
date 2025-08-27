<?php

require_once("libs/include.php");
require_once("midware/route/index.php");
require_once("midware/response/index.php");
require_once("midware/sqlite3/index.php");

$_DB = new Sqlite(__DIR__ . '/db/database.db');


?>