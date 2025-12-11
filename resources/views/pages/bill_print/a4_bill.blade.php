<style>
    .a4-page {
        font-family: 'Courier New', monospace;
        font-size: 12px;
        width: 230mm;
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
    .payment-table {
        margin-top: -1px;       /* ✅ seamless like one table */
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
                <col style="width:25%">
                <col style="width:25%">
                <col style="width:25%">
                <col style="width:25%">
            </colgroup>

            <tr>
                <td colspan="4" class="highlight-row">BILLING DETAILS</td>
            </tr>
            <tr class="highlight-row">
                <th colspan="2">CURRENT MONTH</th>
                <th colspan="2">ARREAR</th>
            </tr>
            <tr>
                <th class="align-left">CHARGE</th>
                <th>AMOUNT (TAKA)</th>
                <th class="align-left">OTHER CHARGES</th>
                <th>AMOUNT (TAKA)</th>
            </tr>
            <tr>
                <td class="align-left">ENERGY CHARGE 33 KV</td>
                <td>{{ $mainBill->ENG_CHA_33KV ?? 0 }}</td>
                <td class="align-left">Arr. Energy Charge</td>
                <td>{{ $arrears->PRIN_ARR ?? 0 }}</td>
            </tr>
            <tr>
                <td class="align-left">132 KV</td>
                <td>{{ $mainBill->ENG_CHA_132KV ?? 0 }}</td>
                <td class="align-left">ARR L.P.S</td>
                <td>{{ $arrears->LPS_ARR ?? 0 }}</td>
            </tr>
            <tr class="highlight">
                <td class="align-left">TOTAL BILLED AMOUNT</td>
                <td>{{ $mainBill->TOTALBILL ?? 0 }}</td>
                <td class="align-left">ARREAR TOTAL</td>
                <td>{{ $arrears->TOTAL_ARR ?? 0 }}</td>
            </tr>
        </table>

        <table class="payment-table">
            <colgroup>
                <col style="width:14%">
                <col style="width:14%">
                <col style="width:12%">
                <col style="width:12%">
                <col style="width:12%">
                <col style="width:12%">
                <col style="width:12%">
                <col style="width:12%">
            </colgroup>

            <tr>
                <td colspan="8" class="highlight-row">PAYMENT DETAILS</td>
            </tr>
            <tr>
                <td class="no-wrap">{{ $receipts->RCPT_DATE ?? '' }}</td>
                <td>{{ $receipts->ENERGY_CHRG ?? 0 }}</td>
                <td>{{ $receipts->PFC_AMT ?? 0 }}</td>
                <td>{{ $receipts->PFC_AMT1 ?? 0 }}</td>
                <td>{{ $receipts->VAT_AMT ?? 0 }}</td>
                <td>{{ $receipts->LPS_AMT ?? 0 }}</td>
                <td>{{ $receipts->TOTAL_REC ?? 0 }}</td>
                <td class="no-wrap">{{ $receipts->BILL_MONTH ?? '' }}</td>
            </tr>
        </table>

        @if(!empty($messages->MESSAGE1))
            <p class="note">{{ $messages->MESSAGE1 }}</p>
        @endif
    </div>
</div>

