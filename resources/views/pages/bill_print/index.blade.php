@extends('layouts.app')
@section('title', 'Bill Print')

@section('content')
<!--begin::Validation Message-->
@include('include.validation-message')
<!--end::Validation Message-->

{{-- <style>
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

    /* Header Section */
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

    .header-content {
        text-align: center;
        width: 100%;
    }

    .header-content h2 {
        margin: 0;
        font-size: 18px;
        font-weight: bold;
        text-decoration: underline;
    }

    .header-content h3 {
        margin: 3px 0;
        font-size: 14px;
        font-weight: bold;
    }

    .header-content p {
        margin: 1px 0;
        font-size: 12px;
    }

    /* Table Section */
    .table-container {
        width: 100%;
        overflow: hidden;
    }

    table {
        border-collapse: collapse;
        width: 100%;
        text-align: center;
        font-size: 11px;
    }

    table, th, td {
        border: 1px solid black;
    }

    th, td {
        padding: 4px 6px;
    }
    .no-wrap { 
        white-space: nowrap !important;
    }

    .highlight-row {
        background-color: #f08080;
        font-weight: bold;
        text-align: center;
    }
    .note{
        font-size: 11px;
    }

    /* Print */
    @media print {
        body {
            background: none !important;
        }

        .a4-page {
            width: auto;
            min-height: auto;
            padding: 10mm;
            box-shadow: none;
            margin: 0;
            page-break-after: always;
        }

        @page {
            size: A4 portrait;
            margin: 15mm;
        }

        /* hide buttons/filters on print */
        .card-header,
        .row.g-3.mb-3 {
            display: none !important;
        }
    }
</style> --}}
<section>
    <div class="card mb-3">
        <div class="card-header">
            <div class="row align-items-center">
                <div class="col-6">
                    <h6 class="mb-0">Bill Print Report</h6>
                </div>
            </div>
        </div>

        <div class="card-body">
            <div class="row g-3 mb-3 align-items-center">
                {{-- <form action="{{route('bill_print_search')}}" method="POST">
                    @csrf
                    <div class="col-md-2">
                        <select name="division" class="form-select basic-select2" id="division_id"
                            data-route="{{ route('get_users') }}">
                            <option value="">Select Division</option>
                            @foreach(divisions() as $division)
                            <option value="{{ $division['DIV_CODE'] }}">{{ $division['DIV_NAME'] }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <select name="user_id" class="form-select basic-select2" id="user_id">
                            <option value="">Select Customer</option>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <select name="month_id" class="form-select basic-select2" id="month_id">
                            <option value="">Select Month</option>
                            @foreach(billCycles() as $value)
                            <option value="{{ $value['BILL_CYCLE_CODE'] }}">{{ $value['BILL_MONTH'] }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2 d-flex align-items-center">
                        <button type="submit" class="btn btn-primary btn-sm w-100">
                            Submit
                        </button>
                    </div>
                </form> --}}

               
                <div class="col-md-2">
                    <select name="division" class="form-select basic-select2" id="division_id"
                        data-route="{{ route('get_users') }}">
                        <option value="">Select Division</option>
                        @foreach(divisions() as $division)
                        <option value="{{ $division['DIV_CODE'] }}">{{ $division['DIV_NAME'] }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <select name="user_id" class="form-select basic-select2" id="user_id">
                        <option value="">Select Customer</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <select name="month_id" class="form-select basic-select2" id="month_id">
                        <option value="">Select Month</option>
                        @foreach(billCycles() as $value)
                        <option value="{{ $value['BILL_CYCLE_CODE'] }}">{{ $value['BILL_MONTH'] }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2 d-flex align-items-center">
                    <button type="button" id="bill_print_report" class="btn btn-primary btn-sm w-100"
                        data-route="{{route('bill_print_search')}}">
                        Submit
                    </button>
                </div>
                <div class="col-md-2 d-flex align-items-center">
                    <button type="button" id="print_report_btn" class="btn btn-success btn-sm w-100 d-none">
                        Print
                    </button>
                </div>
            </div>

            <div id="report-container" class="report-box d-none mt-4"></div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script src="{{asset('assets/js/bill_print.js')}}"></script>

@endpush