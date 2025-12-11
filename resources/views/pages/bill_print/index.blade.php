@extends('layouts.app')
@section('title', 'Bill Print')

@section('content')
<!--begin::Validation Message-->
@include('include.validation-message')
<!--end::Validation Message-->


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