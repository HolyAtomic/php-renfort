<?php

$dbname = "velo_nador";
$username = "root";
$host = "localhost";
$password = "";

function db(){
    global $dbname, $username, $host, $password;
    try {
        $pdo = new PDO(
            "mysql:dbname=$dbname;host=$host",$username,$password
        );
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        return $pdo;
    } catch (PDOexception $th) {
        die($th->getMessage());
    }
}

function e($input){
    return htmlspecialchars($input, ENT_QUOTES, 'utf-8');
}
function redirect($url){
    header("Location: $url");
    exit;
}