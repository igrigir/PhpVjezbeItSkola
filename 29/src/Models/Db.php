<?php

namespace PHP29\Models;

class Db
{
    protected \PDO $connection;

    public function __construct()
    {
        $this->connection = new \PDO("mysql:host=localhost;dbname=php23;charset=utf8mb4", "root", "", [
            \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION
        ]);
    }
}
