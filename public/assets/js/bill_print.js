$(document).ready(function () {
    // Initialize Select2 properly
    function initSelect2() {
        $('#division_id').select2({
            width: '100%',
        });
    }

    initSelect2(); 
    // Show loading state in a select box
    function showLoading(selector) {
        $(selector).empty()
            .append('<option value="">Loading...</option>')
            .prop('disabled', true)
            .trigger('change');
    }

    // Hide loading and show default or no-data message
    function hideLoading(selector, defaultText, data) {
        $(selector).empty();

        if (data.length === 0) {
            $(selector)
                .append('<option selected disabled>No Data Available</option>')
                .prop('disabled', true)
                .trigger('change');
        } else {
            $(selector)
                .append('<option value="">' + defaultText + '</option>')
                .prop('disabled', false)
                .trigger('change');
        }
    }

    function checkFormCompletion() {
        const division = $('#division_id').val();
        const month = $('#month_id').val();
        
        const allSelected = division && month;

        if (allSelected) {
            $('#user_id').prop('disabled', false);
        } else {
            $('#user_id').prop('disabled', true);
        }
    }

    // Highlight clicked button
    $('.report-trigger').on('click', function () {
        $('.report-trigger').removeClass('active');
        $(this).addClass('active');
    });


    $('#division_id').on('change', function () {
        const divisionCode = $(this).val();
        let url = $(this).data('route');
        let csrfToken = $('meta[name="csrf-token"]').attr('content');

        showLoading('#user_id');

        $.ajax({
            url: url,
            type: 'GET',
            data: {
                div_code: divisionCode,
                _token: csrfToken
            },
            success: function (data) {
                
                hideLoading('#user_id', 'Select User', data);

                $.each(data, function (key, user) {
                    $('#user_id').append('<option value="' + user.CUSTOMER_NUM + '">' + user.CUSTOMER_NAME + '</option>');
                });

                $('#user_id').trigger('change');
            },
            error: function () {
                hideLoading('#user_id', 'Select User', []);
            }
        });
    });

    // Month Change
    $('#month_id').on('change', checkFormCompletion);

    // Trigger once on load in case values are already selected
    checkFormCompletion();


    
    $('#bill_print_report').on('click', function () {
        const billCycleCode = $('#month_id').val();
        const divisionCode = $('#division_id').val();
        const userId = $('#user_id').val();

        let csrfToken = $('meta[name="csrf-token"]').attr('content');
        let url = $(this).data('route');

        hideAllReports();

        $.ajax({
            url: url,
            type: 'POST',
            data: {
                _token: csrfToken,
                bill_cycle_code: billCycleCode,
                location_code: divisionCode,
                user: userId,
            },
            beforeSend: function () {
                $('#report-container')
                    .removeClass('d-none')
                    .html('<div class="text-center text-muted py-3">Loading Summary Report...</div>');
            },

            success: function (response) {
                console.log(response);
                $('#report-container')
                .removeClass('d-none')
                .html(response.html);

                // show print button after report is ready
                $('#print_report_btn').removeClass('d-none');

                // if (response.data && response.data.length > 0) {
                //     const row = response.data[0]; // only one office's summary
                //     const officeName = row.OFFICE_NAME ?? '';
                //     const circleName = row.CIRCLE_NAME ?? '';
                //     const raoName    = row.RAO_NAME ?? '';
                //     const curMonth   = row.CUR_MONTH_LABEL ?? '';
                //     const preMonth   = row.PRE_MONTH_LABEL ?? '';

                //     // mapping from field key → label
                //     const itemMapping = {
                //         "NO_OF_CUST": "Number of Consumers",
                //         "NO_OF_BILLED_CUST": "Number of Consumer Billed",
                //         "NET_IMPORT_KWH": "Net Energy Imported (Kwh)",
                //         "NET_GEN_KWH": "Net Energy Generated (Kwh)",
                //         "NET_IMPORT_KWH": "Total Energy Import (3+4) (Kwh)",
                //         "BILLED_UNIT": "Total Energy Sold to Consumer (Kwh)",
                //         "ENERGY_LOST": "Energy Lost (S+D+V)",
                //         "SYS_LOSS": "System Loss(%)",
                //         "NET_BILLED_AMT": "Net Billed Amount (Tk)",
                //         "TOTAL_LPS_BILLED_AMT": "Total LPS Billed Amount (Tk)",
                //         "GROSS_BILLED_AMT": "Gross Billed Amount (Tk)",
                //         "NET_COLL_AMT": "Net Collected Amount (Tk)",
                //         "TOTAL_LPS_COLL_AMT": "Total LPS Collected Amount (Tk)",
                //         "GROSS_COLL_AMT": "Total Gross Collected Amount (Tk)",
                //         "POSTPAID_NET_BILLED_AMT": "Net Post Paid Billed Amt",
                //         "PREPAID_NET_BILLED_AMT": "Net Pre Paid Billed Amt",
                //         "CB_RATIO": "CB Ratio %",
                //         "NET_AC_REC": "Net A/C Receivable (Tk)",
                //         "NET_AC_REC_LPS": "Net A/C Receivable LPS (Tk)",
                //         "EQ_MONTH": "Equivalent Month",
                //         "BILLING_RATE": "BPDB Billing Rate (Tk/Kwh)",
                //         "PFC": "PFC",
                //         "DCS_COLL": "DCS Collection (Principle) Tk",
                //         "PRE_COLL": "Pre-Paid Collection (Tk)",
                //         "TOTAL_ADJ_UNIT": "Total Adjusted Energy (Kwh)",
                //         "TOTAL_ADJ_AMOUNT": "Total Adjusted Billed Amount (Tk)",
                //         "SECURITY_DEPOSIT": "Security Deposit (Tk)"
                //     };

                //     // number formatter
                //     const formatNumber = (num) => {
                //         if (num === null || num === undefined || num === "") return "";
                //         let n = parseFloat(num);
                //         if (isNaN(n)) return num;
                //         return n.toLocaleString("en-US");
                //     };

                //     let html = `
                //     <div class="d-flex justify-content-start my-3">
                //         <button onclick="printTable()" class="btn btn-primary">Print Report</button>
                //     </div>
                //     <div id="printableArea">
                //         <div class="text-center my-4">
                //             <h3 class="fw-bold">Bangladesh Power Development Board</h3>
                //             <h5>MOD Summary for the month of ${curMonth}</h5>
                //         </div>

                //         <div class="row mb-3">
                //             <div class="col-8">
                //                 <h6 class="mb-1"><strong>Name of the Office :</strong> ${officeName}</h6>
                //                 <h6 class="mb-1"><strong>Name of the Circle :</strong> ${circleName}</h6>
                //                 <h6 class="mb-1"><strong>Name of the RAO :</strong> ${raoName}</h6>
                //             </div>
                //             <div class="col-4 text-end">
                //                 <h6><strong>COP</strong></h6>
                //                 <h6><strong>Form : 310/1</strong></h6>
                //             </div>
                //         </div>
                //         <div class="table-responsive">
                //             <table class="table table1 table-bordered text-center align-middle">
                //                 <thead class="table-secondary">
                //                     <tr class="align-middle">
                //                         <th>Sl.</th>
                //                         <th>Items</th>
                //                         <th>Current Month</th>
                //                         <th>Previous Month</th>
                //                     </tr>
                //                 </thead>
                //                 <tbody>`;

                //     let sl = 1;
                //     $.each(itemMapping, function (key, label) {
                //         let curVal = row[`CUR_${key}`] ?? '';
                //         let preVal = row[`PRE_${key}`] ?? '';

                //         html += `<tr>
                //             <td>${sl++}</td>
                //             <td>${label}</td>
                //             <td>${curVal}</td>
                //             <td>${preVal}</td>
                //         </tr>`;
                //     });

                //     html += `
                //                 </tbody>
                //             </table>
                //             <div class="mt-3">
                //                 <p class="text-dark">Certified that above data are true, correct &amp; based on records.</p>
                //             </div>
                //             <div class="mt-5">
                //                 <table class="w-100 text-dark">
                //                     <tr>
                //                         <td class="text-start" style="width: 33%;">Prepared By</td>
                //                         <td class="text-center" style="width: 33%;">Checked By</td>
                //                         <td class="text-end" style="width: 33%;">
                //                             (Signature and Seal)<br>
                //                             <strong>Head of the Office</strong>
                //                         </td>
                //                     </tr>
                //                 </table>
                //             </div>
                //         </div>
                //     </div>`;

                //     $('#report-container').html(html);

                // } else {
                //     $('#report-container').html('<div class="text-danger text-center py-3">No data found for this selection.</div>');
                // }
            },
            error: function () {
                $('#report-container').html('<div class="text-danger text-center py-3">Failed to load data. Please try again.</div>');
            }
        });
    }); 

    $('#print_report_btn').on('click', function () {
        window.print();
    });

    function hideAllReports() {
        $('.report-box').addClass('d-none').html('');
    }
});

function printTable() {
    const content = document.getElementById('printableArea').innerHTML;
    const myWindow = window.open('', '_blank', 'width=900,height=700');

    if (!myWindow) {
        alert('Popup blocked. Please allow popups for this site.');
        return;
    }

    myWindow.document.write('<html><head><title>Print Report</title>');
    myWindow.document.write('<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">');

    // Optional: Add print CSS
    myWindow.document.write(`
        <style>
            @media print {
                @page { size: A4; margin: 5mm; } /* portrait by default */
                .table1 table, .table1 th, .table1 td, .table2 table, .table2 th, .table2 td {
                    border: 1px solid #000 !important;
                    color: #000 !important;
                    font-size: 10px !important;
                    padding: 3px 1px !important;
                }
                h3 {
                    font-size: 1.3125rem !important;
                }
                h5 {
                    font-size: .875rem !important;
                    margin-bottom: .2rem;
                }
                h6 {
                    font-size: .875rem !important;
                    margin-bottom: .2rem;
                }
                .page-break {
                    page-break-before: always;
                }
            }
        </style>
    `);

    myWindow.document.write('</head><body>');
    myWindow.document.write(content);
    myWindow.document.write('</body></html>');

    myWindow.document.close();
    myWindow.focus();

    // Wait a bit before printing
    myWindow.onload = function () {
        myWindow.print();
        myWindow.onafterprint = () => {
            myWindow.close();
        };
    };
}



