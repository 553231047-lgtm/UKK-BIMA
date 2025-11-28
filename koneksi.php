<?php
$mysqli = new mysqli('localhost', 'root', '', 'inventaris_barang1');


if ($mysqli->connect_errno) {
    die("Failed to connect to MySQL: " . $mysqli->connect_error);
}
?>