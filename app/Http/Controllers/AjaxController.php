<?php

namespace App\Http\Controllers;
use App\Services\OracleProcedureService;

use Illuminate\Http\Request;

class AjaxController extends Controller
{
    protected $oracle;

    public function __construct(OracleProcedureService $oracle)
    {
        $this->oracle = $oracle;
    }
    

    public function getDivision(Request $request)
    {
        $bindings = [
            'p_app_user' => session('USER_NAME'),
        ];

        $data = $this->oracle->fetchProcedure(
            'EMP.PKG_SELECT_USER',
            'GET_DIVISIONS',
            $bindings
        );
        
        return response()->json($data);
    }


    public function getUsers(Request $request)
    {
        $bindings = [
            'p_div_code'   => $request->div_code,
        ];

        $data = $this->oracle->fetchProcedure('EMP.PKG_SELECT_USER', 'GET_CUSTOMERS_BY_DIV', $bindings);
        
        // Convert to collections
        $users = collect($data);

        return response()->json($users);
    }
}
