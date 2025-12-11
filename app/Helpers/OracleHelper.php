<?php

namespace App\Helpers;

class OracleHelper
{
    public static function connect()
    {
        $dbUser = config('database.connections.oracle.username');
        $dbPass = config('database.connections.oracle.password');
        $dbTns  = config('database.connections.oracle.tns');

        $conn = oci_connect($dbUser, $dbPass, $dbTns);

        if (!$conn) {
            throw new \Exception("Oracle DB Connection Failed: " . oci_error()['message']);
        }

        return $conn;
    }

    

}
