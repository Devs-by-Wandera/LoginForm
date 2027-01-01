<?php
//database connection
$pdo = new PDO(
  "mysql:host=localhost;dbname=myapp;charset=utf8mb4",
  "root",
  "",
  [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);
session_start();