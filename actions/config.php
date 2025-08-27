<?php
$host = 'localhost';
$username = 'root';
$password = '';
$dbname = 'scdb';
$dbport = '3306';

$dsn = "mysql:dbname=$dbname;host=$host;port=$dbport";
$conn = new PDO($dsn, $username, $password);
?>