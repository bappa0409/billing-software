<?php

namespace App\Http\Controllers;
use App\Services\OracleProcedureService;

use Illuminate\Http\Request;

class BillingController extends Controller
{
    protected $oracle;

    public function __construct(OracleProcedureService $oracle)
    {
        $this->oracle = $oracle;
    }

    public function billPrint()
    {
        return view('pages.bill_print.index');
    }
    
    public function billPrintSearch(Request $request)
    {
        $bindings = [
            'p_lCust_num'  => $request->user,
            'p_sBillCycle' => $request->bill_cycle_code
        ];
        
        // Fetch data from Oracle procedures
        $mainBillData = $this->oracle->fetchProcedure(
            'EMP.PKG_BILL_REPORT',
            'GET_MAIN_BILL',
            $bindings
        );

        $areaData = $this->oracle->fetchProcedure(
            'EMP.PKG_BILL_REPORT',
            'GET_ARREAR_DETAILS',
            $bindings
        );

        $receiptData = $this->oracle->fetchProcedure(
            'EMP.PKG_BILL_REPORT',
            'GET_RECEIPTS',
            $bindings
        );

        $messageData = $this->oracle->fetchProcedure(
            'EMP.PKG_BILL_REPORT',
            'GET_BILL_MESSAGE',
            $bindings
        );

        // dd($areaData);

        $html = view('pages.bill_print.a4_bill', [
            'mainBill' => (object) $mainBillData[0],
            'arrears'  => $areaData,
            'receipts' => $receiptData,
            'messages' => (object) $messageData[0],
        ])->render();

        return response()->json(['html' => $html]);

        // return view('pages.bill_print.a4_bill', compact('mainBill', 'arrears', 'receipts', 'messages'));
    }
    
}
