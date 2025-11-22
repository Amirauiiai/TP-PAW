<?php
function getConnection() {
    $config = require "config.php";

    try {
        $conn = new PDO(
            "mysql:host=" . $config["host"] . ";dbname=" . $config["dbname"],
            $config["username"],
            $config["password"]
        );
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        return $conn;

    } catch (PDOException $e) {

        // optional log file
        file_put_contents("db_errors.log", $e->getMessage() . "\n", FILE_APPEND);

        return null;
    }
}
