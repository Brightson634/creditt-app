@extends('webmaster.partials.dashboard.main')
@section('title')
    {{ $page_title }}
@endsection
@section('css')
    <style>
        /* Cards styles */
        .card {
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            background-color: #f8f9fa;
        }

        .card-header {
            border-bottom: none;
            background-color: transparent;
        }

        .card-title {
            color: #333;
        }

        .card-body {
            padding: 20px;
        }
    </style>
@endsection
@section('content')
    <div class="page-heading ">
        <div class="az-dashboard-nav"
            style="background: linear-gradient(135deg, #f5f7fa 0%, #f8f9fa 100%); border-radius: 10px; padding: 15px 20px; margin-bottom: 20px; border-left: 5px solid #007bff; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);">
            <nav class="nav" style="flex: 1;">
                <a class="nav-link active d-flex align-items-center" data-toggle="tab" href="#dashboard"
                    style="color: #007bff; font-weight: 600; padding: 8px 15px; border-radius: 6px; margin-right: 10px; background-color: rgba(0, 123, 255, 0.1);"><i
                        class="fas fa-tachometer-alt mr-2"></i>Dashboard</a>
                <a class="nav-link d-flex align-items-center" data-toggle="tab" href="#accounts" role="tab"
                    aria-controls="accounts" aria-selected="false"
                    style="color: #495057; font-weight: 500; padding: 8px 15px; border-radius: 6px; margin-right: 10px; transition: all 0.3s ease;"><i
                        class="fas fa-university mr-2"></i>Accounts</a>
                <a class="nav-link d-flex align-items-center" data-toggle="tab" href="#savings" role="tab"
                    aria-controls="savings" aria-selected="false"
                    style="color: #495057; font-weight: 500; padding: 8px 15px; border-radius: 6px; margin-right: 10px; transition: all 0.3s ease;"><i
                        class="fas fa-piggy-bank mr-2"></i>Savings</a>
                <a class="nav-link d-flex align-items-center" data-toggle="tab"href="#loans" role="tab"
                    aria-controls="loans" aria-selected="false"
                    style="color: #495057; font-weight: 500; padding: 8px 15px; border-radius: 6px; margin-right: 10px; transition: all 0.3s ease;"><i
                        class="fas fa-file-contract mr-2"></i>Loans</a>
                <a class="nav-link d-flex align-items-center" data-toggle="tab" href="#repayments" role='tab'
                    aria-controls="repaymentschedule" aria-selected="false"
                    style="color: #495057; font-weight: 500; padding: 8px 15px; border-radius: 6px; margin-right: 10px; transition: all 0.3s ease;"><i
                        class="fas fa-cash-register mr-2"></i>Repayments</a>
                <a class="nav-link d-flex align-items-center" data-toggle="tab" href="#statements" role='tab'
                    aria-controls="statements" aria-selected="false"
                    style="color: #495057; font-weight: 500; padding: 8px 15px; border-radius: 6px; margin-right: 10px; transition: all 0.3s ease;"><i
                        class="fas fa-receipt mr-2"></i>Statements</a>
                <a class="nav-link d-flex align-items-center" data-toggle="tab" href="#information" role='tab'
                    aria-controls="information" aria-selected="false"
                    style="color: #495057; font-weight: 500; padding: 8px 15px; border-radius: 6px; margin-right: 10px; transition: all 0.3s ease;"><i
                        class="fas fa-info-circle mr-2"></i>Information</a>
                <a class="nav-link d-flex align-items-center" data-toggle="tab" href="#information2" role='tab'
                    aria-controls="information2" aria-selected="false"
                    style="color: #495057; font-weight: 500; padding: 8px 15px; border-radius: 6px; transition: all 0.3s ease;"><i
                        class="fas fa-id-card mr-2"></i>Member Profile</a>
            </nav>
            <a class="btn btn-primary btn-sm" href="{{ route('webmaster.member.create') }}"
                style="white-space: nowrap; box-shadow: 0 2px 6px rgba(0, 123, 255, 0.3);"><i
                    class="fas fa-user-plus mr-2"></i>New Member</a>
        </div>
    </div>
    <!-- Tab content -->
    <div class="tab-content" id="myTabContent">
        <!--dashboard  -->
        <div class="tab-pane fade show active" id="dashboard" role="tabpanel" aria-labelledby="dashboard-tab">
            <div class="az-content-body dashboard-six">
                <div class="row row-sm">
                    <div class="col-lg-6 mg-t-20 mg-lg-t-0">
                        <div class="card card-dashboard-balance">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-3 col-lg-3">
                                        <label class="az-content-label">Principal Loan Amount</label>
                                        <h2 style="font-size:23px">
                                            {!! isset($loandata->principal_amount) ? showAmount($loandata->principal_amount) : 0 !!}</h2>
                                        <div class="desc up">
                                            <i class="icon ion-md-stats"></i>
                                            <span><strong></strong></span>
                                        </div>
                                        <span id="compositeline">3,2,4,6,12,14,8,7,14,16,12,7,8,4,3,2,2,5,6,7</span>
                                    </div><!-- col -->
                                    <div class="col-3 col-lg-3">
                                        <label class="az-content-label">Total Loan Fees</label>
                                        <h2 style="font-size:23px">
                                            {!! isset($loandata->fees_total) ? showAmount($loandata->fees_total) : 0 !!}
                                        </h2>
                                        <div class="desc up">
                                            <i class="icon ion-md-stats"></i>
                                            <span><strong></strong></span>
                                        </div>
                                        <span id="compositeline2">3,2,4,6,12,14,8,7,14,16,12,7,8,4,3,2,2,5,6,7</span>
                                    </div><!-- col -->
                                    <div class="col-3 col-lg-3">
                                        <label class="az-content-label">Total Deposits</label>
                                        <h2 style="font-size:23px">
                                            {!! isset($savingdata->deposit_amount) ? showAmount($savingdata->deposit_amount) : 0 !!}
                                        </h2>
                                        <div class="desc up">
                                            <i class="icon ion-md-stats"></i>
                                            <span><strong></strong></span>
                                        </div>
                                        <span id="compositeline3">3,2,4,6,12,14,8,7,14,16,12,7,8,4,3,2,2,5,6,7</span>
                                    </div><!-- col -->
                                    <div class="col-3 col-lg-3">
                                        <label class="az-content-label">Total Savings</label>
                                        <h2 style="font-size:23px">
                                            {!! isset($savingdata->total_savings) ? showAmount($savingdata->total_savings) : 0 !!}</h2>
                                        <div class="desc up">
                                            <i class="icon ion-md-stats"></i>
                                            <span><strong></strong></span>
                                        </div>
                                        <span id="compositeline4">3,2,4,6,12,14,8,7,14,16,12,7,8,4,3,2,2,5,6,7</span>
                                    </div><!-- col -->

                                </div>
                            </div><!-- card-body -->

                        </div><!-- card -->
                    </div>
                    <div class="col-lg-6 mg-t-20 mg-lg-t-0">
                        <div class="card card-dashboard-balance">
                            <div class="card-body">
                                <i class="fab fa-cc-visa"></i>
                                <label class="az-content-label mg-b-0">Current Balance</label>
                                <h1 class="balance-amount">
                                    {!! isset($accountdata->current_balance) ? showAmount($accountdata->current_balance) : 0 !!}
                                </h1>
                                <label class="az-content-label mg-b-0">Available Balance</label>
                                <h1 class="balance-amount">
                                    {!! isset($accountdata->available_balance) ? showAmount($accountdata->available_balance) : 0 !!}
                                </h1>
                                <label class="az-content-label mg-b-2">Account Number</label>
                                <div class="account-number">
                                    <span>{{ $accountdata->accNumber }}</span>
                                </div><!-- account-number -->

                                <div class="d-sm-flex">
                                    <div>
                                        <label class="az-content-label">Account Holder</label>
                                        <h5 class="account-name">
                                            {{ ucwords(strtolower($member->fname . ' ' . $member->lname)) }}</h5>
                                    </div>
                                    <div class="mg-t-20 mg-sm-t-0 mg-sm-l-50">
                                        <label class="az-content-label">Account Type</label>
                                        <h5 class="account-name">{{ $accountdata->accType }}</h5>
                                    </div>
                                </div>
                            </div><!-- card-body -->
                            <div class="chart-wrapper">
                                <div id="flotChart2" class="flot-chart"></div>
                            </div><!-- chart-wrapper -->
                        </div><!-- card -->
                    </div>
                    <div class="col-lg-6 mg-t-20">
                        <div class="row row-sm">
                            <div class="col-sm-6 mg-t-20">
                                <div class="card card-dashboard-finance">
                                    <h6 class="card-title">Repayment Loan Amount</h6>
                                    <span class="peity-bar"
                                        data-peity='{ "fill": ["#00cccc"], "height": 27, "width": 70 }'>7,5,9,10,5,4,4,7,5,10,4,4</span>
                                    <h2>
                                        {!! isset($loandata->loan_amount) ? showAmount($loandata->loan_amount) : 0 !!}</h2>
                                </div>
                            </div><!-- col -->
                            <div class="col-sm-6 mg-t-20">
                                <div class="card card-dashboard-finance">
                                    <h6 class="card-title">Loan Interest Amount</h6>
                                    <span class="peity-bar"
                                        data-peity='{ "fill": ["#f10075"], "height": 27, "width": 70 }'>1,4,4,7,5,10,4,7,5,9,10,4</span>
                                    <h2>{!! isset($loandata->interest_amount) ? showAmount($loandata->interest_amount) : 0 !!}</h2>

                                </div>
                            </div><!-- col -->
                        </div><!-- row -->
                    </div>
                    <div class="col-lg-6 mg-t-20">
                        <div class="row row-sm">

                            <div class="col-sm-6 mg-t-20">
                                <div class="card card-dashboard-finance">
                                    <h6 class="card-title">Investment Amount</h6>
                                    <span class="peity-bar"
                                        data-peity='{ "fill": ["#00cccc"], "height": 27, "width": 70 }'>7,5,9,10,5,4,4,7,5,10,4,4</span>
                                    <h2>
                                        {!! isset($investmentdata->investment_amount) ? showAmount($investmentdata->investment_amount) : 0 !!}</h2>

                                </div>
                            </div><!-- col -->
                            <div class="col-sm-6 mg-t-20">
                                <div class="card card-dashboard-finance">
                                    <h6 class="card-title">Investment Interest Amount</h6>
                                    <span class="peity-bar"
                                        data-peity='{ "fill": ["#f10075"], "height": 27, "width": 70 }'>1,4,4,7,5,10,4,7,5,9,10,4</span>
                                    <h2>{!! isset($investmentdata->interest_amount) ? showAmount($investmentdata->interest_amount) : 0 !!}</h2>
                                </div>
                            </div><!-- col -->
                        </div><!-- row -->
                    </div>
                </div><!-- row -->
                <div class="row row-sm">
                    <div class="col-lg-12 mg-t-20">
                        <div class="row row-sm">
                            <div class="col-sm-3">
                                <div class="card card-dashboard-finance">
                                    <h6 class="card-title">Repaid Loan Amount</h6>
                                    <span class="peity-bar"
                                        data-peity='{ "fill": ["#560bd0"], "height": 27, "width": 70 }'>7,5,9,10,1,4,4,7,5,10,4,4</span>
                                    <h2> {!! isset($loandata->repaid_amount) ? showAmount($loandata->repaid_amount) : 0 !!}
                                    </h2>
                                    @php
                                        $collectedPercentage =
                                            $loandata->repaid_amount != 0
                                                ? round(($loandata->repaid_amount / $loandata->loan_amount) * 100, 2)
                                                : 0;
                                    @endphp
                                </div>
                            </div><!-- col -->
                            <div class="col-sm-3">
                                <div class="card card-dashboard-finance">
                                    <h6 class="card-title">Outstanding Loan Amount</h6>
                                    <span class="peity-bar"
                                        data-peity='{ "fill": ["#00cccc"], "height": 27, "width": 70 }'>7,5,9,10,5,4,4,7,5,10,4,4</span>
                                    <h2>
                                        {!! isset($loandata->loan_amount) ? showAmount($loandata->loan_amount - $loandata->repaid_amount) : 0 !!}<small></small></h2>
                                    @php
                                        $loanBalance = $loandata->loan_amount - $loandata->repaid_amount;
                                        $balancePercentage =
                                            $loanBalance != 0
                                                ? round(($loanBalance / $loandata->loan_amount) * 100, 2)
                                                : 100;
                                    @endphp
                                </div>
                            </div><!-- col -->
                            <div class="col-sm-3">
                                <div class="card card-dashboard-finance">
                                    <h6 class="card-title">Penalty Amount</h6>
                                    <span class="peity-bar"
                                        data-peity='{ "fill": ["#00cccc"], "height": 27, "width": 70 }'>7,5,9,10,5,4,4,7,5,10,4,4</span>
                                    <h2>
                                        {!! isset($loandata->penalty_amount) ? showAmount($loandata->penalty_amount) : 0 !!}</h2>
                                </div>
                            </div><!-- col -->
                            <div class="col-sm-3">
                                <div class="card card-dashboard-finance">
                                    <h6 class="card-title">Return On Investment Amount</h6>
                                    <span class="peity-bar"
                                        data-peity='{ "fill": ["#f10075"], "height": 27, "width": 70 }'>1,4,4,7,5,10,4,7,5,9,10,4</span>
                                    <h2>{!! isset($investmentdata->roi_amount) ? showAmount($investmentdata->roi_amount) : 0 !!}</h2>
                                </div>
                            </div><!-- col -->
                        </div><!-- row -->
                    </div>
                </div>
            </div><!-- az-content-body -->

            <div class="row mt-3">
                <div class="col-md-12">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <div class="card shadow-sm border-0">
                                <div class="card-header bg-light text-dark font-weight-bold">
                                    Account Balance Summary
                                </div>
                                <div class="card-body">
                                    <div id='accountStatus'></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="card shadow-sm border-0">
                                <div class="card-header bg-light text-dark font-weight-bold">
                                    Investment Summary
                                </div>
                                <div class="card-body">
                                    <div id='investmentSummary'></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="card shadow-sm border-0">
                                <div class="card-header bg-light text-dark font-weight-bold">
                                    Savings Summary
                                </div>
                                <div class="card-body">
                                    <div id='savingsSummary'></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-3">
                <div class="col-md-12">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="card shadow-sm border-0">
                                <div class="card-header bg-light text-dark font-weight-bold">
                                    Loan Summary
                                </div>
                                <div class="card-body">
                                    <div id='loanStatus'></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="card shadow-sm border-0">
                                <div class="card-header bg-light text-dark font-weight-bold">
                                    Loan Info
                                </div>
                                <div class="card-body">
                                    <div id='loanInfo'></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--accounts-->
        <div class="tab-pane fade" id="accounts" role="tabpanel" aria-labelledby="accounts-tab">
            <div class="row">
                <div class="col-xl-12">
                    @if ($accounts->count() > 0)
                        <div class="card shadow-sm border-0">
                            <div class="card-header bg-white border-bottom pt-4 pb-3">
                                <h6 class="card-title mb-0 text-dark font-weight-600">
                                    <i class="fas fa-university text-primary mr-2"></i>Saving Accounts
                                </h6>
                            </div>
                            <table class="table table-hover mb-0">
                                <thead class="bg-light">
                                    <tr class="border-top">
                                        <th class="border-0 text-muted font-weight-600 text-uppercase small">#</th>
                                        <th class="border-0 text-muted font-weight-600 text-uppercase small">Account No
                                        </th>
                                        <th class="border-0 text-muted font-weight-600 text-uppercase small text-right">
                                            Opening Balance</th>
                                        <th class="border-0 text-muted font-weight-600 text-uppercase small text-right">
                                            Current Balance</th>
                                        <th class="border-0 text-muted font-weight-600 text-uppercase small text-right">
                                            Available Balance</th>
                                        <th class="border-0 text-muted font-weight-600 text-uppercase small">Type</th>
                                        <th class="border-0 text-muted font-weight-600 text-uppercase small">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $i = 0; @endphp
                                    @forelse ($accounts as $row)
                                        @php  $i++;  @endphp
                                        <tr class="align-middle">
                                            <td class="border-bottom font-weight-500">{{ $i }}</td>
                                            <td class="border-bottom">
                                                <span class="text-dark font-weight-500">{{ $row->account_no }}</span>
                                            </td>
                                            <td class="border-bottom text-right">
                                                <span class="text-dark font-weight-600">{!! showAmount($row->opening_balance) !!}</span>
                                            </td>
                                            <td class="border-bottom text-right">
                                                <span class="text-success font-weight-600">{!! showAmount($row->current_balance) !!}</span>
                                            </td>
                                            <td class="border-bottom text-right">
                                                <span class="text-info font-weight-600">{!! showAmount($row->available_balance) !!}</span>
                                            </td>
                                            <td class="border-bottom">
                                                <span class="text-dark small">{{ $row->accounttype->name }}</span>
                                            </td>
                                            <td class="border-bottom">
                                                @if ($row->account_status == 1)
                                                    <span class="badge badge-success">ACTIVE</span>
                                                @else
                                                    <span class="badge badge-warning">INACTIVE</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center py-4 text-muted">
                                                <i class="fas fa-inbox mr-2"></i>No accounts found
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="d-flex flex-column align-items-center mt-5">
                            <img src="{{ asset('assets/uploads/defaults/nodata.png') }}" width="200">
                            <span class="mt-3">No Accounts</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        <!--savings-->
        <div class="tab-pane fade" id="savings" role="tabpanel" aria-labelledby="savings-tab">
            <div class="row">
                <div class="col-xl-12">
                    @if ($savings->count() > 0)
                        <div class="card shadow-sm border-0">
                            <div class="card-header bg-white border-bottom pt-4 pb-3">
                                <h6 class="card-title mb-0 text-dark font-weight-600">
                                    <i class="fas fa-piggy-bank text-primary mr-2"></i>Savings
                                </h6>
                            </div>
                            <table class="table table-hover mb-0">
                                <thead class="bg-light">
                                    <tr class="border-top">
                                        <th class="border-0 text-muted font-weight-600 text-uppercase small">#</th>
                                        <th class="border-0 text-muted font-weight-600 text-uppercase small">Account No
                                        </th>
                                        <th class="border-0 text-muted font-weight-600 text-uppercase small text-right">
                                            Deposit Amount</th>
                                        <th class="border-0 text-muted font-weight-600 text-uppercase small text-right">
                                            Previous Balance</th>
                                        <th class="border-0 text-muted font-weight-600 text-uppercase small text-right">
                                            Current Balance</th>
                                        <th class="border-0 text-muted font-weight-600 text-uppercase small">Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $i = 0; @endphp
                                    @forelse ($savings as $row)
                                        @php  $i++;  @endphp
                                        <tr class="align-middle">
                                            <td class="border-bottom font-weight-500">{{ $i }}</td>
                                            <td class="border-bottom">
                                                <span
                                                    class="text-dark font-weight-500">{{ optional($row->account)->account_no }}</span>
                                            </td>
                                            <td class="border-bottom text-right">
                                                <span class="text-success font-weight-600">{!! showAmount($row->deposit_amount) !!}</span>
                                            </td>
                                            <td class="border-bottom text-right">
                                                <span class="text-dark font-weight-600">{!! showAmount($row->previous_balance) !!}</span>
                                            </td>
                                            <td class="border-bottom text-right">
                                                <span class="text-info font-weight-600">{!! showAmount($row->current_balance) !!}</span>
                                            </td>
                                            <td class="border-bottom">
                                                <small class="text-muted">{{ formatDate($row->created_at) }}</small>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-4 text-muted">
                                                <i class="fas fa-inbox mr-2"></i>No savings found
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="d-flex flex-column align-items-center mt-5">
                            <img src="{{ asset('assets/uploads/defaults/nodata.png') }}" width="200">
                            <span class="mt-3">No Savings</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        <!--loans-->
        <div class="tab-pane fade" id="loans" role="tabpanel" aria-labelledby="loans-tab">
            <div class="row">
                <div class="col-xl-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-white border-bottom pt-4 pb-3">
                            <h6 class="card-title mb-0 text-dark font-weight-600">
                                <i class="fas fa-file-contract text-primary mr-2"></i>Loans
                            </h6>
                        </div>
                        <div class="card-body">
                            @if ($loans->count() > 0)
                                <table class="table table-hover mb-0">
                                    <thead class="bg-light">
                                        <tr class="border-top">
                                            <th class="border-0 text-muted font-weight-600 text-uppercase small"
                                                style="width: 5%">#</th>
                                            <th class="border-0 text-muted font-weight-600 text-uppercase small">Loan No
                                            </th>
                                            <th class="border-0 text-muted font-weight-600 text-uppercase small">Type</th>
                                            <th class="border-0 text-muted font-weight-600 text-uppercase small">Product
                                            </th>
                                            <th
                                                class="border-0 text-muted font-weight-600 text-uppercase small text-right">
                                                Principal</th>
                                            <th
                                                class="border-0 text-muted font-weight-600 text-uppercase small text-right">
                                                Repayment</th>
                                            <th
                                                class="border-0 text-muted font-weight-600 text-uppercase small text-right">
                                                Fees</th>
                                            <th class="border-0 text-muted font-weight-600 text-uppercase small">Status
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php $i = 0; @endphp
                                        @forelse ($loans as $row)
                                            @php  $i++;  @endphp
                                            <tr class="align-middle">
                                                <td class="border-bottom font-weight-500">{{ $i }}</td>
                                                <td class="border-bottom">
                                                    <span class="text-dark font-weight-500">{{ $row->loan_no }}</span>
                                                </td>
                                                <td class="border-bottom">
                                                    <span class="text-dark small">
                                                        @if ($row->loan_type == 'individual')
                                                            Individual
                                                        @else
                                                            Group
                                                        @endif
                                                    </span>
                                                </td>
                                                <td class="border-bottom">
                                                    <span
                                                        class="text-dark small">{{ optional(optional($row)->loanproduct)->name ?? 'N/A' }}</span>
                                                </td>
                                                <td class="border-bottom text-right">
                                                    <span class="text-dark font-weight-600">{!! showAmount($row->principal_amount) !!}</span>
                                                </td>
                                                <td class="border-bottom text-right">
                                                    <span class="text-info font-weight-600">{!! showAmount($row->repayment_amount) !!}</span>
                                                </td>
                                                <td class="border-bottom text-right">
                                                    <span
                                                        class="text-warning font-weight-600">{!! showAmount($row->fees_total) !!}</span>
                                                </td>
                                                <td class="border-bottom">
                                                    @if ($row->status == 0)
                                                        <span class="badge badge-warning">Submitted</span>
                                                    @elseif ($row->status == 1)
                                                        <span class="badge badge-info">Under Review</span>
                                                    @elseif ($row->status == 2)
                                                        <span class="badge badge-info">Reviewed</span>
                                                    @elseif ($row->status == 3)
                                                        <span class="badge badge-success">Approved</span>
                                                    @elseif ($row->status == 4)
                                                        <span class="badge badge-danger">Rejected</span>
                                                    @elseif ($row->status == 5)
                                                        <span class="badge badge-success">Disbursed</span>
                                                    @elseif ($row->status == 6)
                                                        <span class="badge badge-secondary">Canceled</span>
                                                    @elseif ($row->status == 9)
                                                        <span class="badge badge-warning">Waiting</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="8" class="text-center py-4 text-muted">
                                                    <i class="fas fa-inbox mr-2"></i>No loans found
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            @else
                                <div class="d-flex flex-column align-items-center mt-5">
                                    <img src="{{ asset('assets/uploads/defaults/nodata.png') }}" width="200">
                                    <span class="mt-3">No Loans</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--repayments-->
        <div class="tab-pane fade" id="repayments" role="tabpanel" aria-labelledby="repayments-tab">
            <div class="row">
                <div class="col-xl-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-white border-bottom pt-4 pb-3">
                            <h6 class="card-title mb-0 text-dark font-weight-600">
                                <i class="fas fa-cash-register text-primary mr-2"></i>Loan Payments
                            </h6>
                        </div>
                        <div class="card-body">
                            @if ($repayments->count() > 0)
                                <table class="table table-hover mb-0">
                                    <thead class="bg-light">
                                        <tr class="border-top">
                                            <th class="border-0 text-muted font-weight-600 text-uppercase small">Date</th>
                                            <th class="border-0 text-muted font-weight-600 text-uppercase small">Member
                                            </th>
                                            <th
                                                class="border-0 text-muted font-weight-600 text-uppercase small text-right">
                                                Loan Amount</th>
                                            <th
                                                class="border-0 text-muted font-weight-600 text-uppercase small text-right">
                                                Received</th>
                                            <th
                                                class="border-0 text-muted font-weight-600 text-uppercase small text-right">
                                                Balance</th>
                                            <th class="border-0 text-muted font-weight-600 text-uppercase small">Paid By
                                            </th>
                                            <th class="border-0 text-muted font-weight-600 text-uppercase small">Received
                                                By</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php $i = 0; @endphp
                                        @forelse ($repayments as $row)
                                            @php $i++; @endphp
                                            <tr class="align-middle">
                                                <td class="border-bottom">
                                                    <small class="text-muted">{{ dateFormat($row->date) }}</small>
                                                </td>
                                                <td class="border-bottom">
                                                    <span
                                                        class="text-dark font-weight-500">{{ $row->member->fname }}</span>
                                                </td>
                                                <td class="border-bottom text-right">
                                                    <span class="text-dark font-weight-600">{!! showAmount($row->loan_amount) !!}</span>
                                                </td>
                                                <td class="border-bottom text-right">
                                                    <span
                                                        class="text-success font-weight-600">{!! showAmount($row->repaid_amount) !!}</span>
                                                </td>
                                                <td class="border-bottom text-right">
                                                    <span class="text-info font-weight-600">{!! showAmount($row->balance_amount) !!}</span>
                                                </td>
                                                <td class="border-bottom">
                                                    <span class="text-dark small">{{ $row->paid_by }}</span>
                                                </td>
                                                <td class="border-bottom">
                                                    <span class="text-dark small">{{ $row->staff->fname }}</span>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center py-4 text-muted">
                                                    <i class="fas fa-inbox mr-2"></i>No repayments found
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            @else
                                <div class="d-flex flex-column align-items-center mt-5">
                                    <img src="{{ asset('assets/uploads/defaults/nodata.png') }}" width="200">
                                    <span class="mt-3">No Data</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--statements-->
        <div class="tab-pane fade" id="statements" role="tabpanel" aria-labelledby="statements-tab">
            <div class="row">
                <div class="col-xl-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-white border-bottom pt-4 pb-3">
                            <h6 class="card-title mb-0 text-dark font-weight-600">
                                <i class="fas fa-receipt text-primary mr-2"></i>Statements
                            </h6>
                        </div>
                        <div class="card-body">
                            @if ($statements->count() > 0)
                                <table class="table table-hover mb-0">
                                    <thead class="bg-light">
                                        <tr class="border-top">
                                            <th class="border-0 text-muted font-weight-600 text-uppercase small"
                                                style="width: 5%">#</th>
                                            <th class="border-0 text-muted font-weight-600 text-uppercase small">Detail
                                            </th>
                                            <th
                                                class="border-0 text-muted font-weight-600 text-uppercase small text-right">
                                                Amount</th>
                                            <th class="border-0 text-muted font-weight-600 text-uppercase small">Account No
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php $i = 0; @endphp
                                        @forelse ($statements as $row)
                                            @php  $i++;  @endphp
                                            <tr class="align-middle">
                                                <td class="border-bottom font-weight-500">{{ $i }}</td>
                                                <td class="border-bottom">
                                                    <span class="text-dark font-weight-500">{{ $row->detail }}</span>
                                                </td>
                                                <td class="border-bottom text-right">
                                                    @if ($row->status == 1)
                                                        <span class="text-success font-weight-600">+
                                                            {!! showAmount($row->amount) !!}</span>
                                                    @else
                                                        <span class="text-danger font-weight-600">-
                                                            {!! showAmount($row->amount) !!}</span>
                                                    @endif
                                                </td>
                                                <td class="border-bottom">
                                                    <span class="text-dark small">
                                                        @if ($row->account_id != null)
                                                            {{ optional($row->account)->account_no }}
                                                        @else
                                                            -
                                                        @endif
                                                    </span>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center py-4 text-muted">
                                                    <i class="fas fa-inbox mr-2"></i>No statements found
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            @else
                                <div class="d-flex flex-column align-items-center mt-5">
                                    <img src="{{ asset('assets/uploads/defaults/nodata.png') }}" width="200">
                                    <span class="mt-3">No Loans</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--information-->
        <div class="tab-pane fade" id="information" role="tabpanel" aria-labelledby="information-tab">
            <div class="row">
                <div class="col-xl-12">
                    <div class="tab-content">
                        <div class="tab-pane show active">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-sm-3 mb-2 mb-sm-0">
                                            <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist">
                                                <a class="nav-link active show mb-2" data-toggle="pill" href="#biodata"
                                                    role="tab"> <i class="far fa-file"></i> Group Details
                                                </a>
                                                <a class="nav-link mb-2" data-toggle="pill" href="#contacts"
                                                    role="tab"> <i class="fa fa-phone"></i> Phone Contacts
                                                </a>
                                                <a class="nav-link mb-2" data-toggle="pill" href="#emails"
                                                    role="tab"> <i class="far fa-envelope"></i> Email Address
                                                </a>
                                                @if ($member->member_type == 'individual')
                                                    <a class="nav-link mb-2" data-toggle="pill" href="#memberkycs"
                                                        role="tab"> <i class="far fa-user"></i> Individual Information
                                                    </a>
                                                @endif
                                                @if ($member->member_type == 'group')
                                                    <a class="nav-link mb-2" data-toggle="pill" href="#groupmembers"
                                                        role="tab"> <i class="fa fa-briefcase"></i> Group Signatories
                                                    </a>
                                                @endif
                                                <a class="nav-link mb-2" data-toggle="pill" href="#documents"
                                                    role="tab"> <i class="far fa-user"></i> Documents
                                                </a>
                                            </div>
                                        </div>
                                        <div class="col-sm-9">
                                            <div class="tab-content" id="v-pills-tabContent">

                                                <div class="tab-pane fade active show" id="biodata" role="tabpanel">

                                                    <h4 class="card-title mb-4">Information</h4>
                                                    <div class="row">
                                                        <input type="hidden" name="memberid" id="memberid"
                                                            class="form-control" value="{{ $member->id }}">
                                                        <div class="col-md-3">
                                                            <div class="text-center">
                                                                @if ($member->photo != null)
                                                                    <img alt="image" id="pp_preview"
                                                                        src="{{ asset('assets/uploads/members/' . $member->photo) }}"
                                                                        width="140" alt="photo" />
                                                                @else
                                                                    <img alt="image" id="pp_preview"
                                                                        src="{{ asset('assets/uploads/defaults/author.png') }}"
                                                                        width="140" class="avatar img-thumbnail"
                                                                        alt="avatar">
                                                                @endif
                                                                <div class="image-upload">
                                                                    <div class="thumb">
                                                                        <div class="upload-file">
                                                                            <input type="file" name="pphoto"
                                                                                class="form-control file-upload"
                                                                                id="pphoto">
                                                                            <label for="pphoto"
                                                                                class="btn btn-xs btn-theme">Change
                                                                                Photo</label>
                                                                            <span class="invalid-feedback"></span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-9">
                                                            <div class="card">
                                                                <div class="card-body">
                                                                    @if ($member->member_type == 'individual')
                                                                        <form action="#" method="POST"
                                                                            id="individual_form">
                                                                            @csrf
                                                                            <input type="hidden" name="id"
                                                                                class="form-control"
                                                                                value="{{ $member->id }}">
                                                                            <div class="row">
                                                                                <div class="col-md-4">
                                                                                    <div class="form-group">
                                                                                        <label for="fname">First
                                                                                            Name</label>
                                                                                        <input type="text"
                                                                                            name="fname" id="fname"
                                                                                            class="form-control"
                                                                                            value="{{ $member->fname }}">
                                                                                        <span
                                                                                            class="invalid-feedback"></span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-md-4">
                                                                                    <div class="form-group">
                                                                                        <label for="lname">Last
                                                                                            Name</label>
                                                                                        <input type="text"
                                                                                            name="lname" id="lname"
                                                                                            class="form-control"
                                                                                            value="{{ $member->lname }}">
                                                                                        <span
                                                                                            class="invalid-feedback"></span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-md-4">
                                                                                    <div class="form-group">
                                                                                        <label for="oname">Other
                                                                                            Name</label>
                                                                                        <input type="text"
                                                                                            name="oname" id="oname"
                                                                                            class="form-control"
                                                                                            value="{{ $member->oname }}">
                                                                                        <span
                                                                                            class="invalid-feedback"></span>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row">
                                                                                <div class="col-md-4">
                                                                                    <div class="form-group">
                                                                                        <label for="title"
                                                                                            class="form-label">Title</label>
                                                                                        <select class="form-control"
                                                                                            name="title" id="title">
                                                                                            <option
                                                                                                {{ $member->title == 'Mr' ? 'selected' : '' }}
                                                                                                value="Mr">Mr</option>
                                                                                            <option
                                                                                                {{ $member->title == 'Mrs' ? 'selected' : '' }}
                                                                                                value="Mrs">Mrs</option>
                                                                                            <option
                                                                                                {{ $member->title == 'Hon' ? 'selected' : '' }}
                                                                                                value="Hon">Hon</option>
                                                                                        </select>
                                                                                        <span
                                                                                            class="invalid-feedback"></span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-md-4">
                                                                                    <div class="form-group">
                                                                                        <label for="gender"
                                                                                            class="form-label">Gender</label>
                                                                                        <select class="form-control"
                                                                                            name="gender" id="gender">
                                                                                            <option
                                                                                                {{ $member->gender == 'Male' ? 'selected' : '' }}
                                                                                                value="Male">Male
                                                                                            </option>
                                                                                            <option
                                                                                                {{ $member->gender == 'Female' ? 'selected' : '' }}
                                                                                                value="Female">Female
                                                                                            </option>
                                                                                            <option
                                                                                                {{ $member->gender == 'Other' ? 'selected' : '' }}
                                                                                                value="Other">Others
                                                                                            </option>
                                                                                        </select>
                                                                                        <span
                                                                                            class="invalid-feedback"></span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-md-4">
                                                                                    <div class="form-group">
                                                                                        <label for="marital_status"
                                                                                            class="form-label">Marital
                                                                                            Status</label>
                                                                                        <select class="form-control"
                                                                                            name="marital_status"
                                                                                            id="marital_status">
                                                                                            <option
                                                                                                {{ $member->marital_status == 'N/A' ? 'selected' : '' }}
                                                                                                value="N/A">N/A</option>
                                                                                            <option
                                                                                                {{ $member->marital_status == 'Single' ? 'selected' : '' }}
                                                                                                value="Single">Single
                                                                                            </option>
                                                                                            <option
                                                                                                {{ $member->marital_status == 'Married' ? 'selected' : '' }}
                                                                                                value="Married">Married
                                                                                            </option>
                                                                                        </select>
                                                                                        <span
                                                                                            class="invalid-feedback"></span>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row">
                                                                                <div class="col-md-4">
                                                                                    <div class="form-group">
                                                                                        <label for="dob"
                                                                                            class="form-label">Date of
                                                                                            Birth</label>
                                                                                        <input type="text"
                                                                                            name="dob"
                                                                                            class="form-control"
                                                                                            data-provide="datepicker"
                                                                                            data-date-autoclose="true"
                                                                                            data-date-format="yyyy-mm-dd"
                                                                                            id="dob"
                                                                                            autocomplete="off"
                                                                                            value="{{ $member->dob }}">
                                                                                        <span
                                                                                            class="invalid-feedback"></span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-md-4">
                                                                                    <label for="disability"
                                                                                        class="form-label">Disability</label>
                                                                                    <div class="form-group">
                                                                                        <div
                                                                                            class="custom-control custom-radio custom-control-inline">
                                                                                            <input type="radio"
                                                                                                id="dno"
                                                                                                name="disability"
                                                                                                class="custom-control-input"
                                                                                                value="No"
                                                                                                @php echo $member->disability == 'No' ? 'checked' : '' @endphp>
                                                                                            <label
                                                                                                class="custom-control-label"
                                                                                                for="dno">NO</label>
                                                                                        </div>
                                                                                        <div
                                                                                            class="custom-control custom-radio custom-control-inline">
                                                                                            <input type="radio"
                                                                                                id="dyes"
                                                                                                name="disability"
                                                                                                class="custom-control-input"
                                                                                                value="Yes"
                                                                                                @php echo $member->disability == 'Yes' ? 'checked' : '' @endphp>
                                                                                            <label
                                                                                                class="custom-control-label"
                                                                                                for="dyes">YES</label>
                                                                                        </div>
                                                                                    </div>
                                                                                    <span class="invalid-feedback"></span>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row mt-2">
                                                                                <div class="col-md-12">
                                                                                    <button type="submit"
                                                                                        class="btn btn-block btn-theme"
                                                                                        id="btn_individual">Update
                                                                                        Information</button>
                                                                                </div>
                                                                            </div>
                                                                        </form>
                                                                    @endif
                                                                    @if ($member->member_type == 'group')
                                                                        <form action="#" method="POST"
                                                                            id="mgroup_form">
                                                                            @csrf
                                                                            <input type="hidden" name="id"
                                                                                class="form-control"
                                                                                value="{{ $member->id }}">
                                                                            <div class="row">
                                                                                <div class="col-md-12">
                                                                                    <div class="form-group">
                                                                                        <label for="group_name">Group
                                                                                            Name</label>
                                                                                        <input type="text"
                                                                                            name="group_name"
                                                                                            id="group_name"
                                                                                            class="form-control"
                                                                                            value="{{ $member->fname }}">
                                                                                        <span
                                                                                            class="invalid-feedback"></span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-md-12">
                                                                                    <div class="form-group">
                                                                                        <label
                                                                                            for="description">Description</label>
                                                                                        <textarea name="description" class="form-control" id="description" rows="3">{{ $member->description }}</textarea>
                                                                                        <span
                                                                                            class="invalid-feedback"></span>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row mt-2">
                                                                                <div class="col-md-12">
                                                                                    <button type="submit"
                                                                                        class="btn btn-block btn-theme"
                                                                                        id="btn_mgroup">Update
                                                                                        Information</button>
                                                                                </div>
                                                                            </div>
                                                                        </form>
                                                                    @endif


                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="tab-pane fade" id="contacts" role="tabpanel">
                                                    <div class="card shadow-lg">
                                                        <div class="card-body">
                                                            <div class="clearfix mb-3">
                                                                <div class="float-left">
                                                                    <h3 class="card-title">Contacts</h3>
                                                                </div>
                                                                <div class="float-right">
                                                                    <button type="button" class="btn btn-sm btn-theme"
                                                                        data-toggle="modal" data-target="#contactModel">
                                                                        <i class="fa fa-plus"></i> Add Contact
                                                                    </button>
                                                                    <div class="modal fade" id="contactModel"
                                                                        tabindex="-1" role="dialog"
                                                                        aria-labelledby="exampleModalCenterTitle"
                                                                        aria-hidden="true">
                                                                        <div class="modal-dialog modal-dialog-centered"
                                                                            role="document">
                                                                            <div class="modal-content">
                                                                                <div class="modal-body">
                                                                                    <h4 class="card-title mb-4">New Contact
                                                                                        Form</h4>
                                                                                    <form action="#" method="POST"
                                                                                        id="contact_form">
                                                                                        @csrf
                                                                                        <input type="hidden"
                                                                                            name="member_id"
                                                                                            class="form-control"
                                                                                            value="{{ $member->id }}">
                                                                                        <div class="form-group">
                                                                                            <label
                                                                                                for="telephone">Telephone</label>
                                                                                            <input type="text"
                                                                                                name="telephone"
                                                                                                id="telephone"
                                                                                                class="form-control">
                                                                                            <span
                                                                                                class="invalid-feedback"></span>
                                                                                        </div>
                                                                                        <div class="form-group">
                                                                                            <button type="button"
                                                                                                class="btn btn-sm btn-secondary"
                                                                                                data-dismiss="modal">Cancel</button>
                                                                                            <button type="submit"
                                                                                                class="btn btn-sm btn-theme"
                                                                                                id="btn_contact">Add
                                                                                                Contact</button>
                                                                                        </div>
                                                                                    </form>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            @if ($contacts->count() > 0)
                                                                <div class="table-responsive">
                                                                    <table class="table table-sm mb-0">
                                                                        <thead>
                                                                            <tr>
                                                                                <th>#</th>
                                                                                <th>Telephone</th>
                                                                                <th>Action</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            @php $i = 0; @endphp
                                                                            @foreach ($contacts as $row)
                                                                                @php $i++; @endphp
                                                                                <tr>
                                                                                    <th scope="row">{{ $i }}
                                                                                    </th>
                                                                                    <td>{{ $row->telephone }}</td>
                                                                                    <td>
                                                                                        <button type="button"
                                                                                            class="btn btn-xs btn-danger"
                                                                                            data-toggle="modal"
                                                                                            data-target="#deleteContactModel{{ $row->id }}">
                                                                                            <i
                                                                                                class="fa fa-trash"></i></button>
                                                                                        <div class="modal fade"
                                                                                            id="deleteContactModel{{ $row->id }}"
                                                                                            tabindex="-1" role="dialog"
                                                                                            aria-hidden="true">
                                                                                            <div class="modal-dialog modal-sm modal-dialog-centered"
                                                                                                role="document">
                                                                                                <div
                                                                                                    class="modal-content border-0">
                                                                                                    <div
                                                                                                        class="modal-body">
                                                                                                        <div class="alert alert-fwarning"
                                                                                                            role="alert">
                                                                                                            <i
                                                                                                                class="fa fa-exclamation-triangle d-block display-4 mt-2 mb-3 text-warning text-center"></i>
                                                                                                            <h3
                                                                                                                class="text-center">
                                                                                                                Delete
                                                                                                                Contact
                                                                                                                {{ $row->telephone }}?
                                                                                                            </h3>
                                                                                                            <form
                                                                                                                action="#"
                                                                                                                method="POST"
                                                                                                                class="delete_contact_form">
                                                                                                                @csrf
                                                                                                                <input
                                                                                                                    type="hidden"
                                                                                                                    name="id"
                                                                                                                    value="{{ $row->id }}">
                                                                                                                <div
                                                                                                                    class="form-group text-center mt-3">
                                                                                                                    <button
                                                                                                                        type="button"
                                                                                                                        class="btn btn-dark"
                                                                                                                        data-dismiss="modal">No,
                                                                                                                        Cancel</button>
                                                                                                                    <button
                                                                                                                        type="submit"
                                                                                                                        class="btn btn-danger delete_contact">Yes,
                                                                                                                        Delete</button>
                                                                                                                </div>
                                                                                                            </form>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </td>
                                                                                </tr>
                                                                            @endforeach
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            @else
                                                                <div class="d-flex flex-column align-items-center mt-5">
                                                                    <img src="{{ asset('assets/uploads/defaults/nodata.png') }}"
                                                                        width="200">
                                                                    <span class="mt-3">No Contacts</span>
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="tab-pane fade" id="emails" role="tabpanel">
                                                    <div class="card shadow-lg">
                                                        <div class="card-body">
                                                            <div class="clearfix mb-3">
                                                                <div class="float-left">
                                                                    <h3 class="card-title">Emails</h3>
                                                                </div>
                                                                <div class="float-right">
                                                                    <button type="button" class="btn btn-sm btn-theme"
                                                                        data-toggle="modal" data-target="#emailModel"> <i
                                                                            class="fa fa-plus"></i> Add Email
                                                                    </button>
                                                                    <div class="modal fade" id="emailModel"
                                                                        tabindex="-1" role="dialog"
                                                                        aria-labelledby="exampleModalCenterTitle"
                                                                        aria-hidden="true">
                                                                        <div class="modal-dialog modal-dialog-centered"
                                                                            role="document">
                                                                            <div class="modal-content">
                                                                                <div class="modal-body">
                                                                                    <h4 class="card-title mb-4">New Email
                                                                                        Form</h4>
                                                                                    <form action="#" method="POST"
                                                                                        id="memberemail_form">
                                                                                        @csrf
                                                                                        <input type="hidden"
                                                                                            name="member_id"
                                                                                            class="form-control"
                                                                                            value="{{ $member->id }}">
                                                                                        <div class="form-group">
                                                                                            <label
                                                                                                for="email">Email</label>
                                                                                            <input type="text"
                                                                                                name="email"
                                                                                                id="email"
                                                                                                class="form-control">
                                                                                            <span
                                                                                                class="invalid-feedback"></span>
                                                                                        </div>
                                                                                        <div class="form-group">
                                                                                            <button type="button"
                                                                                                class="btn btn-sm btn-secondary"
                                                                                                data-dismiss="modal">Cancel</button>
                                                                                            <button type="submit"
                                                                                                class="btn btn-sm btn-theme"
                                                                                                id="btn_memberemail">Add
                                                                                                Email</button>
                                                                                        </div>
                                                                                    </form>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            @if ($emails->count() > 0)
                                                                <div class="table-responsive">
                                                                    <table class="table table-sm mb-0">
                                                                        <thead>
                                                                            <tr>
                                                                                <th>#</th>
                                                                                <th>Telephone</th>
                                                                                <th>Action</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            @php $i = 0; @endphp
                                                                            @foreach ($emails as $row)
                                                                                @php $i++; @endphp
                                                                                <tr>
                                                                                    <th scope="row">{{ $i }}
                                                                                    </th>
                                                                                    <td>{{ $row->email }}</td>
                                                                                    <td>
                                                                                        <button type="button"
                                                                                            class="btn btn-xs btn-danger"
                                                                                            data-toggle="modal"
                                                                                            data-target="#deleteEmailModel{{ $row->id }}">
                                                                                            <i
                                                                                                class="fa fa-trash"></i></button>
                                                                                        <div class="modal fade"
                                                                                            id="deleteEmailModel{{ $row->id }}"
                                                                                            tabindex="-1" role="dialog"
                                                                                            aria-hidden="true">
                                                                                            <div class="modal-dialog modal-sm modal-dialog-centered"
                                                                                                role="document">
                                                                                                <div
                                                                                                    class="modal-content border-0">
                                                                                                    <div
                                                                                                        class="modal-body">
                                                                                                        <div class="alert alert-fwarning"
                                                                                                            role="alert">
                                                                                                            <i
                                                                                                                class="fa fa-exclamation-triangle d-block display-4 mt-2 mb-3 text-warning text-center"></i>
                                                                                                            <h3
                                                                                                                class="text-center">
                                                                                                                Delete Email
                                                                                                                {{ $row->email }}?
                                                                                                            </h3>
                                                                                                            <form
                                                                                                                action="#"
                                                                                                                method="POST"
                                                                                                                class="delete_memberemail_form">
                                                                                                                @csrf
                                                                                                                <input
                                                                                                                    type="hidden"
                                                                                                                    name="id"
                                                                                                                    value="{{ $row->id }}">
                                                                                                                <div
                                                                                                                    class="form-group text-center mt-3">
                                                                                                                    <button
                                                                                                                        type="button"
                                                                                                                        class="btn btn-dark"
                                                                                                                        data-dismiss="modal">No,
                                                                                                                        Cancel</button>
                                                                                                                    <button
                                                                                                                        type="submit"
                                                                                                                        class="btn btn-danger delete_memberemail">Yes,
                                                                                                                        Delete</button>
                                                                                                                </div>
                                                                                                            </form>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </td>
                                                                                </tr>
                                                                            @endforeach
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            @else
                                                                <div class="d-flex flex-column align-items-center mt-5">
                                                                    <img src="{{ asset('assets/uploads/defaults/nodata.png') }}"
                                                                        width="200">
                                                                    <span class="mt-3">No Emails</span>
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>

                                                @if ($member->member_type == 'individual')
                                                    <div class="tab-pane fade" id="memberkycs" role="tabpanel">
                                                        <div class="card shadow-lg">
                                                            <div class="card-body">
                                                                <div class="clearfix mb-3">
                                                                    <div class="float-left">
                                                                        <h3 class="card-title">Member Biodata</h3>
                                                                    </div>
                                                                </div>
                                                                <form action="#" method="POST" id="biodata_form">
                                                                    @csrf
                                                                    <input type="hidden" name="id"
                                                                        class="form-control" value="{{ $member->id }}">
                                                                    <div class="row">
                                                                        <div class="col-md-4">
                                                                            <div class="form-group">
                                                                                <label for="nin"
                                                                                    class="form-label">NIN Number</label>
                                                                                <input type="text" name="nin"
                                                                                    id="nin" class="form-control"
                                                                                    value="{{ $member->nin }}">
                                                                                <span class="invalid-feedback"></span>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-4">
                                                                            <div class="form-group">
                                                                                <label for="no_of_children"
                                                                                    class="form-label">Number of
                                                                                    children</label>
                                                                                <input type="text"
                                                                                    name="no_of_children"
                                                                                    id="no_of_children"
                                                                                    class="form-control"
                                                                                    value="{{ $member->no_of_children }}">
                                                                                <span class="invalid-feedback"></span>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-4">
                                                                            <div class="form-group">
                                                                                <label for="no_of_dependant"
                                                                                    class="form-label">Number of
                                                                                    dependants</label>
                                                                                <input type="text"
                                                                                    name="no_of_dependant"
                                                                                    id="no_of_dependant"
                                                                                    class="form-control"
                                                                                    value="{{ $member->no_of_dependant }}">
                                                                                <span class="invalid-feedback"></span>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-md-4">
                                                                            <div class="form-group">
                                                                                <label for="crbcard_no"
                                                                                    class="form-label">CRB Card No</label>
                                                                                <input type="text" name="crbcard_no"
                                                                                    id="crbcard_no" class="form-control"
                                                                                    value="{{ $member->crbcard_no }}">
                                                                                <span class="invalid-feedback"></span>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-4">
                                                                            <div class="form-group">
                                                                                <label for="occupation"
                                                                                    class="form-label">Occupation</label>
                                                                                <input type="text" name="occupation"
                                                                                    id="occupation" class="form-control"
                                                                                    value="{{ $member->occupation }}">
                                                                                <span class="invalid-feedback"></span>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row mt-2">
                                                                        <div class="col-md-12">
                                                                            <button type="submit"
                                                                                class="btn btn-block btn-theme"
                                                                                id="btn_biodata">Update Data</button>
                                                                        </div>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif

                                                @if ($member->member_type == 'group')
                                                    <div class="tab-pane fade" id="groupmembers" role="tabpanel">
                                                        <div class="card">
                                                            <div class="card-body">
                                                                <div class="clearfix mb-3">
                                                                    <div class="float-left">
                                                                        <h3 class="card-title">Group Members</h3>
                                                                    </div>
                                                                    <div class="float-right">
                                                                        <button type="button"
                                                                            class="btn btn-sm btn-theme"
                                                                            data-toggle="modal"
                                                                            data-target="#groupMemberModel"> <i
                                                                                class="fa fa-plus"></i> Add Member
                                                                        </button>
                                                                        <div class="modal fade" id="groupMemberModel"
                                                                            tabindex="-1" role="dialog"
                                                                            aria-labelledby="exampleModalCenterTitle"
                                                                            aria-hidden="true">
                                                                            <div class="modal-dialog modal-lg modal-dialog-centered"
                                                                                role="document">
                                                                                <div class="modal-content">
                                                                                    <div class="modal-body">
                                                                                        <h4 class="card-title mb-4">New
                                                                                            Member Form</h4>
                                                                                        <form action="#"
                                                                                            method="POST"
                                                                                            id="gmember_form">
                                                                                            @csrf
                                                                                            <input type="hidden"
                                                                                                name="member_id"
                                                                                                class="form-control"
                                                                                                value="{{ $member->id }}">
                                                                                            <input type="hidden"
                                                                                                name="member_no"
                                                                                                class="form-control"
                                                                                                value="{{ $member->member_no }}">
                                                                                            <div class="row">
                                                                                                <div class="col-md-6">
                                                                                                    <div
                                                                                                        class="form-group">
                                                                                                        <label
                                                                                                            for="gname">Names</label>
                                                                                                        <input
                                                                                                            type="text"
                                                                                                            name="gname"
                                                                                                            id="gname"
                                                                                                            class="form-control">
                                                                                                        <span
                                                                                                            class="invalid-feedback"></span>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="col-md-6">
                                                                                                    <div
                                                                                                        class="form-group">
                                                                                                        <label
                                                                                                            for="gdesignation">Designation</label>
                                                                                                        <input
                                                                                                            type="text"
                                                                                                            name="gdesignation"
                                                                                                            id="gdesignation"
                                                                                                            class="form-control">
                                                                                                        <span
                                                                                                            class="invalid-feedback"></span>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="row">
                                                                                                <div class="col-md-6">
                                                                                                    <div
                                                                                                        class="form-group">
                                                                                                        <label
                                                                                                            for="gtelephone">Telephone</label>
                                                                                                        <input
                                                                                                            type="text"
                                                                                                            name="gtelephone"
                                                                                                            id="gtelephone"
                                                                                                            class="form-control">
                                                                                                        <span
                                                                                                            class="invalid-feedback"></span>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="col-md-6">
                                                                                                    <div
                                                                                                        class="form-group">
                                                                                                        <label
                                                                                                            for="gemail">Email</label>
                                                                                                        <input
                                                                                                            type="email"
                                                                                                            name="gemail"
                                                                                                            id="gemail"
                                                                                                            class="form-control">
                                                                                                        <span
                                                                                                            class="invalid-feedback"></span>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="row">
                                                                                                <div class="col-md-6">
                                                                                                    <div
                                                                                                        class="form-group">
                                                                                                        <label
                                                                                                            for="gaddress">Address</label>
                                                                                                        <textarea name="gaddress" class="form-control" id="gaddress" rows="2"></textarea>
                                                                                                        <span
                                                                                                            class="invalid-feedback"></span>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="col-md-6">
                                                                                                    <div
                                                                                                        class="form-group">
                                                                                                        <label
                                                                                                            for="gphoto">Photo</label>
                                                                                                        <div
                                                                                                            class="image-upload image-uploadx">
                                                                                                            <div
                                                                                                                class="thumb thumbx">
                                                                                                                <img alt="image"
                                                                                                                    class="mr-3"
                                                                                                                    id="gpreview"
                                                                                                                    src="{{ asset('assets/uploads/defaults/author.png') }}"
                                                                                                                    width="60">
                                                                                                                <div
                                                                                                                    class="upload-file">
                                                                                                                    <input
                                                                                                                        type="file"
                                                                                                                        name="gphoto"
                                                                                                                        class="form-control file-upload"
                                                                                                                        id="gphoto">
                                                                                                                    <label
                                                                                                                        for="gphoto"
                                                                                                                        class="btn bg-secondary">upload
                                                                                                                        photo
                                                                                                                    </label>
                                                                                                                    <span
                                                                                                                        class="invalid-feedback"></span>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>

                                                                                            <div class="form-group">
                                                                                                <button type="button"
                                                                                                    class="btn btn-sm btn-secondary"
                                                                                                    data-dismiss="modal">Cancel</button>
                                                                                                <button type="submit"
                                                                                                    class="btn btn-sm btn-theme"
                                                                                                    id="btn_gmember">Add
                                                                                                    Member</button>
                                                                                            </div>
                                                                                        </form>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                @if ($groupmembers->count() > 0)
                                                                    <div class="row">
                                                                        <div class="col-md-11 mx-auto">
                                                                            <div class="row">
                                                                                @foreach ($groupmembers as $row)
                                                                                    <div class="col-md-4">
                                                                                        <div class="card shadow-lg">
                                                                                            <img class="card-img-top img-fluid"
                                                                                                src="{{ asset('assets/uploads/members/' . $row->photo) }}"
                                                                                                alt="Card image cap">
                                                                                            <div class="card-body">
                                                                                                <h5 class="card-title">
                                                                                                    {{ $row->name }}
                                                                                                </h5>
                                                                                                <button type="button"
                                                                                                    class="btn btn-xs btn-theme"
                                                                                                    data-toggle="modal"
                                                                                                    data-target="#editgroupMemberModel{{ $row->id }}">
                                                                                                    <i
                                                                                                        class="far fa-edit"></i>
                                                                                                    Edit</button>
                                                                                                <button type="button"
                                                                                                    class="btn btn-xs btn-danger"
                                                                                                    data-toggle="modal"
                                                                                                    data-target="#deletegroupMemberModel{{ $row->id }}">
                                                                                                    <i
                                                                                                        class="fa fa-trash"></i>
                                                                                                    Delete</button>
                                                                                                <div class="modal fade"
                                                                                                    id="deletegroupMemberModel{{ $row->id }}"
                                                                                                    tabindex="-1"
                                                                                                    role="dialog"
                                                                                                    aria-hidden="true">
                                                                                                    <div class="modal-dialog modal-sm modal-dialog-centered"
                                                                                                        role="document">
                                                                                                        <div
                                                                                                            class="modal-content border-0">
                                                                                                            <div
                                                                                                                class="modal-body">
                                                                                                                <div class="alert alert-fwarning"
                                                                                                                    role="alert">
                                                                                                                    <i
                                                                                                                        class="fa fa-exclamation-triangle d-block display-4 mt-2 mb-3 text-warning text-center"></i>
                                                                                                                    <h3
                                                                                                                        class="text-center">
                                                                                                                        Delete
                                                                                                                        Member
                                                                                                                        {{ $row->name }}?
                                                                                                                    </h3>
                                                                                                                    <form
                                                                                                                        action="#"
                                                                                                                        method="POST"
                                                                                                                        class="delete_gmember_form">
                                                                                                                        @csrf
                                                                                                                        <input
                                                                                                                            type="hidden"
                                                                                                                            name="id"
                                                                                                                            value="{{ $row->id }}">
                                                                                                                        <div
                                                                                                                            class="form-group text-center mt-3">
                                                                                                                            <button
                                                                                                                                type="button"
                                                                                                                                class="btn btn-dark"
                                                                                                                                data-dismiss="modal">No,
                                                                                                                                Cancel</button>
                                                                                                                            <button
                                                                                                                                type="submit"
                                                                                                                                class="btn btn-danger delete_gmember">Yes,
                                                                                                                                Delete</button>
                                                                                                                        </div>
                                                                                                                    </form>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>


                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                @endforeach
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                @else
                                                                    <div
                                                                        class="d-flex flex-column align-items-center mt-5">
                                                                        <img src="{{ asset('assets/uploads/defaults/nodata.png') }}"
                                                                            width="200">
                                                                        <span class="mt-3">No Members</span>
                                                                    </div>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif

                                                <div class="tab-pane fade" id="documents" role="tabpanel">
                                                    <div class="card shadow-lg">
                                                        <div class="card-body">
                                                            <div class="clearfix mb-3">
                                                                <div class="float-left">
                                                                    <h3 class="card-title">Document</h3>
                                                                </div>
                                                                <div class="float-right">
                                                                    <button type="button" class="btn btn-sm btn-theme"
                                                                        data-toggle="modal"
                                                                        data-target="#documentModel">
                                                                        <i class="fa fa-plus"></i> Add Document
                                                                    </button>
                                                                    <div class="modal fade" id="documentModel"
                                                                        tabindex="-1" role="dialog"
                                                                        aria-labelledby="exampleModalCenterTitle"
                                                                        aria-hidden="true">
                                                                        <div class="modal-dialog modal-dialog-centered"
                                                                            role="document">
                                                                            <div class="modal-content">
                                                                                <div class="modal-body">
                                                                                    <h4 class="card-title mb-4">Add Member
                                                                                        Document</h4>
                                                                                    <form action="#" method="POST"
                                                                                        id="memberdocument_form">
                                                                                        @csrf
                                                                                        <input type="hidden"
                                                                                            name="member_id"
                                                                                            class="form-control"
                                                                                            value="{{ $member->id }}">
                                                                                        <input type="hidden"
                                                                                            name="member_no"
                                                                                            class="form-control"
                                                                                            value="{{ $member->member_no }}">
                                                                                        <div class="form-group">
                                                                                            <label
                                                                                                for="file_name">Document
                                                                                                Name</label>
                                                                                            <input type="text"
                                                                                                name="file_name"
                                                                                                id="file_name"
                                                                                                class="form-control"
                                                                                                autocomplete="off">
                                                                                            <span
                                                                                                class="invalid-feedback"></span>
                                                                                        </div>
                                                                                        <div class="form-group">
                                                                                            <label for="file">Upload
                                                                                                file</label>
                                                                                            <input type="file"
                                                                                                name="file"
                                                                                                id="file"
                                                                                                class="form-control">
                                                                                            <span
                                                                                                class="invalid-feedback"></span>
                                                                                        </div>
                                                                                        <div class="form-group mt-3">
                                                                                            <button type="button"
                                                                                                class="btn btn-sm btn-secondary"
                                                                                                data-dismiss="modal">Cancel</button>
                                                                                            <button type="submit"
                                                                                                class="btn btn-sm btn-theme"
                                                                                                id="btn_memberdocument">Upload
                                                                                                Document</button>
                                                                                        </div>
                                                                                    </form>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            @if ($documents->count() > 0)
                                                                <div class="table-responsive">
                                                                    <table class="table table-sm mb-0">
                                                                        <thead>
                                                                            <tr>
                                                                                <th>#</th>
                                                                                <th>File Name</th>
                                                                                <th>File Type</th>
                                                                                <th>Action</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            @php $i = 0; @endphp
                                                                            @foreach ($documents as $row)
                                                                                @php $i++; @endphp
                                                                                <tr>
                                                                                    <th scope="row">
                                                                                        {{ $i }}</th>
                                                                                    <td><a href="{{ asset('assets/uploads/members/' . $row->file) }}"
                                                                                            target="_blank">{{ $row->file_name }}</a>
                                                                                    </td>
                                                                                    <td>{{ $row->file_type }}</td>
                                                                                    <td>
                                                                                        <button type="button"
                                                                                            class="btn btn-xs btn-danger"
                                                                                            data-toggle="modal"
                                                                                            data-target="#deleteDocumentModel{{ $row->id }}">
                                                                                            <i
                                                                                                class="fa fa-trash"></i></button>
                                                                                        <div class="modal fade"
                                                                                            id="deleteDocumentModel{{ $row->id }}"
                                                                                            tabindex="-1"
                                                                                            role="dialog"
                                                                                            aria-hidden="true">
                                                                                            <div class="modal-dialog modal-sm modal-dialog-centered"
                                                                                                role="document">
                                                                                                <div
                                                                                                    class="modal-content border-0">
                                                                                                    <div
                                                                                                        class="modal-body">
                                                                                                        <div class="alert alert-fwarning"
                                                                                                            role="alert">
                                                                                                            <i
                                                                                                                class="fa fa-exclamation-triangle d-block display-4 mt-2 mb-3 text-warning text-center"></i>
                                                                                                            <h3
                                                                                                                class="text-center">
                                                                                                                Delete
                                                                                                                Document
                                                                                                                {{ $row->file_name }}?
                                                                                                            </h3>
                                                                                                            <form
                                                                                                                action="#"
                                                                                                                method="POST"
                                                                                                                class="delete_memberdocument_form">
                                                                                                                @csrf
                                                                                                                <input
                                                                                                                    type="hidden"
                                                                                                                    name="id"
                                                                                                                    value="{{ $row->id }}">
                                                                                                                <div
                                                                                                                    class="form-group text-center mt-3">
                                                                                                                    <button
                                                                                                                        type="button"
                                                                                                                        class="btn btn-dark"
                                                                                                                        data-dismiss="modal">No,
                                                                                                                        Cancel</button>
                                                                                                                    <button
                                                                                                                        type="submit"
                                                                                                                        class="btn btn-danger delete_memberdocument">Yes,
                                                                                                                        Delete</button>
                                                                                                                </div>
                                                                                                            </form>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </td>
                                                                                </tr>
                                                                            @endforeach
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            @else
                                                                <div class="d-flex flex-column align-items-center mt-5">
                                                                    <img src="{{ asset('assets/uploads/defaults/nodata.png') }}"
                                                                        width="200">
                                                                    <span class="mt-3">No Documents</span>
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="tab-pane fade" id="information2" role="tabpanel" aria-labelledby="information-tab">
            <div class="row">
                <div class="col-xl-12">
                    @if ($member->member_type == 'individual')
                        <div class="az-content az-content-profile">
                            <div class="container mn-ht-100p">
                                <div class="az-content-left az-content-left-profile">
                                    <div id="updatePhoto" class="modal">
                                        <div class="modal-dialog modal-sm" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h6 class="modal-title">Notice</h6>
                                                    <button type="button" class="close" data-dismiss="modal"
                                                        aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="image-upload">
                                                        <div class="thumb">
                                                            <div class="upload-file">
                                                                <input type="file" name="pphoto2"
                                                                    class="form-control file-upload" id="pphoto2">
                                                                <label for="pphoto2"
                                                                    class="btn btn-xs btn-theme">Change
                                                                    Photo</label>
                                                                <span class="invalid-feedback"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer justify-content-center">
                                                    {{-- <button type="button" class="btn btn-indigo">Save changes</button>
                                              <button type="button" class="btn btn-outline-light" data-dismiss="modal">Close</button> --}}
                                                </div>
                                            </div>
                                        </div><!-- modal-dialog -->
                                    </div><!-- modal -->

                                    <div class="az-profile-overview">
                                        <div class="az-img-user">
                                            @if ($member->photo != null)
                                                <img alt="image" id="pp_preview2"
                                                    src="{{ asset('assets/uploads/members/' . $member->photo) }}"
                                                    width="140" alt="photo" />
                                            @else
                                                <img alt="image" id="pp_preview2"
                                                    src="{{ asset('assets/uploads/defaults/author.png') }}"
                                                    width="140" class="avatar img-thumbnail" alt="avatar">
                                            @endif
                                        </div><!-- az-img-user -->
                                        <div class="d-flex justify-content-between mg-b-20">
                                            <div>
                                                <h5 class="az-profile-name">{{ $member->lname . ' ' . $member->fname }}
                                                </h5>
                                                {{-- <p class="az-profile-name-text">UI/UX Designer</p> --}}
                                            </div>
                                            <div class="btn-icon-list">
                                                <button class="btn btn-indigo btn-icon" title='Change Member Photo'
                                                    id='update_member_photo'><i class="typcn typcn-edit"></i></button>
                                                {{-- <button class="btn btn-primary btn-icon"><i
                                                        class="typcn typcn-message"></i></button> --}}
                                            </div>
                                        </div>

                                        <div class="az-profile-bio">
                                            {{-- Genius, Compiler, Powerful Multitasker, Fantasy Fruit Loop, Replacement
                                            President of
                                            a Major
                                            Soft Drink Manufacturer. <a href="">More</a> --}}
                                        </div><!-- az-profile-bio -->

                                        <hr class="mg-y-30">

                                        {{-- <label class="az-content-label tx-13 mg-b-20">Websites &amp; Social
                                            Channel</label>
                                        <div class="az-profile-social-list">
                                            <div class="media">
                                                <div class="media-icon"><i class="icon ion-logo-github"></i></div>
                                                <div class="media-body">
                                                    <span>Github</span>
                                                    <a href="">github.com/sophia.white</a>
                                                </div>
                                            </div><!-- media -->
                                            <div class="media">
                                                <div class="media-icon"><i class="icon ion-logo-twitter"></i></div>
                                                <div class="media-body">
                                                    <span>Twitter</span>
                                                    <a href="">twitter.com/sophia.me</a>
                                                </div>
                                            </div><!-- media -->
                                            <div class="media">
                                                <div class="media-icon"><i class="icon ion-logo-linkedin"></i></div>
                                                <div class="media-body">
                                                    <span>Linkedin</span>
                                                    <a href="">linkedin.com/in/sophiaw</a>
                                                </div>
                                            </div><!-- media -->
                                            <div class="media">
                                                <div class="media-icon"><i class="icon ion-md-link"></i></div>
                                                <div class="media-body">
                                                    <span>My Portfolio</span>
                                                    <a href="">themepixels.me/</a>
                                                </div>
                                            </div><!-- media -->
                                        </div><!-- az-profile-social-list --> --}}

                                    </div><!-- az-profile-overview -->

                                </div><!-- az-content-left -->
                                <div class="az-content-body az-content-body-profile">
                                    <nav class="nav az-nav-line">
                                        <a href="#overview" class="nav-link active" data-toggle="tab">Bio Data</a>
                                        <a href="#additionalInfo" class="nav-link" data-toggle="tab">Additional
                                            Information</a>
                                        <a href="#memberDocs" class="nav-link" data-toggle="tab">Documents</a>
                                        {{-- <a href="" class="nav-link" data-toggle="tab">Following</a>
                                        <a href="" class="nav-link" data-toggle="tab">Account Settings</a> --}}
                                    </nav>

                                    <div class="az-profile-body">
                                        <div class="tab-content">
                                            <!-- Bio Tab -->
                                            <div class="tab-pane fade show active" id="overview">
                                                <div class="row mg-b-20">
                                                    <div class="card" style='width:100%'>
                                                        <div class="card-body">
                                                            <form action="#" method="POST"
                                                                id="individual_form_update">
                                                                @csrf
                                                                <input type="hidden" name="id"
                                                                    class="form-control" value="{{ $member->id }}">
                                                                <div class="row">
                                                                    <div class="col-md-4">
                                                                        <div class="form-group">
                                                                            <label for="fname">First
                                                                                Name</label>
                                                                            <input type="text" name="fname"
                                                                                id="fname" class="form-control"
                                                                                value="{{ $member->fname }}">
                                                                            <span class="invalid-feedback"></span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <div class="form-group">
                                                                            <label for="lname">Last
                                                                                Name</label>
                                                                            <input type="text" name="lname"
                                                                                id="lname" class="form-control"
                                                                                value="{{ $member->lname }}">
                                                                            <span class="invalid-feedback"></span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <div class="form-group">
                                                                            <label for="oname">Other
                                                                                Name</label>
                                                                            <input type="text" name="oname"
                                                                                id="oname" class="form-control"
                                                                                value="{{ $member->oname }}">
                                                                            <span class="invalid-feedback"></span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-md-4">
                                                                        <div class="form-group">
                                                                            <label for="title"
                                                                                class="form-label">Title</label>
                                                                            <select class="form-control" name="title"
                                                                                id="title">
                                                                                <option
                                                                                    {{ $member->title == 'Mr' ? 'selected' : '' }}
                                                                                    value="Mr">Mr</option>
                                                                                <option
                                                                                    {{ $member->title == 'Mrs' ? 'selected' : '' }}
                                                                                    value="Mrs">Mrs</option>
                                                                                <option
                                                                                    {{ $member->title == 'Hon' ? 'selected' : '' }}
                                                                                    value="Hon">Hon</option>
                                                                            </select>
                                                                            <span class="invalid-feedback"></span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <div class="form-group">
                                                                            <label for="gender"
                                                                                class="form-label">Gender</label>
                                                                            <select class="form-control" name="gender"
                                                                                id="gender">
                                                                                <option
                                                                                    {{ $member->gender == 'Male' ? 'selected' : '' }}
                                                                                    value="Male">Male
                                                                                </option>
                                                                                <option
                                                                                    {{ $member->gender == 'Female' ? 'selected' : '' }}
                                                                                    value="Female">Female
                                                                                </option>
                                                                                <option
                                                                                    {{ $member->gender == 'Other' ? 'selected' : '' }}
                                                                                    value="Other">Others
                                                                                </option>
                                                                            </select>
                                                                            <span class="invalid-feedback"></span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <div class="form-group">
                                                                            <label for="marital_status"
                                                                                class="form-label">Marital
                                                                                Status</label>
                                                                            <select class="form-control"
                                                                                name="marital_status"
                                                                                id="marital_status">
                                                                                <option
                                                                                    {{ $member->marital_status == 'N/A' ? 'selected' : '' }}
                                                                                    value="N/A">N/A</option>
                                                                                <option
                                                                                    {{ $member->marital_status == 'Single' ? 'selected' : '' }}
                                                                                    value="Single">Single
                                                                                </option>
                                                                                <option
                                                                                    {{ $member->marital_status == 'Married' ? 'selected' : '' }}
                                                                                    value="Married">Married
                                                                                </option>
                                                                            </select>
                                                                            <span class="invalid-feedback"></span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-md-4">
                                                                        <div class="form-group">
                                                                            <label for="dob"
                                                                                class="form-label">Date of
                                                                                Birth</label>
                                                                            <input type="text" name="dob"
                                                                                class="form-control"
                                                                                data-provide="datepicker"
                                                                                data-date-autoclose="true"
                                                                                data-date-format="yyyy-mm-dd"
                                                                                id="dob" autocomplete="off"
                                                                                value="{{ $member->dob }}">
                                                                            <span class="invalid-feedback"></span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <div class="form-group">
                                                                            <label for="nin" class="form-label">NIN
                                                                                Number</label>
                                                                            <input type="text" name="nin"
                                                                                id="nin" class="form-control"
                                                                                value="{{ $member->nin }}">
                                                                            <span class="invalid-feedback"></span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <label for="disability"
                                                                            class="form-label">Disability</label>
                                                                        <div class="form-group">
                                                                            <div
                                                                                class="custom-control custom-radio custom-control-inline">
                                                                                <input type="radio" id="dno"
                                                                                    name="disability"
                                                                                    class="custom-control-input"
                                                                                    value="No"
                                                                                    @php echo $member->disability == 'No' ? 'checked' : '' @endphp>
                                                                                <label class="custom-control-label"
                                                                                    for="dno">NO</label>
                                                                            </div>
                                                                            <div
                                                                                class="custom-control custom-radio custom-control-inline">
                                                                                <input type="radio" id="dyes"
                                                                                    name="disability"
                                                                                    class="custom-control-input"
                                                                                    value="Yes"
                                                                                    @php echo $member->disability == 'Yes' ? 'checked' : '' @endphp>
                                                                                <label class="custom-control-label"
                                                                                    for="dyes">YES</label>
                                                                            </div>
                                                                        </div>
                                                                        <span class="invalid-feedback"></span>
                                                                    </div>
                                                                </div>
                                                                <div class="row mt-2">
                                                                    <div class="col-md-12">
                                                                        <button type="btn"
                                                                            class="btn btn-block btn-theme"
                                                                            id="btn_individual_update">Update
                                                                            Information</button>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div><!-- row -->
                                            </div>
                                            <!-- Additional Tab -->
                                            <div class="tab-pane fade" id="additionalInfo">
                                                <div class="row mg-b-20">
                                                    <div class="card" style='width:100%'>
                                                        <div class="card-body">
                                                            <form action="#" method="POST" id="next_of_kin_form">
                                                                @csrf
                                                                <input type="hidden" name="member_id"
                                                                    value="{{ $member->id }}">
                                                                <input type="hidden" name='info_type' value='nok'>

                                                                <div class="row">
                                                                    <!-- Next of Kin Information -->
                                                                    <div class="col-md-4">
                                                                        <div class="form-group">
                                                                            <label for="next_of_kin_name">Next of Kin
                                                                                Name</label>
                                                                            <input type="text"
                                                                                name="next_of_kin_name"
                                                                                id="next_of_kin_name"
                                                                                value="{{ $member->next_of_kin_name }}"
                                                                                class="form-control" required>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <div class="form-group">
                                                                            <label for="next_of_kin_relationship">Next of
                                                                                Kin Contact</label>
                                                                            <input type="text"
                                                                                name="next_of_kin_contact"
                                                                                id="next_of_kin_contact"
                                                                                value="{{ $member->next_of_kin_contact }}"
                                                                                class="form-control" required>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <div class="form-group">
                                                                            <label
                                                                                for="next_of_kin_relationship">Relationship</label>
                                                                            <input type="text"
                                                                                name="next_of_kin_relationship"
                                                                                id="next_of_kin_relationship"
                                                                                value="{{ $member->next_of_kin_relationship }}"
                                                                                class="form-control" required>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <div class="row">
                                                                    <!-- Emergency Contact Information -->
                                                                    <div class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label for="emergency_contact_name">Emergency
                                                                                Contact Name</label>
                                                                            <input type="text"
                                                                                name="emergency_contact_name"
                                                                                id="emergency_contact_name"
                                                                                value="{{ $member->emergency_contact_name }}"
                                                                                class="form-control" required>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label for="emergency_contact_phone">Emergency
                                                                                Contact Phone</label>
                                                                            <input type="text"
                                                                                name="emergency_contact_phone"
                                                                                id="emergency_contact_phone"
                                                                                value="{{ $member->emergency_contact_phone }}"
                                                                                class="form-control" required>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <div class="row">
                                                                    <!-- Occupation -->
                                                                    <div class="col-md-4">
                                                                        <div class="form-group">
                                                                            <label for="occupation">Occupation</label>
                                                                            <input type="text" name="occupation"
                                                                                id="occupation" class="form-control"
                                                                                value="{{ $member->occupation }}"
                                                                                required>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <div class="form-group">
                                                                            <label
                                                                                for="employer">Employer/Organization</label>
                                                                            <input type="text" name="employer"
                                                                                id="employer" class="form-control"
                                                                                value="{{ $member->employer }}">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <div class="form-group">
                                                                            <label for="employer">Work Address</label>
                                                                            <input type="text" name="work_address"
                                                                                id="work_address" class="form-control"
                                                                                value="{{ $member->work_address }}">
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <div class="row">
                                                                    <!-- Current Address -->
                                                                    <div class="col-md-12">
                                                                        <div class="form-group">
                                                                            <label for="current_address">Current
                                                                                Address</label>
                                                                            <textarea name="current_address" id="current_address" class="form-control" rows="3" required>{{ $member->current_address }}</textarea>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <div class="row mt-2">
                                                                    <div class="col-md-12">
                                                                        <button type="submit"
                                                                            class="btn btn-block btn-primary">Update
                                                                            Information</button>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div><!-- row -->

                                            </div>
                                            <div class="tab-pane fade" id="memberDocs">
                                                <div class="row">
                                                    <!-- Left Column: Prefix Settings Form -->
                                                    <div class="col-md-5">
                                                        <div class="card custom-card">
                                                            <div class="card-body">
                                                                <h4 class="card-title mb-4">Add Document</h4>
                                                                <div id="formdiv">

                                                                    <form
                                                                        action="{{ route('webmaster.memberdocument.store') }}"
                                                                        method="POST" id='documentForm'
                                                                        enctype="multipart/form-data">
                                                                        @csrf
                                                                        <!-- Account Name Field -->
                                                                        <div class="form-group">
                                                                            <label for="account_name">Document
                                                                                Name</label>
                                                                            <input type="text" class="form-control"
                                                                                id="file_name" name="file_name"
                                                                                placeholder="Enter document name">
                                                                        </div>
                                                                        <input type='hidden' name='member_id'
                                                                            value="{{ $member->id }}">
                                                                        <!-- Minimum Amount Field -->
                                                                        <div class="form-group">
                                                                            <label for="minimum_amount">Choose
                                                                                Document</label>
                                                                            <input type="file" class="form-control"
                                                                                name="file">
                                                                        </div>
                                                                        <!-- Submit Button -->
                                                                        <div class="form-group mt-4">
                                                                            <button type="submit"
                                                                                class="btn btn-success">Upload
                                                                                Document</button>
                                                                        </div>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-7">
                                                        <div class="card custom-card">
                                                            <div class="card-body">
                                                                <h4 class="card-title mb-4">Saved Documents</h4>

                                                                <table class="table table-striped table-bordered">
                                                                    <thead>
                                                                        <tr>
                                                                            <th>#</th>
                                                                            <th>Document Name</th>
                                                                            <th>Document Type</th>
                                                                            <th>Actions</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        @foreach ($documents as $doc)
                                                                            <tr>
                                                                                <td>{{ $loop->iteration }}</td>
                                                                                <td>{{ $doc->file_name }}</td>
                                                                                <td>{{ $doc->file_type }}</td>
                                                                                <td>
                                                                                    <form
                                                                                        action="{{ route('webmaster.memberdocument.delete') }}"
                                                                                        method="POST"
                                                                                        style="display:inline;">
                                                                                        @csrf
                                                                                        @method('DELETE')
                                                                                        <input type='hidden'
                                                                                            name='id'
                                                                                            value="{{ $doc->id }}">
                                                                                        <button type="submit"
                                                                                            class="btn btn-xs btn-danger">
                                                                                            <i class="fas fa-trash"></i>
                                                                                            Delete
                                                                                        </button>
                                                                                    </form>
                                                                                </td>
                                                                            </tr>
                                                                        @endforeach
                                                                    </tbody>
                                                                </table>

                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>

                                            <hr class="mg-y-40">

                                            <div class="row">
                                                <div class="col-md-7 col-xl-8">
                                                    <div class="az-content-label tx-13 mg-b-25">Work</div>
                                                    <div class="az-profile-work-list">
                                                        <div class="media">
                                                            <div class="media-logo bg-success"><i
                                                                    class="icon ion-md-briefcase"></i></div>
                                                            <div class="media-body">
                                                                <h6>{{ $member->occupation }}</h6>
                                                                {{-- <span>2016 - present</span>
                                                        <p>Past Work: ThemePixels, Inc. and ThemeForest, Inc.</p> --}}
                                                            </div><!-- media-body -->
                                                        </div><!-- media -->
                                                        <div class="media">
                                                            <div class="media-logo bg-primary"><i
                                                                    class="icon ion-logo-buffer"></i>
                                                            </div>
                                                            <div class="media-body">
                                                                {{-- <h6>Studied at <a href="">Buffer University</a></h6>
                                                        <span>2002 - 2006</span>
                                                        <p>Degree: Bachelor of Science in Computer Science</p> --}}
                                                            </div><!-- media-body -->
                                                        </div><!-- media -->
                                                    </div><!-- az-profile-work-list -->
                                                </div><!-- col -->
                                                <div class="col-md-5 col-xl-4 mg-t-40 mg-md-t-0">
                                                    <div class="az-content-label tx-13 mg-b-25">Contact Information</div>
                                                    <div class="az-profile-contact-list">
                                                        <div class="media">
                                                            <div class="media-icon"><i
                                                                    class="icon ion-md-phone-portrait"></i>
                                                            </div>
                                                            <div class="media-body">
                                                                <span>Mobile</span>
                                                                <div>{{ $member->telephone }}</div>
                                                            </div><!-- media-body -->
                                                        </div><!-- media -->
                                                        <div class="media">
                                                            <div class="media-icon"><i class="icon ion-ios-mail"></i>
                                                            </div>
                                                            <div class="media-body">
                                                                <span>Email</span>
                                                                <div>{{ $member->email }}</div>
                                                            </div><!-- media-body -->
                                                        </div><!-- media -->
                                                        <div class="media">
                                                            <div class="media-icon"><i class="icon ion-md-locate"></i>
                                                            </div>
                                                            <div class="media-body">
                                                                <span>Current Address</span>
                                                                <div>{{ $member->current_address }}</div>
                                                            </div><!-- media-body -->
                                                        </div><!-- media -->
                                                    </div><!-- az-profile-contact-list -->
                                                </div><!-- col -->
                                            </div><!-- row -->

                                        </div><!-- az-profile-body -->
                                    </div><!-- az-content-body -->
                                </div><!-- container -->
                            </div><!-- az-content -->
                    @endif
                </div>
            </div>


        </div>
    </div>
    </div>
@endsection

@section('scripts')
    <script type="text/javascript">
        "use strict";
        $('.nav-tabs a').on('shown.bs.tab', function(event) {
            var tab = $(event.target).attr("href");
            var url = "{{ route('webmaster.member.dashboard', $member->member_no) }}";
            history.pushState({}, null, url + "?tab=" + tab.substring(1));
        });

        @if (isset($_GET['tab']))
            $('.nav-tabs a[href="#{{ $_GET['tab'] }}"]').tab('show');
        @endif

        // $('.nav-pills a').on('shown.bs.tab', function(event){
        //    var tab = $(event.target).attr("href");
        //    var url = "{{ route('webmaster.member.dashboard', $member->member_no) }}" + '?tab=information';
        //     history.pushState({}, null, url + "?tab=" + tab.substring(1));
        // });

        // @if (isset($_GET['tab']))
        //    $('.nav-pills a[href="#{{ $_GET['tab'] }}"]').tab('show');
        // @endif


        $("#pphoto").change(function(e) {
            const file = e.target.files[0];
            let url = window.URL.createObjectURL(file);
            $("#pp_preview").attr('src', url);
            let form_data = new FormData();
            form_data.append('pphoto', file);
            form_data.append('id', $("#memberid").val());
            form_data.append('_token', '{{ csrf_token() }}');
            $.ajax({
                url: '{{ route('webmaster.memberphoto.update') }}',
                method: 'post',
                data: form_data,
                cache: false,
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function(response) {
                    $("#pphoto").val('');
                    window.location.reload();
                }
            });
        });

        //update member photo
        $("#update_member_photo").on('click', function() {
            $('#updatePhoto').modal('show');
            $("#pphoto2").change(function(e) {
                const file = e.target.files[0];
                let url = window.URL.createObjectURL(file);
                $("#pp_preview2").attr('src', url);
                let form_data = new FormData();
                form_data.append('pphoto2', file);
                form_data.append('id', $("#memberid").val());
                form_data.append('_token', '{{ csrf_token() }}');
                $.ajax({
                    url: '{{ route('webmaster.memberphoto.update') }}',
                    method: 'post',
                    data: form_data,
                    cache: false,
                    processData: false,
                    contentType: false,
                    dataType: 'json',
                    success: function(response) {
                        $("#pphoto2").val('');
                        window.location.reload();
                    }
                });
            });
        })
        //updating bio info
        $('#individual_form_update').on('submit', function(e) {
            e.preventDefault();
            var form = $(this);
            var url = "{{ route('webmaster.member.individual.update') }}";
            $.ajax({
                url: url,
                type: 'POST',
                data: form.serialize(),
                success: function(response) {
                    console.log(response)
                    if (response.message) {
                        toastr.success('Member updated successfully')
                        location.reload(true)
                    }
                },
                error: function(xhr) {
                    var errors = xhr.responseJSON.errors;
                    console.log(xhr)
                    var errorMessages = '';
                    $.each(errors, function(key, value) {
                        toastr.error(value[0], 'Error');
                    });
                }
            });
        });

        //updating additional docs
        $('#next_of_kin_form').on('submit', function(e) {
            e.preventDefault();
            var form = $(this);
            var url = "{{ route('webmaster.member.individual.update') }}";
            $.ajax({
                url: url,
                type: 'POST',
                data: form.serialize(),
                success: function(response) {
                    console.log(response)
                    if (response.message) {
                        toastr.success('Member updated successfully')
                        location.reload(true)
                    }
                },
                error: function(xhr) {
                    var errors = xhr.responseJSON.errors;
                    console.log(xhr)
                    var errorMessages = '';
                    $.each(errors, function(key, value) {
                        toastr.error(value[0], 'Error');
                    });
                }
            });
        });

        $("#individual_form").submit(function(e) {
            e.preventDefault();
            $("#btn_individual").html(
                '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span> Updating'
            );
            $("#btn_individual").prop("disabled", true);
            $.ajax({
                url: '{{ route('webmaster.member.individual.update') }}',
                method: 'post',
                data: $(this).serialize(),
                dataType: 'json',
                success: function(response) {
                    if (response.status == 400) {
                        $.each(response.message, function(key, value) {
                            showError(key, value);
                        });
                        $("#btn_individual").html('Update Information');
                        $("#btn_individual").prop("disabled", false);
                    } else if (response.status == 200) {
                        //$("#individual_form")[0].reset();
                        removeErrors("#individual_form");
                        $("#btn_individual").html('Update Information');
                        $("#btn_individual").prop("disabled", false);
                        setTimeout(function() {
                            window.location.reload();
                        }, 500);

                    }
                }
            });
        });

        $("#biodata_form").submit(function(e) {
            e.preventDefault();
            $("#btn_biodata").html(
                '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span> Updating'
            );
            $("#btn_biodata").prop("disabled", true);
            $.ajax({
                url: '{{ route('webmaster.member.biodata.update') }}',
                method: 'post',
                data: $(this).serialize(),
                dataType: 'json',
                success: function(response) {
                    if (response.status == 400) {
                        $.each(response.message, function(key, value) {
                            showError(key, value);
                        });
                        $("#btn_biodata").html('Update Data');
                        $("#btn_biodata").prop("disabled", false);
                    } else if (response.status == 200) {
                        //$("#biodata_form")[0].reset();
                        removeErrors("#biodata_form");
                        $("#btn_biodata").html('Update Data');
                        $("#btn_biodata").prop("disabled", false);
                        setTimeout(function() {
                            window.location.reload();
                        }, 500);

                    }
                }
            });
        });

        $("#mgroup_form").submit(function(e) {
            e.preventDefault();
            $("#btn_mgroup").html(
                '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span> Updating'
            );
            $("#btn_mgroup").prop("disabled", true);
            $.ajax({
                url: '{{ route('webmaster.member.group.update') }}',
                method: 'post',
                data: $(this).serialize(),
                dataType: 'json',
                success: function(response) {
                    if (response.status == 400) {
                        $.each(response.message, function(key, value) {
                            showError(key, value);
                        });
                        $("#btn_mgroup").html('Update Information');
                        $("#btn_mgroup").prop("disabled", false);
                    } else if (response.status == 200) {
                        $("#mgroup_form")[0].reset();
                        removeErrors("#mgroup_form");
                        $("#btn_mgroup").html('Update Information');
                        $("#btn_mgroup").prop("disabled", false);
                        setTimeout(function() {
                            window.location.reload();
                        }, 500);

                    }
                }
            });
        });


        $("#contact_form").submit(function(e) {
            e.preventDefault();
            $("#btn_contact").html(
                '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span> Adding'
            );
            $("#btn_contact").prop("disabled", true);
            $.ajax({
                url: '{{ route('webmaster.membercontact.store') }}',
                method: 'post',
                data: $(this).serialize(),
                dataType: 'json',
                success: function(response) {
                    if (response.status == 400) {
                        $.each(response.message, function(key, value) {
                            showError(key, value);
                        });
                        $("#btn_contact").html('Add Contact');
                        $("#btn_contact").prop("disabled", false);
                    } else if (response.status == 200) {
                        removeErrors("#contact_form");
                        $("#contact_form")[0].reset();
                        $("#btn_contact").html('Add Contact');
                        setTimeout(function() {
                            $("#btn_contact").prop("disabled", false);
                            window.location.reload();
                        }, 500);
                    }
                }
            });
        });

        $(".delete_contact_form").submit(function(e) {
            e.preventDefault();
            $(".delete_contact").html(
                '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span> Deleting..'
            );
            $(".delete_contact").prop("disabled", true);
            $.ajax({
                url: '{{ route('webmaster.membercontact.delete') }}',
                method: 'post',
                data: $(this).serialize(),
                dataType: 'json',
                success: function(response) {
                    $(".delete_contact").html('Yes, Delete');
                    setTimeout(function() {
                        $(".delete_contact").prop("disabled", false);
                        window.location.reload();
                    }, 500);
                }
            });
        });

        $("#memberemail_form").submit(function(e) {
            e.preventDefault();
            $("#btn_memberemail").html(
                '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span> Adding'
            );
            $("#btn_memberemail").prop("disabled", true);
            $.ajax({
                url: '{{ route('webmaster.memberemail.store') }}',
                method: 'post',
                data: $(this).serialize(),
                dataType: 'json',
                success: function(response) {
                    if (response.status == 400) {
                        $.each(response.message, function(key, value) {
                            showError(key, value);
                        });
                        $("#btn_memberemail").html('Add Email');
                        $("#btn_memberemail").prop("disabled", false);
                    } else if (response.status == 200) {
                        removeErrors("#memberemail_form");
                        $("#memberemail_form")[0].reset();
                        $("#btn_memberemail").html('Add Email');
                        setTimeout(function() {
                            $("#btn_memberemail").prop("disabled", false);
                            window.location.reload();
                        }, 500);
                    }
                }
            });
        });

        $(".delete_memberemail_form").submit(function(e) {
            e.preventDefault();
            $(".delete_memberemail").html(
                '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span> Deleting..'
            );
            $(".delete_memberemail").prop("disabled", true);
            $.ajax({
                url: '{{ route('webmaster.memberemail.delete') }}',
                method: 'post',
                data: $(this).serialize(),
                dataType: 'json',
                success: function(response) {
                    $(".delete_memberemail").html('Yes, Delete');
                    setTimeout(function() {
                        $(".delete_memberemail").prop("disabled", false);
                        window.location.reload();
                    }, 500);
                }
            });
        });

        <?php if ($member->member_type == 'group') {  ?>

        previewImage("gphoto", "gpreview");
        $("#gmember_form").submit(function(e) {
            e.preventDefault();
            $("#btn_gmember").html(
                '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span> Adding'
            );
            $("#btn_gmember").prop("disabled", true);
            var formData = new FormData(this);
            $.ajax({
                url: '{{ route('webmaster.groupmember.store') }}',
                method: 'post',
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function(response) {
                    if (response.status == 400) {
                        $.each(response.message, function(key, value) {
                            showError(key, value);
                        });
                        $("#btn_gmember").html('Add Member');
                        $("#btn_gmember").prop("disabled", false);
                    } else if (response.status == 200) {
                        $("#gmember_form")[0].reset();
                        removeErrors("#gmember_form");
                        $("#btn_gmember").html('Add Member');
                        $("#btn_gmember").prop("disabled", false);
                        setTimeout(function() {
                            window.location.reload();
                        }, 500);

                    }
                }
            });
        });

        $(".delete_gmember_form").submit(function(e) {
            e.preventDefault();
            $(".delete_gmember").html(
                '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span> Deleting..'
            );
            $(".delete_gmember").prop("disabled", true);
            $.ajax({
                url: '{{ route('webmaster.groupmember.delete') }}',
                method: 'post',
                data: $(this).serialize(),
                dataType: 'json',
                success: function(response) {
                    $(".delete_gmember").html('Yes, Delete');
                    setTimeout(function() {
                        $(".delete_gmember").prop("disabled", false);
                        window.location.reload();
                    }, 500);
                }
            });
        });

        <?php } ?>

        $("#memberdocument_form").submit(function(e) {
            e.preventDefault();
            $("#btn_memberdocument").html(
                '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span> Adding'
            );
            $("#btn_memberdocument").prop("disabled", true);
            var formData = new FormData(this);
            $.ajax({
                url: '{{ route('webmaster.memberdocument.store') }}',
                method: 'post',
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function(response) {
                    if (response.status == 400) {
                        $.each(response.message, function(key, value) {
                            showError(key, value);
                        });
                        $("#btn_memberdocument").html('Add Document');
                        $("#btn_memberdocument").prop("disabled", false);
                    } else if (response.status == 200) {
                        $("#memberdocument_form")[0].reset();
                        removeErrors("#memberdocument_form");
                        $("#btn_memberdocument").html('Add Document');
                        $("#btn_memberdocument").prop("disabled", false);
                        setTimeout(function() {
                            window.location.reload();
                        }, 500);

                    }
                }
            });
        });

        $(".delete_memberdocument_form").submit(function(e) {
            e.preventDefault();
            $(".delete_memberdocument").html(
                '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span> Deleting..'
            );
            $(".delete_memberdocument").prop("disabled", true);
            $.ajax({
                url: '{{ route('webmaster.memberdocument.delete') }}',
                method: 'post',
                data: $(this).serialize(),
                dataType: 'json',
                success: function(response) {
                    $(".delete_memberdocument").html('Yes, Delete');
                    setTimeout(function() {
                        $(".delete_memberdocument").prop("disabled", false);
                        window.location.reload();
                    }, 500);
                }
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            // Mini Bar charts
            $('.peity-bar').peity('bar');

            $.plot('#flotChart2', [{
                data: flotSampleData1,
                color: '#969dab'
            }], {
                series: {
                    shadowSize: 0,
                    lines: {
                        show: true,
                        lineWidth: 2,
                        fill: true,
                        fillColor: {
                            colors: [{
                                opacity: 0
                            }, {
                                opacity: 0.2
                            }]
                        }
                    }
                },
                grid: {
                    borderWidth: 0,
                    labelMargin: 0
                },
                yaxis: {
                    show: false
                },
                xaxis: {
                    show: false
                }
            });

            $('#compositeline').sparkline('html', {
                lineColor: '#cecece',
                lineWidth: 2,
                spotColor: false,
                minSpotColor: false,
                maxSpotColor: false,
                highlightSpotColor: null,
                highlightLineColor: null,
                fillColor: '#f9f9f9',
                chartRangeMin: 0,
                chartRangeMax: 10,
                width: '100%',
                height: 20,
                disableTooltips: true
            });

            $('#compositeline2').sparkline('html', {
                lineColor: '#cecece',
                lineWidth: 2,
                spotColor: false,
                minSpotColor: false,
                maxSpotColor: false,
                highlightSpotColor: null,
                highlightLineColor: null,
                fillColor: '#f9f9f9',
                chartRangeMin: 0,
                chartRangeMax: 10,
                width: '100%',
                height: 20,
                disableTooltips: true
            });

            $('#compositeline3').sparkline('html', {
                lineColor: '#cecece',
                lineWidth: 2,
                spotColor: false,
                minSpotColor: false,
                maxSpotColor: false,
                highlightSpotColor: null,
                highlightLineColor: null,
                fillColor: '#f9f9f9',
                chartRangeMin: 0,
                chartRangeMax: 10,
                width: '100%',
                height: 20,
                disableTooltips: true
            });

            $('#compositeline4').sparkline('html', {
                lineColor: '#cecece',
                lineWidth: 2,
                spotColor: false,
                minSpotColor: false,
                maxSpotColor: false,
                highlightSpotColor: null,
                highlightLineColor: null,
                fillColor: '#f9f9f9',
                chartRangeMin: 0,
                chartRangeMax: 10,
                width: '100%',
                height: 20,
                disableTooltips: true
            });

            var loanData = @json($loandata);
            var accountData = @json($accountdata);
            var investmentData = @json($investmentdata);
            var savingsData = @json($savingdata);
            console.log(loanData)
            const accountGraph = () => {
                const availableBalance = accountData.available_balance;
                const currentBalance = accountData.current_balance;
                var data = [{
                    values: [currentBalance, availableBalance],
                    labels: ['Current Balance', 'Available Balance'],
                    type: 'pie',
                    hoverinfo: 'label+value', // Show label and percentage on hover
                    // textinfo: 'label+value', // Display label and value on slices
                    // textposition: 'outside', // Position text outside the pie slices
                    automargin: true,
                    // marker: {
                    // colors: ['#1f77b4', '#ff7f0e'] // Custom colors for the slices
                    // }
                }];

                // Layout settings
                var layout = {
                    // title: 'Loan Amount Distribution',
                    height: 300,
                    showlegend: true, // Display legend
                    legend: {
                        x: 1,
                        y: 0.5,
                        orientation: 'v' // Vertical legend
                    },
                    margin: {
                        l: 10,
                        r: 10,
                        b: 10,
                        t: 10,
                        pad: 4
                    },
                    autosize: true,
                    responsive: true
                };

                // Configuration settings
                var config = {
                    responsive: true, // Make chart responsive
                    displayModeBar: true, // Show mode bar with zoom/pan options
                    displaylogo: false, // Remove Plotly logo
                    scrollZoom: true // Enable scroll zooming
                };

                Plotly.newPlot('accountStatus', data, layout, config);

                // Resize chart on window resize
                window.onresize = function() {
                    Plotly.Plots.resize('accountStatus');
                };
            }
            const investmentGraph = () => {
                const investmentAmount = investmentData.investment_amount;
                const investmentInterest = investmentData.interest_amount;
                const returnOnInvestment = investmentData.roi;
                var data = [{
                    values: [investmentAmount, investmentInterest, returnOnInvestment],
                    labels: ['Investment Amount', 'Interest', 'Return On Investment'],
                    type: 'pie',
                    hoverinfo: 'label+value', // Show label and percentage on hover
                    // textinfo: 'label+value', // Display label and value on slices
                    // textposition: 'outside', // Position text outside the pie slices
                    automargin: true,
                    // marker: {
                    // colors: ['#1f77b4', '#ff7f0e'] // Custom colors for the slices
                    // }
                }];

                // Layout settings
                var layout = {
                    // title: 'Loan Amount Distribution',
                    height: 300,
                    showlegend: true, // Display legend
                    legend: {
                        x: 1,
                        y: 0.5,
                        orientation: 'v' // Vertical legend
                    },
                    margin: {
                        l: 10,
                        r: 10,
                        b: 10,
                        t: 10,
                        pad: 4
                    },
                    autosize: true,
                    responsive: true
                };

                // Configuration settings
                var config = {
                    responsive: true, // Make chart responsive
                    displayModeBar: true, // Show mode bar with zoom/pan options
                    displaylogo: false, // Remove Plotly logo
                    scrollZoom: true // Enable scroll zooming
                };

                Plotly.newPlot('investmentSummary', data, layout, config);

                // Resize chart on window resize
                window.onresize = function() {
                    Plotly.Plots.resize('investmentSummary');
                };
            }
            const savingsGraph = () => {
                const totalDeposits = savingsData.deposit_amount;
                const totalSavings = savingsData.total_savings;
                var data = [{
                    values: [totalDeposits, totalSavings],
                    labels: ['Total Deposits', 'Total Savings'],
                    type: 'pie',
                    hoverinfo: 'label+value', // Show label and percentage on hover
                    // textinfo: 'label+value', // Display label and value on slices
                    // textposition: 'outside', // Position text outside the pie slices
                    automargin: true,
                    // marker: {
                    // colors: ['#1f77b4', '#ff7f0e'] // Custom colors for the slices
                    // }
                }];

                // Layout settings
                var layout = {
                    // title: 'Loan Amount Distribution',
                    height: 300,
                    showlegend: true, // Display legend
                    legend: {
                        x: 1,
                        y: 0.5,
                        orientation: 'v' // Vertical legend
                    },
                    margin: {
                        l: 10,
                        r: 10,
                        b: 10,
                        t: 10,
                        pad: 4
                    },
                    autosize: true,
                    responsive: true
                };

                // Configuration settings
                var config = {
                    responsive: true, // Make chart responsive
                    displayModeBar: true, // Show mode bar with zoom/pan options
                    displaylogo: false, // Remove Plotly logo
                    scrollZoom: true // Enable scroll zooming
                };

                Plotly.newPlot('savingsSummary', data, layout, config);

                // Resize chart on window resize
                window.onresize = function() {
                    Plotly.Plots.resize('savingsSummary');
                };
            }
            const loanGraph = () => {
                var principalAmount = loanData.principal_amount
                var repaymentAmount = loanData.loan_amount
                var interestAmount = loanData.interest_amount

                var data = [{
                    values: [principalAmount, interestAmount, repaymentAmount],
                    labels: ['Principal', 'Interest', 'Repayment Amount'],
                    type: 'pie',
                    hoverinfo: 'label+value', // Show label and percentage on hover
                    // textinfo: 'label+value', // Display label and value on slices
                    // textposition: 'outside', // Position text outside the pie slices
                    automargin: true,
                    // marker: {
                    // colors: ['#1f77b4', '#ff7f0e'] // Custom colors for the slices
                    // }
                }];

                // Layout settings
                var layout = {
                    // title: 'Loan Amount Distribution',
                    height: 300,
                    showlegend: true, // Display legend
                    legend: {
                        x: 1,
                        y: 0.5,
                        orientation: 'v' // Vertical legend
                    },
                    margin: {
                        l: 10,
                        r: 10,
                        b: 10,
                        t: 10,
                        pad: 4
                    },
                    autosize: true,
                    responsive: true
                };

                // Configuration settings
                var config = {
                    responsive: true, // Make chart responsive
                    displayModeBar: true, // Show mode bar with zoom/pan options
                    displaylogo: false, // Remove Plotly logo
                    scrollZoom: true // Enable scroll zooming
                };

                Plotly.newPlot('loanStatus', data, layout, config);

                // Resize chart on window resize
                window.onresize = function() {
                    Plotly.Plots.resize('loanStatus');
                };

            }

            const loanInfo = () => {
                const loanPaid = loanData.repaid_amount;
                let loanRemaining = loanData.loan_amount - loanPaid;
                if (loanRemaining < 0) {
                    loanRemaining = 0;
                }
                const loanPenalty = loanData.penalty_amount;
                const loanFees = loanData.fees_total;
                // Custom titles for the x-axis
                var categories = ['Loan Paid', 'Outstanding Loan', 'Loan Penalty', 'Loan Fees'];
                var values = [loanPaid, loanRemaining, loanPenalty, loanFees];
                var data = [{
                    x: categories,
                    y: values,
                    type: 'bar',
                    marker: {
                        color: ['#1f77b4', '#ff7f0e', '#2ca02c',
                            '#d62728'
                        ] // Custom colors for each bar
                    }
                }];

                // Layout settings
                var layout = {
                    title: {
                        // text: 'Loan Data Summary',
                        x: 0.5, // Center the title
                        y: 0.95, // Position title below the mode bar
                        xanchor: 'center',
                        yanchor: 'top'
                    },
                    height: 300,
                    xaxis: {
                        // title: 'Category',
                        automargin: true,
                        tickangle: -45 // Tilt the x-axis labels if needed
                    },
                    yaxis: {
                        title: 'Amount',
                        automargin: true
                    },
                    autosize: true,
                    responsive: true,
                    margin: {
                        l: 20,
                        r: 20,
                        b: 50,
                        t: 40,
                        pad: 4 // Adjust bottom margin for tilted labels
                    }
                };

                // Configuration settings
                var config = {
                    responsive: true,
                    displayModeBar: true,
                    displaylogo: false,
                    scrollZoom: true
                };

                // Render the chart
                Plotly.newPlot('loanInfo', data, layout, config);

                // Resize chart on window resize
                window.onresize = function() {
                    Plotly.Plots.resize('loanInfo');
                };
            }


            accountGraph()
            savingsGraph()
            investmentGraph()
            loanGraph()
            loanInfo()
        });
    </script>
@endsection
