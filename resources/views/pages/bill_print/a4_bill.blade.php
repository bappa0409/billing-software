<style>
    .a4-page {
        font-family: 'Courier New', monospace;
        font-size: 12px;
        width: 210mm;
        min-height: 297mm;
        background-color: white;
        padding: 6mm;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.3);
        margin: 20px auto;
        font-weight: bold;
        color: #000;
        box-sizing: border-box;
    }

    /* Header */
    .header {
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 10px;
        line-height: 1.2;
        position: relative;
    }
    .header img {
        position: absolute;
        left: 0;
        top: 50%;
        transform: translateY(-50%);
        height: 80px;
        width: auto;
    }
    .header-content { text-align: center; width: 100%; }
    .header-content h2 {
        margin: 0; font-size: 18px; font-weight: bold; text-decoration: underline;
    }
    .header-content h3 { margin: 3px 0; font-size: 14px; font-weight: bold; }
    .header-content p { margin: 1px 0; font-size: 12px; }

    .table-container { width: 100%; overflow: hidden; }

    table {
        width: 100%;
        border-collapse: collapse;
        text-align: center;
        font-size: 11px;
        table-layout: fixed;
        margin: 0;              /* ✅ no gap */
    }

    /* ✅ all tables except first one overlap borders */
    .address-table,
    .summary-table,
    .billing-table,
    .area-table,
    .payment-table {
        margin-top: -1px; 
    }

    table, th, td { border: 1px solid black; }
    th, td { padding: 4px 6px; vertical-align: middle; }

    .no-wrap { white-space: nowrap !important; }

    .highlight-row {
        background-color: #f08080;
        font-weight: bold;
        text-align: center;
    }
    .highlight { background-color: #f5c3c3; }
    .note { font-size: 11px; }
    .align-left { text-align: left; padding-left: 6px; }
    .align-right { text-align: right; padding-right: 6px; }

    /* group of 4 rows without inner horizontal border */
    .billing-table .group-row td,
    .billing-table .group-row th {
        border-top: none;
        border-bottom: none;
    }

    /* keep top border of first row in the group */
    .billing-table .group-row-first td,
    .billing-table .group-row-first th {
        border-top: 1px solid black;
    }

    /* keep bottom border of last row in the group */
    .billing-table .group-row-last td,
    .billing-table .group-row-last th {
        border-bottom: 1px solid black;
    }

    /* NEW: GM footer table */
    .gm-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
        font-size: 11px;
        border: none;
    }
    .gm-table td {
        border: none;
        padding: 2px 4px;
    }
    .gm-table .gm-center {
        text-align: center;
        font-weight: normal;
        line-height: 1.4;
    }

    /* Print */
    @media print {
        body { background: none !important; }
        .a4-page {
            width: auto; min-height: auto; padding: 10mm;
            box-shadow: none; margin: 0; page-break-after: always;
        }
        @page { size: A4 portrait; margin: 15mm; }
        .card-header, .row.g-3.mb-3 { display: none !important; }
    }
</style>


<div class="a4-page">
    <div class="header">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQr4bu-Mx3BnsuKaA8SBcu2-yjnz1o_qGECkw&s" alt="Logo">
        <div class="header-content">
            <h2>BANGLADESH POWER DEVELOPMENT BOARD</h2>
            <h3>ELECTRICITY BILL OF UTILITY</h3>
            <p>OFFICE OF THE GENERAL MANAGER</p>
            <p>{{ $mainBill->LOC_NAME ?? 'COMMERCIAL OPERATION, BPDB, DHAKA' }}</p>
        </div>
    </div>

    <div class="table-container">
        <table class="utility-table">
            <colgroup>
                <col style="width:16%">
                <col style="width:25%">
                <col style="width:16%">
                <col style="width:10%">
                <col style="width:10%">
                <col style="width:8%">
                <col style="width:8%">
                <col style="width:8%">
            </colgroup>

            <tr>
                <td rowspan="2">UTILITY NAME</td>
                <td rowspan="2">{{ trim($mainBill->SCONSUMERNAME ?? '') }}</td>
                <td class="highlight-row">MONTH</td>
                <td class="highlight-row" colspan="2">BILL NO</td>
                <td class="highlight-row">CD</td>
                <td colspan="2" class="highlight-row">ISSUE DATE</td>
            </tr>
            <tr>
                <td class="no-wrap">{{ $mainBill->BILL_CYCLE ?? '' }}</td>
                <td colspan="2">{{ $mainBill->BILL_NO ?? '' }}</td>
                <td>{{ $mainBill->CD ?? '' }}</td>
                <td colspan="2" class="no-wrap">{{ $mainBill->ISSUE_DATE ?? '' }}</td>
            </tr>
        </table>

        <table class="address-table">
            <colgroup>
                <col style="width:16%">
                <col style="width:25%">
                <col style="width:8%">
                <col style="width:8%">
                <col style="width:8%">
                <col style="width:12%">
                <col style="width:12%">
                <col style="width:12%">
            </colgroup>

            <tr>
                <td rowspan="4">MAILING ADDRESS</td>
                <td rowspan="4">
                    {{ $mainBill->SADDR1 ?? '' }}
                    {{ $mainBill->SADDR2 ?? '' }}
                    {{ $mainBill->SADDR3 ?? '' }},
                    {{ $mainBill->SCITY ?? '' }}
                </td>
                <td colspan="4" class="no-wrap highlight-row">LOCATION(ISSUER)</td>
                <td class="no-wrap highlight-row">BILL GROUP</td>
                <td class="no-wrap highlight-row">LAST PAYMENT DATE</td>
            </tr>
            <tr>
                <td class="no-wrap" colspan="4">{{ $mainBill->SLOCDESCR ?? '' }}</td>
                <td>{{ $mainBill->BILL_GROUP ?? '' }}</td>
                <td class="no-wrap">{{ $mainBill->LAST_PMTN_DATE ?? '' }}</td>
            </tr>

            <tr class="highlight-row">
                <td>TARIFF</td>
                <td colspan="2" class="no-wrap">ACCOUNT NO</td>
                <td class="no-wrap">CONSUMER NO</td>
                <td colspan="2" class="no-wrap">BILLING RATE (Tk./Kwh)</td>
            </tr>
            <tr>
                <td>{{ $mainBill->STARIFF ?? '' }}</td>
                <td colspan="2">{{ $mainBill->SCONSEXTGNUM ?? '' }}</td>
                <td>{{ $mainBill->SCONSUMERNUM ?? '' }}</td>
                <td>33 KV</td>
                <td>132 KV</td>
            </tr>

            <tr>
                <td colspan="6"></td>
                <td>{{ $mainBill->RATE_33 ?? '' }}</td>
                <td>{{ $mainBill->RATE_132 ?? '' }}</td>
            </tr>
        </table>

        <table class="summary-table">
            <colgroup>
                <col style="width:20%">
                <col style="width:30%">
                <col style="width:20%">
                <col style="width:30%">
            </colgroup>

            <tr>
                <td colspan="4" class="highlight-row">
                    SUMMARY OF ENERGY CONSUMPTION (DETAIL AS ATTACHMENT)
                </td>
            </tr>
            <tr>
                <td class="no-wrap">VOLTAGE LEVEL</td>
                <td class="no-wrap">ENERGY (KWH)</td>
                <td class="no-wrap">VOLTAGE LEVEL</td>
                <td class="no-wrap">TOTAL ENERGY (KWH)</td>
            </tr>
            <tr>
                <td>33 KVL</td>
                <td>{{ $mainBill->ENG_KWH_33 ?? $mainBill->TOTAL_KWH_33 ?? 0 }}</td>
                <td>132 KV</td>
                <td>{{ $mainBill->ENG_KWH_132 ?? $mainBill->TOTAL_KWH_132 ?? 0 }}</td>
            </tr>
        </table>

        <table class="billing-table">
            <colgroup>
                <col style="width:32%">
                <col style="width:18%">
                <col style="width:32%">
                <col style="width:18%">
            </colgroup>

            <tr>
                <td colspan="4" class="highlight-row">BILLING DETAILS</td>
            </tr>
            <tr class="highlight-row">
                <th colspan="2">CURRENT MONTH</th>
                <th colspan="2">ARREAR</th>
            </tr>
            <tr>
                <th>CHARGE</th>
                <th>AMOUNT (TAKA)</th>
                <th>OTHER CHARGES</th>
                <th>AMOUNT (TAKA)</th>
            </tr>


            <tr class="group-row group-row-first">
                <td>ENERGY CHARGE 33 KV</td>
                <td class="align-right">{{ $mainBill->ENG_CHA_33KV ?? 0 }}</td>
                <td class="align-right">Arr. Energy Charge</td>
                <td class="align-right">{{ $arrears->PRIN_ARR ?? 0 }}</td>
            </tr>
            <tr class="group-row">
                <td>132 KV</td>
                <td class="align-right">{{ $mainBill->ENG_CHA_132KV ?? 0 }}</td>
                <td class="align-right">Arr. PF Surcharge (from Dec'17)</td>
                <td class="align-right">{{ $arrears->PFC_KWH_132 ?? 0 }}</td>
            </tr>
            <tr class="group-row">
                <td>PF SURCHARGE 33 KV</td>
                <td class="align-right">{{ $mainBill->ENG_CHA_33KV ?? 0 }}</td>
                <td class="align-right">Arr. PFC Charge (Upto Nov'17)</td>
                <td class="align-right">{{ $arrears->PRIN_ARR ?? 0 }}</td>
            </tr>
            <tr class="group-row group-row-last">
                <td>132 KV</td>
                <td class="align-right">{{ $mainBill->ENG_CHA_132KV ?? 0 }}</td>
                <td class="align-right">ARR L.P.S</td>
                <td class="align-right">{{ $arrears->LPS_ARR ?? 0 }}</td>
            </tr>


            <tr>
                <td class="align-right">BILL MONTH TOTAL</td>
                <td class="align-right">{{ $mainBill->ENG_CHA_132KV ?? 0 }}</td>
                <td class="align-right">ARREAR TOTAL</td>
                <td class="align-right">{{ $arrears->LPS_ARR ?? 0 }}</td>
            </tr>
            <tr>
                <td class="align-right">CURRENT MONTH AIT</td>
                <td class="align-right">{{ $mainBill->ENG_CHA_132KV ?? 0 }}</td>
                <td class="align-right">TOTAL BILLED AMOUNT</td>
                <td class="align-right">{{ $arrears->LPS_ARR ?? 0 }}</td>
            </tr>
            <tr>
                <td class="align-right">NET BILL TOTAL</td>
                <td class="align-right">{{ $mainBill->TOTALBILL ?? 0 }}</td>
                <td class="align-right">AIT TOTAL</td>
                <td class="align-right">{{ $arrears->TOTAL_ARR ?? 0 }}</td>
            </tr>
            <tr>
                <td class="align-left"></td>
                <td></td>
                <td class="align-left">NET AMOUNT TO BE PAID</td>
                <td>{{ $arrears->TOTAL_ARR ?? 0 }}</td>
            </tr>
        </table>

        <table class="payment-table">
            <colgroup>
                <col style="width:10%">
                <col style="width:14%">
                <col style="width:12%">
                <col style="width:16%">
                <col style="width:12%">
                <col style="width:14%">
                <col style="width:14%">
                <col style="width:10%">
            </colgroup>

            <tr>
                <td colspan="8" class="highlight-row">PAYMENT DETAILS</td>
            </tr>
            <tr>
                <th>DATE</th>
                <th>ENERGY CHARGE</th>
                <th>PF<br> Surcharge</th>
                <th>PF Surcharge<br>(Upto Nov'17)</th>
                <th>AIT</th>
                <th>L. P. SURCHARGE</th>
                <th>TOTAL (TAKA)</th>
                <th>REMARKS</th>
            </tr>
            @foreach ($receipts as $item)
            <tr>
                <td>{{ $item['RCPT_DATE'] ?? 'N/A' }}</td>
                <td class="align-right">{{ $item['ENERGY_CHRG'] ?? '0.00' }}</td>
                <td class="align-right">{{ $item['PFC_AMT1'] ?? '0' }}</td>
                <td class="align-right">{{ $item['PFC_AMT'] ?? '0.00' }}</td>
                <td class="align-right">{{ $item['VAT_AMT'] ?? '0' }}</td>
                <td class="align-right">{{ $item['LPS_AMT'] ?? '0' }}</td>
                <td class="align-right">{{ $item['TOTAL_REC'] ?? '0' }}</td>
                <td class="align-right">{{ $item['BILL_MONTH'] ?? '0' }}</td>
            </tr>
            @endforeach
        </table>

        <!-- ARREAR DETAILS (AREA TABLE) -->
        <table class="area-table">
            <colgroup>
                <col style="width:10%">
                <col style="width:14%">
                <col style="width:12%">
                <col style="width:16%">
                <col style="width:16%">
                <col style="width:16%">
                <col style="width:16%">
            </colgroup>

            <tr>
                <td colspan="8" class="highlight-row">ARREAR DETAILS</td>
            </tr>
            <tr>
                <th>MONTH</th>
                <th>ENERGY <br>CHARGE</th>
                <th>PF<br> Surcharge</th>
                <th>PF Surcharge<br>(Upto Nov'17)</th>
                <th>AIT</th>
                <th>L. P. SURCHARGE</th>
                <th>TOTAL (TAKA)</th>
            </tr>

            @php
                $total_energy = 0;
                $total_pf_surcharge = 0;
                $total_pfc_charge = 0;
                $total_ait = 0;
                $total_lp_surcharge = 0;
                $total_sum = 0;
            @endphp

            @foreach ($arrears as $item)
            @php
                $total_energy += $item['PRIN_ARR'];
                $total_pf_surcharge     += $item['PFC_ARR1'];
                $total_pfc_charge    += $item['PFC_ARR'];
                $total_ait    += $item['VAT_ARR'];
                $total_lp_surcharge    += $item['LPS_ARR'];
                $total_sum    += $item['TOTAL_ARR'];
            @endphp
            <tr>
                <td>{{ $item['AMONTH'] ?? 'N/A' }}</td>
                <td class="align-right">{{ $item['PRIN_ARR'] }}</td>
                <td class="align-right">{{ $item['PFC_ARR1'] }}</td>
                <td class="align-right">{{ $item['PFC_ARR'] }}</td>
                <td class="align-right">{{ $item['VAT_ARR'] }}</td>
                <td class="align-right">{{ $item['LPS_ARR'] }}</td>
                <td class="align-right">{{ $item['TOTAL_ARR'] }}</td>
            </tr>
            @endforeach
            
            {{-- <tr>
                <td>CURR:LPS</td>
                <td colspan="3">0</td>
                <td class="align-right">0</td>
                <td class="align-right">0</td>
                <td class="align-right">0</td>
            </tr> --}}
            <tr>
                <td class="align-right">TOTAL:</td>
                <td colspan="3">{{$total_energy + $total_pf_surcharge + $total_pfc_charge}}</td>
                <td class="align-right">{{$total_ait}}</td>
                <td class="align-right">{{$total_lp_surcharge}}</td>
                <td class="align-right">{{$total_sum}}</td>
            </tr>
        </table>

        @if(!empty($messages->MESSAGE1))
            <p class="note">{{ $messages->MESSAGE1 }}</p>
        @endif
    </div>

    <!-- NEW: General Manager footer TABLE -->
    <table class="gm-table">
        <tr>
            <td></td>
            <td></td>
            <td class="gm-center">
                <span>{{ $mainBill->HEAD_OF_AUTHORITY ?? '' }}</span><br>
                <span>{{ $mainBill->LOC_NAME ?? '' }}</span><br>
                <span>{{ $mainBill->LOC_CONTACT ?? '' }}</span><br>
                <span>E-mail: {{ $mainBill->EMAIL ?? '' }}</span>
            </td>
        </tr>
    </table>
</div>

