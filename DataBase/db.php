<?php
define('DB_USER', "root");
define('DB_PASSWORD', "SK@0808.sk");
//DB connection...
try {

    $pdo = new PDO("mysql:host=localhost;dbname=sneakerweb", DB_USER, DB_PASSWORD);
} catch (Exception $e) {
    var_dump($e);
    die();
}
