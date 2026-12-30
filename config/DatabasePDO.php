<?php
class DatabasePDO
{
    public static function getConnection(): PDO
    {
        $conn = new PDO("mysql:host=localhost;port=3306;dbname=myshop;charset=utf8mb4", "root", "");
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $conn;
    }
}
