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
        <table>
            <tr>
                <td rowspan="2">UTILITY NAME</td>
                <td rowspan="2">{{ trim($mainBill->SCONSUMERNAME ?? '') }}</td>
                <td class="highlight-row">MONTH</td>
                <td class="highlight-row">BILL NO</td>
                <td class="highlight-row">CD</td>
                <td colspan="3" class="highlight-row">ISSUE DATE</td>
            </tr>
            <tr>
                <td>{{ $mainBill->BILL_CYCLE ?? '' }}</td>
                <td>{{ $mainBill->BILL_NO ?? '' }}</td>
                <td>{{ $mainBill->CD ?? '' }}</td>
                <td colspan="3">{{ $mainBill->ISSUE_DATE ?? '' }}</td>
            </tr>

            <tr>
                <td rowspan="4">MAILING ADDRESS</td>
                <td rowspan="4">
                    {{ $mainBill->SADDR1 ?? '' }}
                    {{ $mainBill->SADDR2 ?? '' }}
                    {{ $mainBill->SADDR3 ?? '' }},
                    {{ $mainBill->SCITY ?? '' }}
                </td>
                <td class="highlight-row">LOCATION (ISSUER)</td>
                <td colspan="2" class="highlight-row">BILL GROUP</td>
                <td colspan="3" class="highlight-row">LAST PAYMENT DATE</td>
            </tr>
            <tr>
                <td>{{ $mainBill->SLOCDESCR ?? '' }}</td>
                <td colspan="2">{{ $mainBill->BILL_GROUP ?? '' }}</td>
                <td colspan="3">{{ $mainBill->LAST_PMTN_DATE ?? '' }}</td>
            </tr>

            <tr class="highlight-row">
                <td>TARIFF</td>
                <td colspan="2">ACCOUNT NO</td>
                <td>CONSUMER NO</td>
                <td colspan="2">BILLING RATE (Tk./Kwh)</td>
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

            {{-- ENERGY SUMMARY --}}
            <tr>
                <td colspan="8" class="highlight-row">SUMMARY OF ENERGY CONSUMPTION (DETAIL AS ATTACHMENT)</td>
            </tr>
            <tr>
                <td>VOLTAGE LEVEL</td>
                <td colspan="3">ENERGY (KWH)</td>
                <td>VOLTAGE LEVEL</td>
                <td colspan="3">TOTAL ENERGY (KWH)</td>
            </tr>
            <tr>
                <td>33 KVL</td>
                <td colspan="3">{{ $mainBill->ENG_KWH_33 ?? $mainBill->TOTAL_KWH_33 ?? 0 }}</td>
                <td>132 KV</td>
                <td colspan="3">{{ $mainBill->ENG_KWH_132 ?? $mainBill->TOTAL_KWH_132 ?? 0 }}</td>
            </tr>

            {{-- BILLING DETAILS --}}
            <tr>
                <td colspan="8" class="highlight-row">BILLING DETAILS</td>
            </tr>
            <tr class="highlight-row">
                <th colspan="4">CURRENT MONTH</th>
                <th colspan="4">ARREAR</th>
            </tr>
            <tr>
                <td class="align-left">ENERGY CHARGE 33 KV</td>
                <td colspan="3">{{ $mainBill->ENG_CHA_33KV ?? 0 }}</td>
                <td class="align-left">Arr. Energy Charge</td>
                <td colspan="3">{{ $arrears->PRIN_ARR ?? 0 }}</td>
            </tr>
            <tr>
                <td class="align-left">132 KV</td>
                <td colspan="3">{{ $mainBill->ENG_CHA_132KV ?? 0 }}</td>
                <td class="align-left">ARR L.P.S</td>
                <td colspan="3">{{ $arrears->LPS_ARR ?? 0 }}</td>
            </tr>

            <tr class="highlight">
                <td class="align-left">TOTAL BILLED AMOUNT</td>
                <td colspan="3">{{ $mainBill->TOTALBILL ?? 0 }}</td>
                <td class="align-left">ARREAR TOTAL</td>
                <td colspan="3">{{ $arrears->TOTAL_ARR ?? 0 }}</td>
            </tr>

            {{-- PAYMENT DETAILS --}}
            <tr>
                <td colspan="8" class="highlight-row">PAYMENT DETAILS</td>
            </tr>
            <tr>
                <td>{{ $receipts->RCPT_DATE ?? '' }}</td>
                <td>{{ $receipts->ENERGY_CHRG ?? 0 }}</td>
                <td>{{ $receipts->PFC_AMT ?? 0 }}</td>
                <td>{{ $receipts->PFC_AMT1 ?? 0 }}</td>
                <td>{{ $receipts->VAT_AMT ?? 0 }}</td>
                <td>{{ $receipts->LPS_AMT ?? 0 }}</td>
                <td>{{ $receipts->TOTAL_REC ?? 0 }}</td>
                <td>{{ $receipts->BILL_MONTH ?? '' }}</td>
            </tr>
        </table>

        {{-- messages --}}
        @if(!empty($messages->MESSAGE1))
            <p>{{ $messages->MESSAGE1 }}</p>
        @endif
    </div>
</div>