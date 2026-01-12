@extends('webmaster.partials.dashboard.main')
@section('title')
    {{ $page_title }}
@endsection
@section('content')
    <div class="page-heading">
        <div class="az-dashboard-nav"
            style="background: linear-gradient(135deg, #f5f7fa 0%, #f8f9fa 100%); border-radius: 10px; padding: 15px 20px; margin-bottom: 20px; border-left: 5px solid #007bff; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);">
            <nav class="nav" style="flex: 1;">
                <a class="nav-link active d-flex align-items-center" data-toggle="tab" href="#overview"
                    style="color: #007bff; font-weight: 600; padding: 8px 15px; border-radius: 6px; margin-right: 10px; background-color: rgba(0, 123, 255, 0.1);"><i
                        class="fas fa-chart-line mr-2"></i>Overview</a>
                <a class="nav-link d-flex align-items-center" data-toggle="tab" href="#guarantors" role="tab"
                    aria-controls="guarantors" aria-selected="false"
                    style="color: #495057; font-weight: 500; padding: 8px 15px; border-radius: 6px; margin-right: 10px; transition: all 0.3s ease;"><i
                        class="fas fa-user-shield mr-2"></i>Guarantors</a>
                <a class="nav-link d-flex align-items-center" data-toggle="tab" href="#collaterals" role="tab"
                    aria-controls="collaterals" aria-selected="false"
                    style="color: #495057; font-weight: 500; padding: 8px 15px; border-radius: 6px; margin-right: 10px; transition: all 0.3s ease;"><i
                        class="fas fa-lock mr-2"></i>Collaterals</a>
                <a class="nav-link d-flex align-items-center" data-toggle="tab" href="#repayments" role="tab"
                    aria-controls="repayments" aria-selected="false"
                    style="color: #495057; font-weight: 500; padding: 8px 15px; border-radius: 6px; margin-right: 10px; transition: all 0.3s ease;"><i
                        class="fas fa-cash-register mr-2"></i>Repayments</a>
                <a class="nav-link d-flex align-items-center" data-toggle="tab" href="#repaymentschedule" role='tab'
                    aria-controls="repaymentschedule" aria-selected="false"
                    style="color: #495057; font-weight: 500; padding: 8px 15px; border-radius: 6px; margin-right: 10px; transition: all 0.3s ease;"><i
                        class="fas fa-calendar-alt mr-2"></i>Repayment Schedule</a>
                <a class="nav-link d-flex align-items-center" data-toggle="tab" href="#documents" role='tab'
                    aria-controls="documents" aria-selected="false"
                    style="color: #495057; font-weight: 500; padding: 8px 15px; border-radius: 6px; transition: all 0.3s ease;"><i
                        class="fas fa-file-alt mr-2"></i>Documents</a>
            </nav>
            <a class="btn btn-primary btn-sm" href="{{ route('webmaster.loan.create') }}"
                style="white-space: nowrap; box-shadow: 0 2px 6px rgba(0, 123, 255, 0.3);"><i
                    class="fas fa-plus mr-2"></i>New Loan</a>
        </div>
        <div class="az-content-header d-block d-md-flex">
            <div>
                <h2 class="az-content-title tx-24 mg-b-5 mg-b-lg-8">Hi, welcome back!</h2>
                {{-- <p class="mg-b-0">Your sales monitoring dashboard template.</p> --}}
            </div>
            <div class="az-dashboard-header-right">
                <div>
                    <label class="tx-13">Customer Ratings</label>
                    <div class="az-star">
                        <i class="typcn typcn-star active"></i>
                        <i class="typcn typcn-star active"></i>
                        <i class="typcn typcn-star active"></i>
                        <i class="typcn typcn-star active"></i>
                        <i class="typcn typcn-star"></i>
                        <span>(12,775)</span>
                    </div>
                </div>
                <div>
                    <label class="tx-13">Transactions (Online)</label>
                    <h5>0</h5>
                </div>
                <div>
                    <label class="tx-13">Transactions (Offline)</label>
                    <h5>0</h5>
                </div>
            </div><!-- az-dashboard-header-right -->
        </div><!-- az-content-header -->
    </div>
    <!-- Tab content -->
    <div class="tab-content" id="myTabContent">
        <!--over view-->
        <div class="tab-pane fade show active" id="overview" role="tabpanel" aria-labelledby="overview-tab">
            <div class="az-content-body">
                <div class="card card-dashboard-seven"
                    style="border-radius: 12px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);">
                    <div class="card-header"
                        style="background-color: #f8f9fa; border-bottom: none; border-radius: 12px 12px 0 0;">
                        <div class="row row-sm">
                            <div class="col-6 col-md-4 col-xl">
                                <div class="media">
                                    <div><i class="icon ion-ios-calendar"></i></div>
                                    <div class="media-body">
                                        <label>Loan Application Date</label>
                                        <div class="date">
                                            <span>{{ shortendDateFormat($loan->application_date) }}</span>
                                            <a href="#"><i class="icon ion-md-arrow-dropdown"></i></a>
                                        </div>
                                    </div>
                                </div><!-- media -->
                            </div>
                            <div class="col-6 col-md-4 col-xl">
                                <div class="media">
                                    <div><i class="icon ion-ios-calendar"></i></div>
                                    <div class="media-body">
                                        <label>Loan Disbursement Date</label>
                                        <div class="date">
                                            <span>{{ shortendDateFormat($loan->disbursement_date ?? $loan->maturity_date) }}</span>
                                            <a href="#"><i class="icon ion-md-arrow-dropdown"></i></a>
                                        </div>
                                    </div>
                                </div><!-- media -->
                            </div>
                            <div class="col-6 col-md-4 col-xl">
                                <div class="media">
                                    <div><i class="icon ion-ios-calendar"></i></div>
                                    <div class="media-body">
                                        <label>Loan End Date</label>
                                        <div class="date">
                                            <span>{{ shortendDateFormat($loan->end_date) }}</span>
                                            <a href="#"><i class="icon ion-md-arrow-dropdown"></i></a>
                                        </div>
                                    </div>
                                </div><!-- media -->
                            </div>
                            <div class="col-6 col-md-4 col-xl mg-t-15 mg-xl-t-0">
                                <div class="media">
                                    <div><i class="icon ion-md-person"></i></div>
                                    <div class="media-body">
                                        <label>Loan Type</label>
                                        <div class="date">
                                            <span>{{ ucwords($loan->loan_type) }}</span>
                                            <a href="#"><i class="icon ion-md-arrow-dropdown"></i></a>
                                        </div>
                                    </div>
                                </div><!-- media -->
                            </div>
                            <div class="col-md-4 col-xl mg-t-15 mg-xl-t-0">
                                <div class="media">
                                    <div><i class="icon ion-md-stats"></i></div>
                                    <div class="media-body">
                                        <label>Loan Number</label>
                                        <div class="date">
                                            <span>{{ $loan->loan_no }}</span>
                                            <a href="#"><i class="icon ion-md-arrow-dropdown"></i></a>
                                        </div>
                                    </div>
                                </div><!-- media -->
                            </div>
                        </div><!-- row -->
                    </div><!-- card-header -->
                    <div class="card-body" style="border-radius: 0 0 12px 12px;">
                        <div class="row row-sm">
                            <div class="col-6 col-lg-3">
                                <label class="az-content-label">Principal Amount</label>
                                <h2><span>{!! showAmount($loan->principal_amount ?? 0) !!}</h2>
                                <div class="desc up">
                                    <i class="icon ion-md-stats"></i>
                                    {{-- <span><strong>12.09%</strong> (30 days)</span> --}}
                                </div>
                            </div><!-- col -->
                            <div class="col-6 col-lg-3">
                                <label class="az-content-label">Interest Amount</label>
                                <h2><span>{!! showAmount($loan->interest_amount ?? 0) !!}</span></h2>
                                <div class="desc up">
                                    <i class="icon ion-md-stats"></i>
                                    {{-- <span><strong>12.09%</strong> (30 days)</span> --}}
                                </div>
                            </div><!-- col -->
                            <div class="col-6 col-lg-3 mg-t-20 mg-lg-t-0">
                                <label class="az-content-label">Repayment Amount</label>
                                <h2 class="mb-0">
                                    <small>
                                        @php
                                            $repayment = $loan->repayment_amount ?? 0;
                                        @endphp

                                        @if ($repayment <= 0)
                                            <span class="text-success d-flex align-items-center gap-1">
                                                Cleared <i class="fa fa-check-circle"></i>
                                            </span>
                                        @else
                                            <span>{!! showAmount($repayment) !!}</span>
                                        @endif
                                    </small>
                                </h2>
                                <div class="desc down">
                                    <i class="icon ion-md-stats"></i>
                                    {{-- <span><strong>0.51%</strong> (30 days)</span> --}}
                                </div>
                            </div><!-- col -->
                            <div class="col-6 col-lg-3 mg-t-20 mg-lg-t-0">
                                <label class="az-content-label">Repaid Amount</label>
                                <h2><span>{!! showAmount($loan->repaid_amount ?? 0) !!}</span></h2>
                                <div class="desc up">
                                    <i class="icon ion-md-stats"></i>
                                    @php
                                        $collectedPercentage =
                                            $loan->repaid_amount != 0
                                                ? round(($loan->repaid_amount / $loan->principal_amount) * 100, 2)
                                                : 0;
                                        if ($collectedPercentage > 100) {
                                            $collectedPercentage = 100;
                                        }
                                    @endphp
                                    <span><strong>{{ $collectedPercentage }}%</strong> (Paid)</span>
                                </div>
                            </div><!-- col -->
                        </div><!-- row -->
                    </div><!-- card-body -->
                </div><!-- card -->
            </div><!-- az-content-body -->
            <!--dummy review-->
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="clearfix">
                                <div class="float-left">
                                    <h4 class="card-title">Statistics Overview</h4>
                                </div>
                                <div class="float-right">
                                    <span class="btn btn-xs btn-secondary">Loan Status:
                                        @if ($loan->status == 0)
                                            SUBMITTED
                                        @endif
                                        @if ($loan->status == 1)
                                            UNDER REVIEW
                                        @endif
                                        @if ($loan->status == 2)
                                            REVIEWED
                                        @endif
                                        @if ($loan->status == 3)
                                            APPROVED
                                        @endif
                                        @if ($loan->status == 4)
                                            REJECTED
                                        @endif
                                        @if ($loan->status == 5)
                                            Disbursed
                                        @endif
                                    </span>
                                    @if ($loan->status == 0)
                                        <button type="button" class="btn btn-xs btn-info mr-1" data-toggle="modal"
                                            data-target="#reviewModel"> <i class="fa fa-arrow-right"></i> Send For
                                            Review </button>
                                        <div class="modal fade" id="reviewModel" tabindex="-1" role="dialog"
                                            aria-hidden="true">
                                            <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
                                                <div class="modal-content border-0">
                                                    <div class="modal-body">
                                                        <div class="alert alert-fwarning" role="alert">
                                                            <i
                                                                class="fa fa-exclamation-triangle d-block display-4 mt-2 mb-3 text-warning text-center"></i>
                                                            <h5 class="text-center">Are you sure you want to submit
                                                                the loan <strong>#{{ $loan->loan_no }}</strong> for
                                                                Review?</h5>
                                                            <form action="#" method="POST" id="review_form">
                                                                @csrf
                                                                <input type="hidden" name="id" class="form-control"
                                                                    value="{{ $loan->id }}">
                                                                <div class="form-group text-center mt-3">
                                                                    <button type="button" class="btn btn-sm btn-dark"
                                                                        data-dismiss="modal">No, Cancel</button>
                                                                    <button type="submit" class="btn btn-sm btn-success"
                                                                        id="btn_review">Yes, Submit</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                    @if ($loan->status == 2)
                                        <button type="button" class="btn btn-xs btn-info mr-1" data-toggle="modal"
                                            data-target="#approveModel"> <i class="fa fa-plus"></i> Approve </button>
                                        <div class="modal fade" id="approveModel" tabindex="-1" role="dialog"
                                            aria-hidden="true">
                                            <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
                                                <div class="modal-content border-0">
                                                    <div class="modal-body">
                                                        <div class="alert alert-fwarning" role="alert">
                                                            <i
                                                                class="fa fa-exclamation-triangle d-block display-4 mt-2 mb-3 text-warning text-center"></i>
                                                            <h5 class="text-center">Are you sure you want to
                                                                approve this loan?</h5>
                                                            <form action="#" method="POST" id="approve_form">
                                                                @csrf
                                                                <input type="hidden" name="loan_id" class="form-control"
                                                                    value="{{ $loan->id }}">
                                                                <div class="form-group text-center mt-3">
                                                                    <button type="button" class="btn btn-sm btn-dark"
                                                                        data-dismiss="modal">No, Cancel</button>
                                                                    <button type="submit" class="btn btn-sm btn-success"
                                                                        id="btn_payment">Yes, Approve</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <button type="button" class="btn btn-xs btn-danger mr-1" data-toggle="modal"
                                            data-target="#rejectModel"> <i class="fa fa-trash"></i> Reject </button>
                                        <div class="modal fade" id="rejectModel" tabindex="-1" role="dialog"
                                            aria-hidden="true">
                                            <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
                                                <div class="modal-content border-0">
                                                    <div class="modal-body">
                                                        <div class="alert alert-fwarning" role="alert">
                                                            <i
                                                                class="fa fa-exclamation-triangle d-block display-4 mt-2 mb-3 text-warning text-center"></i>
                                                            <h5 class="text-center">Are you sure you want to reject
                                                                this loan?</h5>
                                                            <form action="#" method="POST" id="reject_form">
                                                                @csrf
                                                                <div class="form-group text-center mt-3">
                                                                    <button type="button" class="btn btn-sm btn-dark"
                                                                        data-dismiss="modal">No, Cancel</button>
                                                                    <button type="submit" class="btn btn-sm btn-danger"
                                                                        id="btn_payment">Yes, Reject</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                    <!-- <button type="button" class="btn btn-xs btn-warning" data-toggle="modal" data-target="#discardModel"> <i class="fa fa-trash"></i> Discard </button>
                                                                                                                                                                   <div class="modal fade" id="discardModel" tabindex="-1" role="dialog" aria-hidden="true">
                                                                                                                                                                      <div class="modal-dialog modal-dialog-centered" role="document">
                                                                                                                                                                      <div class="modal-content">
                                                                                                                                                                         <div class="modal-body">
                                                                                                                                                                            <h4 class="card-title mb-4"> Discard Loan </h4>
                                                                                                                                                                            <form action="#" method="POST" id="discard_form">
                                                                                                                                                                              @csrf
                                                                                                                                                                              <input type="hidden" name="loan_id" class="form-control" value="{{ $loan->id }}">
                                                                                                                                                                              <div class="form-group mb-3">
                                                                                                                                                                                    <label for="expense_item">Specify the reason(s) for discarding loan</label>
                                                                                                                                                                                    <textarea name="borrower_statment" class="form-control" id="borrower_statment" rows="6"></textarea>
                                                                                                                                                                                    <span class="invalid-feedback"></span>
                                                                                                                                                                                </div>
                                                                                                                                                                                <div class="form-group">
                                                                                                                                                                                   <button type="button" class="btn btn-sm btn-dark" data-dismiss="modal">Cancel</button>
                                                                                                                                                                                   <button type="submit" class="btn btn-sm btn-info" id="btn_payment">Discard Loan</button>
                                                                                                                                                                                </div>
                                                                                                                                                                            </form>
                                                                                                                                                                         </div>
                                                                                                                                                                      </div>
                                                                                                                                                                   </div>
                                                                                                                                                                </div> -->


                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <!-- Loan Amount Distribution -->
                <div class="col-md-4">
                    <div class="card mb-4"
                        style="border-radius: 10px; border: none; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);">
                        <div class="card-header"
                            style="background-color: #f8f9fa; color: #333; font-weight: 600; border-radius: 10px 10px 0 0; border-bottom: none;">
                            Loan Amount Distribution
                        </div>
                        <div class="card-body">
                            <div id="loanAmountDistribution"></div>
                        </div>
                    </div>
                </div>

                <!-- Loan Data Summary -->
                <div class="col-md-4">
                    <div class="card mb-4"
                        style="border-radius: 10px; border: none; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);">
                        <div class="card-header"
                            style="background-color: #f8f9fa; color: #333; font-weight: 600; border-radius: 10px 10px 0 0; border-bottom: none;">
                            Loan Data Summary
                        </div>
                        <div class="card-body">
                            <div id="loanInfo"></div>
                        </div>
                    </div>
                </div>

                <!-- Loan Overview -->
                <div class="col-md-4">
                    <div class="card mb-4"
                        style="border-radius: 10px; border: none; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);">
                        <div class="card-header"
                            style="background-color: #f8f9fa; color: #333; font-weight: 600; border-radius: 10px 10px 0 0; border-bottom: none;">
                            Loan Overview
                        </div>
                        <div class="card-body">
                            <label class="text-gray-600">Information Overview</label>
                            <p class="invoice-info-row"><span>Loan ID:</span><span>{{ $loan->loan_no }}</span></p>
                            <p class="invoice-info-row">
                                <span>Member:</span><span>{{ ucwords(strtolower($loan->member->fname)) }}</span>
                            </p>
                            <p class="invoice-info-row"><span>Loan
                                    Product:</span><span>{{ optional(optional($loan)->loanproduct)->name }}</span></p>
                            <p class="invoice-info-row"><span>Interest Rate:</span>
                                <span>{{ optional(optional($loan)->loanproduct)->interest_rate }}% per
                                    {{ ucfirst(optional(optional($loan)->loanproduct)->duration) }}</span>
                            </p>
                            <p class="invoice-info-row"><span>Loan Period:</span>
                                <span>{{ $loan->loan_period }}
                                    @if (optional(optional($loan)->loanproduct)->duration == 'day')
                                        Days
                                    @elseif (optional(optional($loan)->loanproduct)->duration == 'week')
                                        Weeks
                                    @elseif (optional(optional($loan)->loanproduct)->duration == 'month')
                                        Months
                                    @endif
                                </span>
                            </p>
                            <p class="invoice-info-row"><span>Release
                                    Date:</span><span>{{ dateFormat($loan->disbursement_date ?? $loan->maturity_date) }}</span>
                            </p>

                            <p class="invoice-info-row"><span>Loan End
                                    Date:</span><span>{{ dateFormat($loan->end_date) }}</span></p>
                            <p class="invoice-info-row"><span>Loan Status:</span>
                                @if ($loan->status == 1)
                                    <span class="badge badge-warning">Under review</span>
                                @elseif ($loan->status == 2)
                                    <span class="badge badge-success">Reviewed</span>
                                @elseif ($loan->status == 3)
                                    <span class="badge badge-success">Approved</span>
                                @elseif ($loan->status == 4)
                                    <span class="badge badge-danger">Rejected</span>
                                @elseif ($loan->status == 5)
                                    <span class="badge badge-info">Disbursed</span>
                                @elseif ($loan->status == 6)
                                    <span class="badge badge-danger">cancelled</span>
                                @else
                                    <span class="badge badge-info" style='background-color:gray'>Submitted</span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <!--guarantors-->
        <div class="tab-pane fade" id="guarantors" role="tabpanel" aria-labelledby="guarantors-tab">
            <div class="row">
                <div class="col-xl-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-white border-bottom pt-4 pb-3">
                            <h6 class="card-title mb-0 text-dark font-weight-600">
                                <i class="fas fa-user-shield text-primary mr-2"></i>Loan Guarantors
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="modal fade" id="guarantorModel" tabindex="-1">
                                <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                                    <div class="modal-content">
                                        <div class="modal-body">
                                            <h4 class="card-title mb-4"> Loan Guarantor Form</h4>
                                            <form action="#" method="POST" id="guarantor_form">
                                                @csrf
                                                <input type="hidden" name="loan_id" class="form-control"
                                                    value="{{ $loan->id }}">
                                                <input type="hidden" name="member_id" class="form-control"
                                                    value="{{ $loan->member_id }}">
                                                <div class="form-group row">
                                                    <label for="is_member" class="col-sm-3 col-form-label">Is a
                                                        Member</label>
                                                    <div class="col-sm-9  col-form-label">
                                                        <div class="custom-control custom-radio custom-control-inline">
                                                            <input type="radio" id="yes" name="is_member"
                                                                class="custom-control-input" value="1" checked>
                                                            <label class="custom-control-label" for="yes">YES</label>
                                                        </div>
                                                        <div class="custom-control custom-radio custom-control-inline">
                                                            <input type="radio" id="no" name="is_member"
                                                                class="custom-control-input" value="0">
                                                            <label class="custom-control-label" for="no">NO</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div id="yesMember">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="form-group">
                                                                <label for="member_id" class="form-label">Member</label>
                                                                <select class="form-control" name="member_id"
                                                                    id="member_id">
                                                                    <option value="">select member</option>
                                                                    @foreach ($members as $data)
                                                                        @if ($data->member_type == 'individual')
                                                                            <option value="{{ $data->id }}">
                                                                                {{ $data->fname }} -
                                                                                {{ $data->lname }}</option>
                                                                        @endif
                                                                        @if ($data->member_type == 'group')
                                                                            <option value="{{ $data->id }}">
                                                                                {{ $data->fname }}</option>
                                                                        @endif
                                                                    @endforeach
                                                                </select>
                                                                <span class="invalid-feedback"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div id="noMember" style="display:none;">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="name" class="form-label">Names:</label>
                                                                <input type="text" name="name" id="name"
                                                                    class="form-control">
                                                                <span class="invalid-feedback"></span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="email" class="form-label">Email</label>
                                                                <input type="email" name="email" id="email"
                                                                    class="form-control">
                                                                <span class="invalid-feedback"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="telephone"
                                                                    class="form-label">Telephone</label>
                                                                <input type="text" name="telephone" id="telephone"
                                                                    class="form-control">
                                                                <span class="invalid-feedback"></span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="occupation"
                                                                    class="form-label">Occupation</label>
                                                                <input type="text" name="occupation" id="occupation"
                                                                    class="form-control">
                                                                <span class="invalid-feedback"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="address" class="form-label">Address</label>
                                                                <textarea name="address" class="form-control" id="address" rows="2"></textarea>
                                                                <span class="invalid-feedback"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row mt-4">
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <button type="button" class="btn btn-sm btn-secondary"
                                                                data-dismiss="modal">Cancel</button>
                                                            <button type="submit" class="btn btn-sm btn-theme"
                                                                id="btn_guarantor">Add Guarantor</button>
                                                        </div>
                                                    </div>
                                                </div>

                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="card-title mb-0">Loan Guarantors</h6>
                                <button type="button" class="btn btn-dark btn-sm btn-theme" data-toggle="modal"
                                    data-target="#guarantorModel"> <i class="fa fa-plus"></i> Add
                                    Guarantor</button>
                            </div>
                            @if ($guarantors->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead class="bg-light">
                                            <tr class="border-top">
                                                <th class="border-0 text-muted font-weight-600 text-uppercase small"
                                                    style="width: 5%">#</th>
                                                <th class="border-0 text-muted font-weight-600 text-uppercase small">Names
                                                </th>
                                                <th class="border-0 text-muted font-weight-600 text-uppercase small">Email
                                                </th>
                                                <th class="border-0 text-muted font-weight-600 text-uppercase small">
                                                    Telephone</th>
                                                <th class="border-0 text-muted font-weight-600 text-uppercase small">Remark
                                                </th>
                                                <th class="border-0 text-muted font-weight-600 text-uppercase small">Action
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php $i = 0; @endphp
                                            @foreach ($guarantors as $row)
                                                @php $i++; @endphp
                                                <tr class="align-middle">
                                                    <td class="border-bottom font-weight-500">{{ $i }}</td>
                                                    @if ($row->is_member == 1)
                                                        <td class="border-bottom">
                                                            <span class="text-dark font-weight-500">
                                                                @if (optional($row->member)->member_type == 'individual')
                                                                    {{ $row->member->title }} {{ $row->member->fname }}
                                                                    {{ $row->member->lname }}
                                                                @endif
                                                                @if (optional($row->member)->member_type == 'group')
                                                                    {{ $row->member->fname }}
                                                                @endif
                                                            </span>
                                                        </td>
                                                        <td class="border-bottom">
                                                            <span
                                                                class="text-dark small">{{ optional($row->member)->email }}</span>
                                                        </td>
                                                        <td class="border-bottom">
                                                            <span
                                                                class="text-dark small">{{ optional($row->member)->telephone }}</span>
                                                        </td>
                                                        <td class="border-bottom">
                                                            <span class="badge badge-info">Member</span>
                                                        </td>
                                                    @endif
                                                    @if ($row->is_member == 0 && $row->member)
                                                        <td class="border-bottom">
                                                            <span
                                                                class="text-dark font-weight-500">{{ $row->name }}</span>
                                                        </td>
                                                        <td class="border-bottom">
                                                            <span class="text-dark small">{{ $row->email }}</span>
                                                        </td>
                                                        <td class="border-bottom">
                                                            <span class="text-dark small">{{ $row->telephone }}</span>
                                                        </td>
                                                        <td class="border-bottom">
                                                            <span class="badge badge-warning">Non Member</span>
                                                        </td>
                                                    @endif
                                                    <td class="border-bottom">
                                                        @if ($row->is_member == 1 && $row->member)
                                                            <a href="{{ route('webmaster.member.dashboard', $row->member->member_no) }}"
                                                                class="btn btn-xs btn-theme"><i class="fa fa-eye"></i></a>
                                                        @endif
                                                        @if ($row->is_member == 0 && $row->member)
                                                            <button type="button" class="btn btn-xs btn-theme"
                                                                data-toggle="modal"
                                                                data-target="#editGuarantorModel{{ $row->id }}">
                                                                <i class="far fa-edit"></i></button>

                                                            <div class="modal fade"
                                                                id="editGuarantorModel{{ $row->id }}"
                                                                tabindex="-1">
                                                                <div class="modal-dialog modal-dialog-centered"
                                                                    role="document">
                                                                    <div class="modal-content">
                                                                        <div class="modal-body">
                                                                            <h4 class="card-title mb-4"> Edit Loan
                                                                                Guarantor Information</h4>
                                                                            <form action="#" method="POST"
                                                                                class="edit_guarantor_form">
                                                                                @csrf
                                                                                <input type="hidden" name="id"
                                                                                    value="{{ $row->id }}">
                                                                                <div class="form-group row">
                                                                                    <label for="name"
                                                                                        class="col-sm-3 col-form-label">Names</label>
                                                                                    <div class="col-sm-9">
                                                                                        <input type="text"
                                                                                            name="name" id="name"
                                                                                            class="form-control"
                                                                                            value="{{ $row->name }}">
                                                                                        <span
                                                                                            class="invalid-feedback"></span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="form-group row">
                                                                                    <label for="email"
                                                                                        class="col-sm-3 col-form-label">Email</label>
                                                                                    <div class="col-sm-9">
                                                                                        <input type="email"
                                                                                            name="email" id="email"
                                                                                            class="form-control"
                                                                                            value="{{ $row->email }}">
                                                                                        <span
                                                                                            class="invalid-feedback"></span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="form-group row">
                                                                                    <label for="telephone"
                                                                                        class="col-sm-3 col-form-label">Telephone</label>
                                                                                    <div class="col-sm-9">
                                                                                        <input type="text"
                                                                                            name="telephone"
                                                                                            id="telephone"
                                                                                            class="form-control"
                                                                                            value="{{ $row->telephone }}">
                                                                                        <span
                                                                                            class="invalid-feedback"></span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="form-group row">
                                                                                    <label for="occupation"
                                                                                        class="col-sm-3 col-form-label">Occupation</label>
                                                                                    <div class="col-sm-9">
                                                                                        <input type="text"
                                                                                            name="occupation"
                                                                                            id="occupation"
                                                                                            class="form-control"
                                                                                            value="{{ $row->occupation }}">
                                                                                        <span
                                                                                            class="invalid-feedback"></span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="form-group row">
                                                                                    <label for="address"
                                                                                        class="col-sm-3 col-form-label">Address</label>
                                                                                    <div class="col-sm-9">
                                                                                        <textarea name="address" class="form-control" id="address" rows="2">{{ $row->address }}</textarea>
                                                                                        <span
                                                                                            class="invalid-feedback"></span>
                                                                                    </div>
                                                                                </div>

                                                                                <div class="form-group row">
                                                                                    <label
                                                                                        class="col-sm-3 col-form-label"></label>
                                                                                    <div class="col-sm-9">
                                                                                        <div class="form-group">
                                                                                            <button type="button"
                                                                                                class="btn btn-sm btn-secondary"
                                                                                                data-dismiss="modal">Cancel</button>
                                                                                            <button type="submit"
                                                                                                class="btn btn-sm btn-theme edit_guarantor">Update
                                                                                                Guarantor</button>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>

                                                                            </form>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @endif
                                                        <button type="button" class="btn btn-xs btn-danger"
                                                            data-toggle="modal"
                                                            data-target="#deleteGuarantorModel{{ $row->id }}"> <i
                                                                class="fa fa-trash"></i></button>
                                                        <div class="modal fade"
                                                            id="deleteGuarantorModel{{ $row->id }}" tabindex="-1"
                                                            role="dialog" aria-hidden="true">
                                                            <div class="modal-dialog modal-sm modal-dialog-centered"
                                                                role="document">
                                                                <div class="modal-content border-0">
                                                                    <div class="modal-body">
                                                                        <div class="alert alert-fwarning" role="alert">
                                                                            <i
                                                                                class="fa fa-exclamation-triangle d-block display-4 mt-2 mb-3 text-warning text-center"></i>
                                                                            <h3 class="text-center">Delete Guarantor
                                                                                {{ $row->name }}?</h3>
                                                                            <form action="#" method="POST"
                                                                                class="delete_guarantor_form">
                                                                                @csrf
                                                                                <input type="hidden" name="id"
                                                                                    value="{{ $row->id }}">
                                                                                <div class="form-group text-center mt-3">
                                                                                    <button type="button"
                                                                                        class="btn btn-dark"
                                                                                        data-dismiss="modal">No,
                                                                                        Cancel</button>
                                                                                    <button type="submit"
                                                                                        class="btn btn-danger delete_guarantor">Yes,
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
                                <div class="d-flex flex-column align-items-center py-4">
                                    <img src="{{ asset('assets/uploads/defaults/nodata.png') }}" width="200">
                                    <span class="mt-3 text-muted">No Guarantors</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--collaterals-->
        <div class="tab-pane fade" id="collaterals" role="tabpanel" aria-labelledby="collaterals-tab">
            <div class="row">
                <div class="col-xl-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-white border-bottom pt-4 pb-3">
                            <h6 class="card-title mb-0 text-dark font-weight-600">
                                <i class="fas fa-lock text-primary mr-2"></i>Loan Collaterals
                            </h6>
                        </div>
                        <div class="card-body">

                            <div class="modal fade" id="collateralModel" tabindex="-1" role="dialog"
                                aria-hidden="true">
                                <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                                    <div class="modal-content">
                                        <div class="modal-body">
                                            <h4 class="card-title mb-4">Loan Collateral Information Form</h4>
                                            <form action="#" method="POST" id="collateral_form">
                                                @csrf
                                                <input type="hidden" name="loan_id" class="form-control"
                                                    value="{{ $loan->id }}">
                                                <input type="hidden" name="loan_no" class="form-control"
                                                    value="{{ $loan->loan_no }}">
                                                <input type="hidden" name="member_id" class="form-control"
                                                    value="{{ $loan->member_id }}">

                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="item_id">Collateral Item</label>
                                                            <select class="form-control" name="item_id" id="item_id">
                                                                <option value="">select item</option>
                                                                @foreach ($collateral_items as $data)
                                                                    <option value="{{ $data->id }}">
                                                                        {{ $data->name }}</option>
                                                                @endforeach
                                                            </select>
                                                            <span class="invalid-feedback"></span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="collateral_name">Collateral Name</label>
                                                            <input type="text" name="collateral_name"
                                                                id="collateral_name" class="form-control">
                                                            <span class="invalid-feedback"></span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="estimate_value">Estimate Cost Value</label>
                                                            <input type="text" name="estimate_value"
                                                                id="estimate_value" class="form-control">
                                                            <span class="invalid-feedback"></span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="remarks">Collateral Remarks</label>
                                                            <input type="text" name="remarks" id="remarks"
                                                                class="form-control">
                                                            <span class="invalid-feedback"></span>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="collateral_photo">Collateral Photo</label>
                                                            <div class="image-upload image-uploadx">
                                                                <div class="thumb thumbx">
                                                                    <img alt="image" class="mr-3"
                                                                        id="collateral_preview"
                                                                        src="{{ asset('assets/uploads/defaults/author.png') }}"
                                                                        width="60">
                                                                    <div class="upload-file">
                                                                        <input type="file" name="collateral_photo"
                                                                            class="form-control file-upload"
                                                                            id="collateral_photo">
                                                                        <label for="collateral_photo"
                                                                            class="btn bg-secondary">upload photo
                                                                        </label>
                                                                        <span class="invalid-feedback"></span>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row mt-3">
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <button type="button" class="btn btn-sm btn-secondary"
                                                                data-dismiss="modal">Cancel</button>
                                                            <button type="submit" class="btn btn-sm btn-theme"
                                                                id="btn_collateral">Add Collateral</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="card-title mb-0">Loan Collaterals</h6>
                                <button type="button" class="btn btn-dark btn-sm btn-theme" data-toggle="modal"
                                    data-target="#collateralModel"><i class="fa fa-plus"></i> Add Collateral</button>
                            </div>
                            @if ($collaterals->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead class="bg-light">
                                            <tr class="border-top">
                                                <th class="border-0 text-muted font-weight-600 text-uppercase small"
                                                    style="width: 5%">#</th>
                                                <th class="border-0 text-muted font-weight-600 text-uppercase small">Item
                                                </th>
                                                <th class="border-0 text-muted font-weight-600 text-uppercase small">
                                                    Collateral Name</th>
                                                <th class="border-0 text-muted font-weight-600 text-uppercase small">Photo
                                                </th>
                                                <th
                                                    class="border-0 text-muted font-weight-600 text-uppercase small text-right">
                                                    Estimate Value</th>
                                                <th class="border-0 text-muted font-weight-600 text-uppercase small">Action
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php $i = 0; @endphp
                                            @foreach ($collaterals as $row)
                                                @php $i++; @endphp
                                                <tr class="align-middle">
                                                    <td class="border-bottom font-weight-500">{{ $i }}</td>
                                                    <td class="border-bottom">
                                                        <span class="text-dark small">{{ $row->item->name }}</span>
                                                    </td>
                                                    <td class="border-bottom">
                                                        <span class="text-dark font-weight-500">{{ $row->name }}</span>
                                                    </td>
                                                    <td class="border-bottom">
                                                        <img src="{{ asset('assets/uploads/loans/' . $row->photo) }}"
                                                            alt="" width="50" class="rounded">
                                                    </td>
                                                    <td class="border-bottom text-right">
                                                        <span
                                                            class="text-dark font-weight-600">{!! showAmount($row->estimate_value) !!}</span>
                                                    </td>
                                                    <td class="border-bottom">
                                                        <button type="button" class="btn btn-xs btn-theme"
                                                            data-toggle="modal"
                                                            data-target="#editCollateralModel{{ $row->id }}"> <i
                                                                class="far fa-edit"></i></button>

                                                        <div class="modal fade"
                                                            id="editCollateralModel{{ $row->id }}" tabindex="-1">
                                                            <div class="modal-dialog modal-dialog-centered"
                                                                role="document">
                                                                <div class="modal-content">
                                                                    <div class="modal-body">
                                                                        <h4 class="card-title mb-4"> Edit Loan
                                                                            Collateral
                                                                            Information</h4>
                                                                        <form action="#" method="POST"
                                                                            class="edit_collateral_form">
                                                                            @csrf
                                                                            <input type="hidden" name="id"
                                                                                value="{{ $row->id }}">
                                                                            <div class="form-group">
                                                                                <label for="item_id">Collateral
                                                                                    Item</label>
                                                                                <select class="form-control"
                                                                                    name="item_id" id="item_id">
                                                                                    @foreach ($collateral_items as $data)
                                                                                        <option
                                                                                            {{ $data->id == $row->item_id ? 'selected' : '' }}
                                                                                            value="{{ $data->id }}">
                                                                                            {{ $data->name }}
                                                                                        </option>
                                                                                    @endforeach
                                                                                </select>
                                                                                <span class="invalid-feedback"></span>
                                                                            </div>
                                                                            <div class="form-group">
                                                                                <label for="collateral_name">Collateral
                                                                                    Name</label>
                                                                                <input type="text"
                                                                                    name="collateral_name"
                                                                                    id="collateral_name"
                                                                                    class="form-control"
                                                                                    value="{{ $row->name }}">
                                                                                <span class="invalid-feedback"></span>
                                                                            </div>

                                                                            <div class="form-group">
                                                                                <label for="collateral_photo1">Collateral
                                                                                    Photo</label>
                                                                                <div class="image-upload image-uploadx">
                                                                                    <div class="thumb thumbx">
                                                                                        <img alt="image"
                                                                                            class="mr-3 collateral_preview1"
                                                                                            src="{{ asset('assets/uploads/loans/' . $row->photo) }}"
                                                                                            width="60">
                                                                                        <div class="upload-file">
                                                                                            <input type="file"
                                                                                                name="collateral_photo"
                                                                                                class="form-control file-upload collateral_photo1">
                                                                                            <label for="collateral_photo1"
                                                                                                class="btn bg-secondary">upload
                                                                                                photo </label>
                                                                                            <span
                                                                                                class="invalid-feedback"></span>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>

                                                                            </div>

                                                                            <div class="form-group">
                                                                                <label for="estimate_value">Estimate
                                                                                    Cost
                                                                                    Value</label>
                                                                                <input type="text"
                                                                                    name="estimate_value"
                                                                                    id="estimate_value"
                                                                                    class="form-control"
                                                                                    value="{{ $row->estimate_value }}">
                                                                                <span class="invalid-feedback"></span>
                                                                            </div>

                                                                            <div class="form-group">
                                                                                <label for="remarks">Collateral
                                                                                    Remarks</label>
                                                                                <textarea name="remarks" class="form-control" id="remarks" rows="3">{{ $row->remarks }}</textarea>
                                                                                <span class="invalid-feedback"></span>
                                                                            </div>


                                                                            <div class="form-group">
                                                                                <button type="button"
                                                                                    class="btn btn-sm btn-secondary"
                                                                                    data-dismiss="modal">Cancel</button>
                                                                                <button type="submit"
                                                                                    class="btn btn-sm btn-theme edit_collateral">Update
                                                                                    Collateral</button>
                                                                            </div>

                                                                        </form>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <button type="button" class="btn btn-xs btn-danger"
                                                            data-toggle="modal"
                                                            data-target="#deleteCollateralModel{{ $row->id }}">
                                                            <i class="fa fa-trash"></i></button>
                                                        <div class="modal fade"
                                                            id="deleteCollateralModel{{ $row->id }}" tabindex="-1"
                                                            role="dialog" aria-hidden="true">
                                                            <div class="modal-dialog modal-sm modal-dialog-centered"
                                                                role="document">
                                                                <div class="modal-content border-0">
                                                                    <div class="modal-body">
                                                                        <div class="alert alert-fwarning" role="alert">
                                                                            <i
                                                                                class="fa fa-exclamation-triangle d-block display-4 mt-2 mb-3 text-warning text-center"></i>
                                                                            <h3 class="text-center">Delete Collateral
                                                                                {{ $row->name }}?</h3>
                                                                            <form action="#" method="POST"
                                                                                class="delete_collateral_form">
                                                                                @csrf
                                                                                <input type="hidden" name="id"
                                                                                    value="{{ $row->id }}">
                                                                                <div class="form-group text-center mt-3">
                                                                                    <button type="button"
                                                                                        class="btn btn-dark"
                                                                                        data-dismiss="modal">No,
                                                                                        Cancel</button>
                                                                                    <button type="submit"
                                                                                        class="btn btn-danger delete_collateral">Yes,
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
                                <div class="d-flex flex-column align-items-center py-4">
                                    <img src="{{ asset('assets/uploads/defaults/nodata.png') }}" width="200">
                                    <span class="mt-3 text-muted">No Collaterals</span>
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
                    @if ($repayments->count() > 0)
                        <div class="card shadow-sm border-0">
                            <div class="card-header bg-white border-bottom pt-4 pb-3">
                                <h6 class="card-title mb-0 text-dark font-weight-600">
                                    <i class="fas fa-cash-register text-primary mr-2"></i>Loan Repayments
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0 repaymentTable">
                                        <thead class="bg-light">
                                            <tr class="border-top">
                                                <th class="border-0 text-muted font-weight-600 text-uppercase small"
                                                    style="width: 5%">#</th>
                                                <th class="border-0 text-muted font-weight-600 text-uppercase small text-right">Due
                                                    Date</th>
                                                <th
                                                    class="border-0 text-muted font-weight-600 text-uppercase small text-right">
                                                    Amount Due(including fees)</th>
                                                <th
                                                    class="border-0 text-muted font-weight-600 text-uppercase small text-right">
                                                    Repaid Amount</th>
                                                <th
                                                    class="border-0 text-muted font-weight-600 text-uppercase small text-right">
                                                    Balance</th>
                                                <th class="border-0 text-muted font-weight-600 text-uppercase small text-right">Paid
                                                    On</th>
                                                <th class="border-0 text-muted font-weight-600 text-uppercase small">Status
                                                </th>
                                                <th class="border-0 text-muted font-weight-600 text-uppercase small">Action
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($repayments as $row)
                                                <tr class="align-middle">
                                                    <td class="border-bottom font-weight-500">{{ $loop->iteration }}</td>
                                                    <td class="border-bottom">
                                                        <span
                                                            class="text-dark small">{{ dateFormat($row->due_date) }}</span>
                                                    </td>
                                                    <td class="border-bottom text-right">
                                                        <span
                                                            class="text-dark font-weight-600">{!! showAmount($row->amount_due + $per_fees) !!}</span>
                                                    </td>
                                                    <td class="border-bottom text-right">
                                                        <span
                                                            class="text-success font-weight-600">{!! showAmount($row->amount_paid) !!}</span>
                                                    </td>
                                                    <td class="border-bottom text-right">
                                                        <span class="text-warning font-weight-600">
                                                            {!! showAmount(max(0, $row->balance_amount)) !!}</span>
                                                    </td>
                                                    <td class="border-bottom">
                                                        <span
                                                            class="text-dark small">{{ dateFormat($row->payment_date) }}</span>
                                                    </td>
                                                    <td class="border-bottom">
                                                        @if ($row->payment_status === 'partial')
                                                            <span class="badge badge-warning">Partial</span>
                                                        @elseif ($row->payment_status === 'paid')
                                                            <span class="badge badge-success">Full</span>
                                                        @else
                                                            <span class="badge badge-secondary">Unknown</span>
                                                        @endif
                                                    </td>
                                                    <td class="border-bottom text-center">
                                                        <div
                                                            style="display: flex; gap: 5px; justify-content: center; align-items: center;">
                                                            <a data-href="{{ route('webmaster.loanpayment.edit', $row->id) }}"
                                                                class="btn btn-outline-primary btn-sm editPayment"
                                                                title="Edit Payment">
                                                                <i class="fas fa-pen"></i>
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="card shadow-sm border-0">
                            <div class="card-body py-4">
                                <div class="d-flex flex-column align-items-center py-4">
                                    <img src="{{ asset('assets/uploads/defaults/nodata.png') }}" width="200">
                                    <span class="mt-3 text-muted">No Repayments</span>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        <!-- repayment schedule-->
        <div class="tab-pane fade" id="repaymentschedule" role="tabpanel" aria-labelledby="repaymentschedule-tab">
            <div class="row">
                <div class="col-xl-12">
                    <div class="card"
                        style="border-radius: 10px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1); border: none; background-color: #f8f9fa;">
                        <div class="card-header"
                            style="background-color: transparent; border-bottom: none; padding: 20px;">
                            <h5 class="card-title mb-0 text-dark font-weight-600">
                                {{ ucwords(strtolower($loan->member->title)) }}.
                                {{ ucwords(strtolower($loan->member->fname)) }}
                                {{ ucwords(strtolower($loan->member->lname)) }}'s Loan Repayment Schedule</h5>
                        </div>
                        <div class="card-body" style="padding: 20px;">
                            <div class="repaymentContainer">

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--documents-->
        <div class="tab-pane fade" id="documents" role="tabpanel" aria-labelledby="documents-tab">
            <div class="row">
                <div class="col-xl-12">
                    <div class="card shadow-sm border-0">
                        <div
                            class="card-header bg-white border-bottom pt-4 pb-3 d-flex justify-content-between align-items-center">
                            <h6 class="card-title mb-0 text-dark font-weight-600">
                                <i class="fas fa-file-alt text-primary mr-2"></i>Loan Documents
                            </h6>
                            <button type="button" class="btn btn-sm btn-theme" data-toggle="modal"
                                data-target="#photoModel">
                                <i class="fa fa-plus mr-2"></i>Upload Document
                            </button>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                @if ($documents->count() > 0)
                                    @foreach ($documents as $row)
                                        <div class="col-md-6 col-lg-4 mb-3">
                                            <div class="card border-0 shadow-sm">
                                                <img class="card-img-top img-fluid rounded"
                                                    style="height: 200px; object-fit: cover;"
                                                    src="{{ asset('assets/uploads/loans/' . $row->photo) }}"
                                                    alt="loan document">
                                                <div class="card-body text-center">
                                                    <a href="{{ asset('assets/uploads/loans/' . $row->photo) }}" download
                                                        class="btn btn-sm btn-outline-primary">
                                                        <i class="fas fa-download mr-2"></i>Download
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="col-md-12">
                                        <div class="d-flex flex-column align-items-center py-4">
                                            <img src="{{ asset('assets/uploads/defaults/nodata.png') }}" width="200">
                                            <span class="mt-3 text-muted">No Documents Uploaded</span>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="photoModel" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-body">
                        <h3 class="card-title mb-4">Upload Loan Document/Photo</h3>
                        <form action="#" method="POST" id="photo_form">
                            @csrf
                            <input type="hidden" name="loan_id" class="form-control" value="{{ $loan->id }}">
                            <input type="hidden" name="loan_no" class="form-control" value="{{ $loan->loan_no }}">
                            <input type="hidden" name="member_id" class="form-control" value="{{ $loan->member_id }}">

                            <div class="form-group mb-5">
                                <div class="image-upload image-uploadx">
                                    <div class="thumb thumbx">
                                        <img alt="image" class="mr-3" id="preview"
                                            src="{{ asset('assets/uploads/defaults/photo.jpg') }}" width="200">
                                        <div class="upload-file">
                                            <input type="file" name="photo" class="form-control file-upload"
                                                id="photo">
                                            <label for="photo" class="btn bg-secondary">upload</label>
                                            <span class="invalid-feedback"></span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <button type="button" class="btn btn-sm btn-secondary"
                                    data-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-sm btn-theme" id="btn_photo">Upload Photo</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Tab Content -->

    @php
        $defaultLoanPaymentAccId = getSystemInfo()->default_loan_repayment_account;
        $accounts_array = AllChartsOfAccounts();
    @endphp
    <!-- LARGE MODAL -->
    <div id="repaymentModal" class="modal">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content modal-content-demo">
                <div class="modal-header">
                    <h6 class="modal-title">Loan Repayment Form</h6>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="repaymentForm" enctype="multipart/form-data" method="POST"
                    action="{{ route('webmaster.loanpayment.save') }}">
                    <div class="modal-body">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        @csrf
                        <input type='hidden' value='' id='memberId' name='memberId'>
                        <div class="mb-3">
                            <label for="date_due" class="form-label">Due Date</label>
                            <input type="date" readonly class="form-control" name="date_due" id="date_due" required>
                            @error('date_due')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="amount" class="form-label">Amount to Pay</label>
                            <input type="number" class="form-control" name="amount" id="amount"
                                placeholder="Enter amount" required>
                            @error('amount')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="paymentType" class="form-label">Payment Type</label>
                            <select class="form-control" name="payment_type" id="paymentType">
                                <option value="">Select Payment</option>
                                <option value="paid">Full Payment</option>
                                <option value="partial">Partial Payment</option>
                            </select>
                            @error('payment_type')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="payment_date" class="form-label">Payment Date</label>
                            <input type="date" class="form-control" name="payment_date" id="payment_date"
                                required>
                            @error('payment_date')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="loan_account" class="form-label">
                                Account</label>
                            <select name="loan_account" class="form-control accounts-dropdown" id='loan_account'
                                style="width: 100%;">
                                <option value=''>Select Account</option>
                                @foreach ($accounts_array as $account)
                                    <option value="{{ $account['id'] }}"
                                        @if ($defaultLoanPaymentAccId == $account['id']) selected @endif
                                        data-currency="{{ $account['currency'] }}">
                                        {{ $account['name'] }}
                                        -{{ $account['primaryType'] }}-{{ $account['subType'] }}
                                    </option>
                                @endforeach
                            </select>
                            @error('loan_account_confirm')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="paymentMode" class="form-label">Mode of Payment</label>
                            <select class="form-control" name="payment_mode" id="paymentMode" required>
                                <option value="">Select</option>
                                <option value="bank_transfer">Bank Transfer</option>
                                <option value="mobile_money">Mobile Money</option>
                                <option value="credit_card">Credit Card</option>
                                <option value="cash">Cash</option>
                            </select>
                            @error('payment_mode')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="proofOfPayment" class="form-label">Upload Proof of Payment (optional)</label>
                            <input type="file" class="form-control" name="proof_of_payment" id="proofOfPayment"
                                accept="image/*,application/pdf">
                            @error('proof_of_payment')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-indigo submitPayment">Submit Payment</button>
                        <button type="button" class="btn btn-outline-light" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div><!-- modal-dialog -->
    <!-- LARGE MODAL -->
    <div id="repaymentModalView" class="modal">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content modal-content-demo">
                <div class="modal-header">
                    <h6 class="modal-title">Payment Confirmation</h6>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form id="repaymentFormConfirm" enctype="multipart/form-data" method="POST"
                        action="{{ route('webmaster.loanpayment.confirm') }}">
                        @csrf
                        <div class="mb-3">
                            <input type='hidden' id='memberIdConfirm' name='memberIdConfirm'>
                            <label for="date_due_confirm" class="form-label">Due Date</label>
                            <input type="date" readonly class="form-control" name="date_due_confirm"
                                id="date_due_confirm" required>
                            @error('date_due')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="amount_paid_confirm" class="form-label">Amount Paid</label>
                            <input type="number" class="form-control" name="amount_paid_confirm"
                                id="amount_paid_confirm" placeholder="Enter amount" required>
                            @error('amount')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="paymentType" class="form-label">Payment Type</label>
                            <select class="form-control" name="payment_type_confirm" id="paymentType_confirm">
                                <option value="">Select Payment</option>
                                <option value="paid">Full Payment</option>
                                <option value="partial">Partial Payment</option>
                            </select>
                            @error('payment_type_confirm')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="paymentMode_confirm" class="form-label">Mode of Payment</label>
                            <select class="form-control" name="paymentMode_confirm" id="paymentMode_confirm" required>
                                <option value="">Select</option>
                                <option value="bank_transfer">Bank Transfer</option>
                                <option value="mobile_money">Mobile Money</option>
                                <option value="credit_card">Credit Card</option>
                                <option value="cash">Cash</option>
                            </select>
                            @error('paymentMode_confirm')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="loan_account_confirm" class="form-label">
                                Account</label>
                            <select name="loan_account_confirm" class="form-control accounts-dropdown"
                                id='loan_account_confirm' style="width: 100%;">
                                <option value=''>Select Account</option>
                                @foreach ($accounts_array as $account)
                                    <option value="{{ $account['id'] }}"
                                        @if ($defaultLoanPaymentAccId == $account['id']) selected @endif
                                        data-currency="{{ $account['currency'] }}">
                                        {{ $account['name'] }}
                                        -{{ $account['primaryType'] }}-{{ $account['subType'] }}
                                    </option>
                                @endforeach
                            </select>
                            @error('loan_account_confirm')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="proofOfPayment" class="form-label">Payment Proof</label>
                            <img id="paymentProofImage" src="{{ asset('path/to/placeholder.jpg') }}"
                                alt="Payment Proof" style="width: 100px; height: auto;">
                        </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-indigo confirmPayment">Confirm Payment</button>
                    <button type="button" class="btn btn-outline-light" data-dismiss="modal">Close</button>
                </div>
                </form>
            </div>
        </div>
    </div><!-- modal-dialog -->
    <div class='edit_div'>

    </div>

@endsection

@section('scripts')
    <script type="text/javascript">
        "use strict";
        $('.nav-tabs a').on('shown.bs.tab', function(event) {
            var tab = $(event.target).attr("href");
            var url = "{{ route('webmaster.loan.dashboard', $loan->loan_no) }}";
            history.pushState({}, null, url + "?tab=" + tab.substring(1));
        });
        @if (isset($_GET['tab']))
            $('.nav-tabs a[href="#{{ $_GET['tab'] }}"]').tab('show');
        @endif

        $('#repaymentForm').on('submit', function(e) {
            e.preventDefault();
            let formData = new FormData(this);

            $.ajax({
                url: $(this).attr('action'),
                method: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                beforeSend: function() {
                    $('.submitPayment').prop('disabled', true).text('Processing...');
                },
                success: function(response) {
                    $('.submitPayment').prop('disabled', false).text('Submit Payment');

                    if (response.success) {
                        // Create an iframe for the receipt
                        const receiptFrame = document.createElement('iframe');
                        receiptFrame.style.display = 'none';
                        document.body.appendChild(receiptFrame);
                        receiptFrame.contentDocument.open();
                        receiptFrame.contentDocument.write(response.receipt);
                        receiptFrame.contentDocument.close();

                        // Trigger print inside iframe
                        receiptFrame.contentWindow.focus();
                        receiptFrame.contentWindow.print();
                        toastr.success(response.message);
                        $("#repaymentModal").modal('hide');
                    } else {
                        toastr.error(response.message);
                    }
                },
                error: function(xhr) {
                    $('.submitPayment').prop('disabled', false).text('Submit Payment');
                    toastr.error('An error occurred while saving payment.');
                    console.error(xhr.responseText);
                }
            });
        });

        //download receipt
        $(document).on('click', '.printReceipt', function(event) {
            event.preventDefault()
            $.ajax({
                url: "{{ route('webmaster.loanpayment.receipt') }}",
                method: 'GET',
                data: {
                    date_due: $(this).data('duedate'),
                    memberId: $(this).data('member'),
                },
                success: function(response) {

                    if (response.success) {
                        // Create an iframe for the receipt
                        const receiptFrame = document.createElement('iframe');
                        receiptFrame.style.display = 'none';
                        document.body.appendChild(receiptFrame);
                        receiptFrame.contentDocument.open();
                        receiptFrame.contentDocument.write(response.receipt);
                        receiptFrame.contentDocument.close();

                        // Trigger print inside iframe
                        receiptFrame.contentWindow.focus();
                        receiptFrame.contentWindow.print();
                    } else {
                        toastr.error(response.message);
                    }
                },
                error: function(xhr) {
                    toastr.error('An unexpected error.');
                    console.error(xhr.responseText);
                }
            });

        });



        $('[data-toggle="select2"]').select2();

        $('input[name="is_member"]').on('change', function() {
            let is_member = $('input[name="is_member"]:checked').val();
            if (is_member == 0) {
                $('#yesMember').hide();
                $('#noMember').show();
            } else if (is_member == 1) {
                $('#yesMember').show();
                $('#noMember').hide();
            } else {
                $('#yesMember').hide();
                $('#noMember').hide();
            }
        });

        $("#review_form").submit(function(e) {
            e.preventDefault();
            $("#btn_review").html(
                '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span> Submitting..'
            );
            $("#btn_review").prop("disabled", true);
            $.ajax({
                url: '{{ route('webmaster.loan.review.update') }}',
                method: 'post',
                data: $(this).serialize(),
                dataType: 'json',
                success: function(response) {
                    $("#btn_review").html('Yes, Submit');
                    setTimeout(function() {
                        $("#btn_review").prop("disabled", false);
                        window.location.reload();
                    }, 500);
                }
            });
        });

        $('#role_id').change(function() {
            var role_id = $(this).val();
            let url = `${baseurl}/webmaster/loan/getstaffs/${role_id}`;
            $.get(url, function(response) {
                $("#staff_id").html(response);
            });
        });

        $("#officer_form").submit(function(e) {
            e.preventDefault();
            $("btn_officer").html(
                '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span> Assigning'
            );
            $("#btn_officer").prop("disabled", true);
            $.ajax({
                url: '{{ route('webmaster.loan.staff.assign') }}',
                method: 'post',
                data: $(this).serialize(),
                dataType: 'json',
                success: function(response) {
                    if (response.status == 400) {
                        $.each(response.message, function(key, value) {
                            showError(key, value);
                        });
                        $("#btn_officer").html('Assign Officer');
                        $("#btn_officer").prop("disabled", false);
                    } else if (response.status == 200) {
                        $("#officer_form")[0].reset();
                        removeErrors("#officer_form");
                        $("#btn_officer").html('Assign Officer');
                        setTimeout(function() {
                            window.location.reload();
                        }, 500);

                    }
                }
            });
        });

        $("#payment_form").submit(function(e) {
            e.preventDefault();
            $("#btn_payment").html(
                '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span> Paying'
            );
            $("#btn_payment").prop("disabled", true);
            $.ajax({
                url: '{{ route('webmaster.loan.repayment.store') }}',
                method: 'post',
                data: $(this).serialize(),
                dataType: 'json',
                success: function(response) {
                    if (response.status == 400) {
                        $.each(response.message, function(key, value) {
                            showError(key, value);
                        });
                        $("#btn_payment").html('Add Payments');
                        $("#btn_payment").prop("disabled", false);
                    } else if (response.status == 200) {
                        $("#payment_form")[0].reset();
                        removeErrors("#payment_form");
                        $("#btn_payment").html('Add Payments');
                        $("#btn_payment").prop("disabled", false);
                        setTimeout(function() {
                            window.location.reload();
                        }, 500);
                    }
                }
            });
        });

        previewImage("collateral_photo", "collateral_preview");
        $("#collateral_form").submit(function(e) {
            e.preventDefault();
            $("#btn_collateral").html(
                '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span> Adding'
            );
            $("#btn_collateral").prop("disabled", true);
            var formData = new FormData(this);
            $.ajax({
                url: '{{ route('webmaster.loan.collateral.store') }}',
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
                        $("#btn_collateral").html('Add Collateral');
                        $("#btn_collateral").prop("disabled", false);
                    } else if (response.status == 200) {
                        $("#collateral_form")[0].reset();
                        removeErrors("#collateral_form");
                        $("#btn_collateral").html('Add Collateral');
                        $("#btn_collateral").prop("disabled", false);
                        setTimeout(function() {
                            window.location.reload();
                        }, 500);

                    }
                }
            });
        });

        $(".edit_collateral_form").submit(function(e) {
            e.preventDefault();
            $(".edit_collateral").html(
                '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span> Updating'
            );
            $(".edit_collateral").prop("disabled", true);
            var formData = new FormData(this);
            $.ajax({
                url: '{{ route('webmaster.loan.collateral.update') }}',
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
                        $(".edit_collateral").html('Update Collateral');
                        $(".edit_collateral").prop("disabled", false);
                    } else if (response.status == 200) {
                        //$("#edit_collateral_form")[0].reset();
                        removeErrors("#edit_collateral_form");
                        $(".edit_collateral").html('Update Collateral');
                        $(".edit_collateral").prop("disabled", false);
                        setTimeout(function() {
                            window.location.reload();
                        }, 500);

                    }
                }
            });
        });

        $(".delete_collateral_form").submit(function(e) {
            e.preventDefault();
            $(".delete_collateral").html(
                '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span> Deleting..'
            );
            $(".delete_collateral").prop("disabled", true);
            $.ajax({
                url: '{{ route('webmaster.loan.collateral.delete') }}',
                method: 'post',
                data: $(this).serialize(),
                dataType: 'json',
                success: function(response) {
                    $(".delete_collateral").html('Yes, Delete');
                    setTimeout(function() {
                        $(".delete_collateral").prop("disabled", false);
                        window.location.reload();
                    }, 500);
                }
            });
        });

        $("#guarantor_form").submit(function(e) {
            e.preventDefault();
            $("#btn_guarantor").html(
                '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span> Adding'
            );
            $("#btn_guarantor").prop("disabled", true);
            $.ajax({
                url: '{{ route('webmaster.loan.guarantor.store') }}',
                method: 'post',
                data: $(this).serialize(),
                dataType: 'json',
                success: function(response) {
                    if (response.status == 400) {
                        $.each(response.message, function(key, value) {
                            showError(key, value);
                        });
                        $("#btn_guarantor").html('Add Guarantor');
                        $("#btn_guarantor").prop("disabled", false);
                    } else if (response.status == 200) {
                        removeErrors("#guarantor_form");
                        $("#guarantor_form")[0].reset();
                        $("#btn_guarantor").html('Add Guarantor');
                        setTimeout(function() {
                            $("#btn_guarantor").prop("disabled", false);
                            window.location.reload();
                        }, 500);
                    }
                }
            });
        });

        $(".edit_guarantor_form").submit(function(e) {
            e.preventDefault();
            $(".edit_guarantor").html(
                '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span> Updating'
            );
            $(".edit_guarantor").prop("disabled", true);
            $.ajax({
                url: '{{ route('webmaster.loan.guarantor.update') }}',
                method: 'post',
                data: $(this).serialize(),
                dataType: 'json',
                success: function(response) {
                    if (response.status == 400) {
                        $.each(response.message, function(key, value) {
                            showError(key, value);
                        });
                        $(".edit_guarantor").html('Update Guarantor');
                        $(".edit_guarantor").prop("disabled", false);
                    } else if (response.status == 200) {
                        removeErrors(".edit_guarantor_form");
                        //$(".edit_guarantor_form")[0].reset();
                        $(".edit_guarantor").html('Update Guarantor');
                        setTimeout(function() {
                            $(".edit_guarantor").prop("disabled", false);
                            window.location.reload();
                        }, 500);
                    }
                }
            });
        });

        $(".delete_guarantor_form").submit(function(e) {
            e.preventDefault();
            $(".delete_guarantor").html(
                '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span> Deleting..'
            );
            $(".delete_guarantor").prop("disabled", true);
            $.ajax({
                url: '{{ route('webmaster.loan.guarantor.delete') }}',
                method: 'post',
                data: $(this).serialize(),
                dataType: 'json',
                success: function(response) {
                    $(".delete_guarantor").html('Yes, Delete');
                    setTimeout(function() {
                        $(".delete_guarantor").prop("disabled", false);
                        window.location.reload();
                    }, 500);
                }
            });
        });


        $("#expense_form").submit(function(e) {
            e.preventDefault();
            $("#btn_expense").html(
                '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span> Adding'
            );
            $("#btn_expense").prop("disabled", true);
            $.ajax({
                url: '{{ route('webmaster.loan.expense.store') }}',
                method: 'post',
                data: $(this).serialize(),
                dataType: 'json',
                success: function(response) {
                    if (response.status == 400) {
                        $.each(response.message, function(key, value) {
                            showError(key, value);
                        });
                        $("#btn_expense").html('Add Expense');
                        $("#btn_expense").prop("disabled", false);
                    } else if (response.status == 200) {
                        removeErrors("#expense_form");
                        $("#expense_form")[0].reset();
                        $("#btn_expense").html('Add Expense');
                        setTimeout(function() {
                            $("#btn_expense").prop("disabled", false);
                            window.location.reload();
                        }, 500);
                    }
                }
            });
        });

        $(".edit_expense_form").submit(function(e) {
            e.preventDefault();
            $(".edit_expense").html(
                '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span> Updating'
            );
            $("#edit_expense").prop("disabled", true);
            $.ajax({
                url: '{{ route('webmaster.loan.expense.update') }}',
                method: 'post',
                data: $(this).serialize(),
                dataType: 'json',
                success: function(response) {
                    if (response.status == 400) {
                        $.each(response.message, function(key, value) {
                            showError(key, value);
                        });
                        $("#edit_expense").html('Update Expense');
                        $("#edit_expense").prop("disabled", false);
                    } else if (response.status == 200) {
                        removeErrors("#edit_expense_form");
                        //$("#edit_expense_form")[0].reset();
                        $("#edit_expense").html('Update Expense');
                        setTimeout(function() {
                            $("#edit_expense").prop("disabled", false);
                            window.location.reload();
                        }, 500);
                    }
                }
            });
        });


        $(".delete_expense_form").submit(function(e) {
            e.preventDefault();
            $(".delete_expense").html(
                '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span> Deleting..'
            );
            $(".delete_expense").prop("disabled", true);
            $.ajax({
                url: '{{ route('webmaster.loan.expense.delete') }}',
                method: 'post',
                data: $(this).serialize(),
                dataType: 'json',
                success: function(response) {
                    $(".delete_expense").html('Yes, Delete');
                    setTimeout(function() {
                        $(".delete_expense").prop("disabled", false);
                        window.location.reload();
                    }, 500);
                }
            });
        });

        previewImage("photo", "preview");
        $("#photo_form").submit(function(e) {
            e.preventDefault();
            $("#btn_photo").html(
                '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span> Uploading'
            );
            $("#btn_photo").prop("disabled", true);
            var formData = new FormData(this);
            $.ajax({
                url: '{{ route('webmaster.loan.document.store') }}',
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
                        $("#btn_photo").html('Upload Photo');
                        $("#btn_photo").prop("disabled", false);
                    } else if (response.status == 200) {
                        removeErrors("#photo_form");
                        $("#btn_photo").html('Upload Photo');
                        setTimeout(function() {
                            $("#btn_photo").prop("disabled", false);
                            window.location.reload();
                        }, 500);
                    }
                }
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            //loan data
            var loanData = @json($loan);
            // console.log(loanData);
            const loanDistributionGraph = () => {
                var principalAmount = loanData.principal_amount
                var repaymentAmount = loanData.repayment_amount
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

                Plotly.newPlot('loanAmountDistribution', data, layout, config);

                // Resize chart on window resize
                window.onresize = function() {
                    Plotly.Plots.resize('loanAmountDistribution');
                };

            }

            const loanInfo = () => {
                const loanPaid = loanData.repaid_amount;
                let loanRemaining = loanData.repayment_amount - loanPaid;

                if (loanRemaining < 0) {
                    loanRemaining = 0;
                }
                const loanPenalty = loanData.penalty_amount;
                const loanFees = loanData.fees_total;
                // Custom titles for the x-axis
                var categories = ['Loan Paid', 'Loan Remaining', 'Loan Penalty', 'Loan Fees'];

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

            loanDistributionGraph()
            loanInfo()

            //function to get detailed loan info for repayment schedule
            const getDetailedLoanInfo = () => {
                const loanProductInfo = loanData.loanproduct
                var repaymentMode = loanProductInfo.duration;
                var loanDuration = Number(loanData.loan_period);
                var periodicPaymentsPerYear;
                var loanDurationInYears;
                var numberOfRecoveryInstallments;
                var interestRate = Number(loanProductInfo.interest_rate);
                var loan_amount = Number(loanData.principal_amount);

                switch (repaymentMode) {
                    case 'day':
                        // alert('daily')
                        periodicPaymentsPerYear = 365
                        loanDurationInYears = (loanDuration / periodicPaymentsPerYear)
                        break;
                    case 'week':
                        // alert('weekly')
                        periodicPaymentsPerYear = 52
                        loanDurationInYears = (loanDuration / periodicPaymentsPerYear)
                        break;
                    case 'month':
                        // alert('monthly')
                        periodicPaymentsPerYear = 12
                        loanDurationInYears = (loanDuration / periodicPaymentsPerYear)
                        break;
                    case 'quarter':
                        // alert('quarterly')
                        periodicPaymentsPerYear = 4
                        loanDurationInYears = (loanDuration / periodicPaymentsPerYear)
                        break;
                    case 'semi_year':
                        // alert('semi-annually')
                        periodicPaymentsPerYear = 2
                        loanDurationInYears = (loanDuration / periodicPaymentsPerYear)
                        break;
                    case 'year':
                        // alert('annually')
                        periodicPaymentsPerYear = 1
                        loanDurationInYears = (loanDuration / periodicPaymentsPerYear)
                        break;
                }

                numberOfRecoveryInstallments = (loanDurationInYears * periodicPaymentsPerYear).toFixed();

                var data = {
                    numberOfInstallments: numberOfRecoveryInstallments,
                    numberOfPaymentsInAyear: periodicPaymentsPerYear,
                    principalAmount: loan_amount,
                    repaymentMode: repaymentMode,
                    loanSchedule: true,
                    interestRate: interestRate,
                    loanNumber: loanData.loan_no,
                    _token: "{{ csrf_token() }}"
                }
                //getting repayment schedule info
                $.ajax({
                    type: "post",
                    url: "{{ route('webmaster.loan.scheduler') }}",
                    data: data,
                    success: function(response) {
                        console.log(response)
                        $('.repaymentContainer').html(response.html);
                    },
                    error: function(xhr, status, error) {
                        console.log(xhr)
                    }
                });
            }
            getDetailedLoanInfo()
        })
    </script>
    <script>
        $(document).ready(function() {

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

        });
    </script>
    <script>
        $(document).ready(function() {
            $('.repaymentTable').DataTable({
                pageLength: 10,
                responsive: true,
                ordering: true,
                searching: true,
                info: true,
                order: [
                    [3, 'desc']
                ], // Due Date

                dom: 'Bfrtip', // 🔑 Buttons placement

                buttons: [{
                        extend: 'excelHtml5',
                        text: '<i class="fas fa-file-excel"></i> Excel',
                        className: 'btn btn-success btn-sm',
                        exportOptions: {
                            columns: ':not(:last-child)' 
                        }
                    },
                    {
                        extend: 'csvHtml5',
                        text: '<i class="fas fa-file-csv"></i> CSV',
                        className: 'btn btn-info btn-sm',
                        exportOptions: {
                            columns: ':not(:last-child)'
                        }
                    },
                    {
                        extend: 'pdfHtml5',
                        text: '<i class="fas fa-file-pdf"></i> PDF',
                        className: 'btn btn-danger btn-sm',
                        orientation: 'landscape',
                        pageSize: 'A4',
                        exportOptions: {
                            columns: ':not(:last-child)'
                        }
                    },
                    {
                        extend: 'print',
                        text: '<i class="fas fa-print"></i> Print',
                        className: 'btn btn-secondary btn-sm',
                        exportOptions: {
                            columns: ':not(:last-child)'
                        }
                    }
                ],

                columnDefs: [{
                        orderable: false,
                        targets: [-1]
                    } // Action column
                ],

                language: {
                    search: "Search repayments:",
                    emptyTable: "No repayments available",
                    info: "Showing _START_ to _END_ of _TOTAL_ repayments"
                }
            });
            $('#repaymentModalView').on('shown.bs.modal', function() {
                $('#loan_account_confirm').select2({
                    dropdownParent: $('#repaymentModalView')
                });
            });

            $('#repaymentModal').on('shown.bs.modal', function() {
                $('#loan_account').select2({
                    dropdownParent: $('#repaymentModal')
                });
            });
            $(document).on('click', '.repayment_date', function(event) {
                event.preventDefault();
                const dueDate = $(this).attr('data-due-date');
                const amountPaid = parseFloat($(this).attr('data-amount-paid'));
                const proofOfPayment = $(this).attr('data-payment-proof');
                const total_payment = parseFloat($(this).attr('data-total_payment'));
                const paymentMode = $(this).attr('data-payment_mode');
                const paymentType = $(this).attr('data-payment_type');
                const memberId = $(this).attr('data-member-id');
                const is_verified = Number($(this).attr('data-is-verified'));

                if (amountPaid > 0) {
                    if (is_verified == 1) {
                        toastr.info('Payment already made');
                        $('.confirmPayment').css('display', 'none');
                    }
                    var imagePath = `{{ asset('${proofOfPayment}') }}`
                    $('#paymentProofImage').attr('src', imagePath);
                    $('#amount_paid_confirm').val(amountPaid)
                    $('#date_due_confirm').val(dueDate);
                    $('#paymentMode_confirm').val(paymentMode);
                    $("#paymentType_confirm").val(paymentType);
                    $('#memberIdConfirm').val(memberId);
                    $('#repaymentModalView').modal('show');
                } else {
                    $('#date_due').val(dueDate);
                    $('#memberId').val(memberId);
                    $('#amount').val(total_payment);
                    $('#repaymentModal').modal('show');
                }
            });

            // 
            $(document).on('click', '#downloadBtn', function(event) {
                event.preventDefault();
                let pathSegments = window.location.pathname.split('/');
                let loanCode = pathSegments[pathSegments.length - 1];

                $.ajax({
                    url: '{{ route('webmaster.loan.scheduler') }}',
                    method: 'post',
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content'),
                        loanNumber: loanCode,
                        loanSchedule: true,
                        pdfGen: true
                    },
                    xhrFields: {
                        responseType: 'blob'
                    },
                    success: function(response, status, xhr) {

                        var disposition = xhr
                            .getResponseHeader(
                                'Content-Disposition');
                        // console.log("Content-Disposition: ",
                        //     disposition);

                        // Default filename
                        var filename = "Loan_Schedule.pdf";

                        if (disposition && disposition
                            .indexOf('attachment') !== -1) {
                            var match = disposition.match(
                                /filename="([^"]+)"/);
                            if (match && match[1]) {
                                filename = match[
                                    1];
                            }
                        }

                        // Log the extracted filename for debugging
                        // console.log("Extracted filename: ",
                        //     filename);

                        var downloadLink = document
                            .createElement('a');
                        var url = window.URL
                            .createObjectURL(response);
                        downloadLink.href = url;
                        downloadLink.download =
                            filename;
                        document.body.appendChild(
                            downloadLink);
                        downloadLink.click();
                        window.URL.revokeObjectURL(url);
                        document.body.removeChild(
                            downloadLink);
                    },
                    error: function(jqxhr) {
                        if (jqxhr.status === 422) {
                            toastr.error(
                                'An error occurred.'
                            );
                            var errors = jqxhr.responseJSON
                                .errors;
                            $.each(errors, function(key,
                                value) {
                                toastr.error(value[
                                    0]);
                            });
                        } else {
                            toastr.error(
                                'An error occurred. Please try again.'
                            );
                        }
                    }
                });
            });

            //print loan repayment schedule 
            $(document).on('click', '.printReport', function(e) {
                e.preventDefault();
                let pathSegments = window.location.pathname.split('/');
                let loanCode = pathSegments[pathSegments.length - 1];

                $.ajax({
                    url: '{{ route('webmaster.loan.scheduler') }}',
                    type: 'POST',
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content'),
                        loanNumber: loanCode,
                        loanSchedule: true,
                        browser_print: true,
                    },
                    dataType: 'json',
                    success: function(response) {
                        console.log(response.html);

                        // Create invisible iframe (fixed 0x0)
                        var printIframe = document.createElement('iframe');
                        printIframe.style.position = 'fixed';
                        printIframe.style.right = '0';
                        printIframe.style.bottom = '0';
                        printIframe.style.width = '0';
                        printIframe.style.height = '0';
                        printIframe.style.border = '0';
                        document.body.appendChild(printIframe);

                        // Write response content
                        var iframeDoc = printIframe.contentDocument || printIframe.contentWindow
                            .document;
                        iframeDoc.open();
                        iframeDoc.write(response.html);
                        iframeDoc.close();

                        let printed = false;

                        // Trigger print on load
                        printIframe.onload = function() {
                            if (!printed) {
                                printed = true;
                                printIframe.contentWindow.focus();
                                printIframe.contentWindow.print();
                                // Remove iframe after short delay
                                setTimeout(() => document.body.removeChild(printIframe),
                                    1000);
                            }
                        };

                        // Fallback if onload never fires
                        setTimeout(function() {
                            if (!printed) {
                                printed = true;
                                printIframe.contentWindow.focus();
                                printIframe.contentWindow.print();
                                setTimeout(() => document.body.removeChild(printIframe),
                                    1000);
                            }
                        }, 500);
                    },
                    error: function() {
                        toastr.error('Failed to load report for printing.');
                    }
                });
            });

            // Load repayment edit form into modal
            $(document).on('click', '.editPayment', function(event) {
                event.preventDefault();
                const url = $(this).data('href');
                const $container = $('.edit_div');
                $container.load(url, function(response, status) {
                    if (status === 'error') {
                        toastr.error('Unexpected error')
                        return;
                    }

                    $('#editRepaymentModal').modal('show');
                });
            });
            // Handle submission of the loan repayment
            $(document).on('submit', '#repaymentEditForm', function(e) {
                e.preventDefault();
                const $form = $(this);
                const $submitBtn = $form.find('button[type="submit"]');
                const formData = new FormData(this);

                // Disable button and show spinner
                $submitBtn.prop('disabled', true).html(
                    '<i class="fas fa-spinner fa-spin"></i> Updating...');
                $.ajax({
                    url: $form.attr('action'),
                    method: $form.attr('method'),
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message || 'Payment updated successfully!');
                            window.location.reload();
                            // Close modal
                            $('#editRepaymentModal').modal('hide');
                        } else {
                            toastr.error(response.message || 'Failed to update payment.');
                        }
                    },
                    error: function(xhr) {
                        if (xhr.responseJSON && xhr.responseJSON.errors) {
                            let errors = xhr.responseJSON.errors;
                            let msg = '';
                            $.each(errors, function(key, val) {
                                msg += val[0] + '<br>';
                            });
                            toastr.error(msg);
                        } else if (xhr.responseJSON && xhr.responseJSON.message) {
                            toastr.error(xhr.responseJSON.message);
                        } else {
                            toastr.error('Something went wrong. Please try again.');
                        }
                    },
                    complete: function() {
                        // Re-enable the button
                        $submitBtn.prop('disabled', false).html('Update Payment');
                    }
                });
            });
        });
    </script>
@endsection
