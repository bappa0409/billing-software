<?php

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

if (!function_exists('billCycles')) {
    function billCycles() {

        $sessionKey = 'bill_cycles';
        $storedData = Session::get($sessionKey);

        if ($storedData) {
            return $storedData;
        }

        $oracleService = new \App\Services\OracleProcedureService();

        $data = $oracleService->fetchProcedure(
            'EMP.PKG_SELECT_USER',
            'GET_BILL_CYCLE'
        );

        // Store in session with timestamp to expire after 60 minutes
        Session::put($sessionKey, $data);
        Session::put($sessionKey . '_time', time());

        return $data;
    }
}

if (!function_exists('divisions')) {
    function divisions() {
        $userName = session('USER_NAME');
        if (!$userName) {
            return [];
        }

        $sessionKey = 'divisions_' . $userName;
        $storedData = Session::get($sessionKey);

        if ($storedData) {
            return $storedData;
        }

        $bindings = [
            'p_app_user' => session('USER_NAME'),
        ];

        $oracleService = new \App\Services\OracleProcedureService();

        $data = $oracleService->fetchProcedure(
            'EMP.PKG_SELECT_USER',
            'GET_DIVISIONS',
            $bindings
        );


        // Store in session with timestamp to expire after 60 minutes
        Session::put($sessionKey, $data);
        Session::put($sessionKey . '_time', time());

        return $data;
    }
}