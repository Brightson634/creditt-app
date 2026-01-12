<div id="editRepaymentModal" class="modal fade" tabindex="-1">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content modal-content-demo">
            <div class="modal-header">
                <h6 class="modal-title">Edit Loan Repayment</h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form id="repaymentEditForm"
                  method="POST"
                  enctype="multipart/form-data"
                  action="{{ route('webmaster.loanpayment.update', $repayment->id) }}">

                @csrf
                @method('PUT')

                <div class="modal-body">

                    {{-- Validation Errors --}}
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Hidden --}}
                    <input type="hidden" name="memberId" value="{{ $repayment->member->id }}">
                    <input type="hidden" name="schedule_id" value="{{ $repayment->id }}">

                    {{-- Due Date --}}
                    <div class="mb-3">
                        <label class="form-label">Due Date</label>
                        <input type="date"
                               class="form-control"
                               name="date_due"
                               value="{{ $repayment->due_date }}"
                               readonly>
                    </div>

                    {{-- Amount --}}
                    <div class="mb-3">
                        <label class="form-label">Amount Paid</label>
                        <input type="number"
                               class="form-control"
                               name="amount"
                               step="0.01"
                               value="{{ $repayment->amount_paid }}"
                               required>
                    </div>

                    {{-- Payment Type --}}
                    <div class="mb-3">
                        <label class="form-label">Payment Type</label>
                        <select class="form-control" name="payment_type" required>
                            <option value="">Select</option>
                            <option value="paid" {{ $repayment->payment_status === 'paid' ? 'selected' : '' }}>
                                Full Payment
                            </option>
                            <option value="partial" {{ $repayment->payment_status === 'partial' ? 'selected' : '' }}>
                                Partial Payment
                            </option>
                        </select>
                    </div>

                    {{-- Payment Date --}}
                    <div class="mb-3">
                        <label class="form-label">Payment Date</label>
                        <input type="date"
                               class="form-control"
                               name="payment_date"
                               value="{{ $repayment->payment_date }}"
                               required>
                    </div>

                    {{-- Account --}}
                    {{-- <div class="mb-3">
                        <label class="form-label">Payment Account</label>
                        <select name="loan_account"
                                class="form-control accounts-dropdown"
                                style="width:100%"
                                required>
                            <option value="">Select Account</option>
                            @foreach ($accounts_array as $account)
                                <option value="{{ $account['id'] }}"
                                    {{ $defaultLoanPaymentAccId == $account['id'] ? 'selected' : '' }}
                                    data-currency="{{ $account['currency'] }}">
                                    {{ $account['name'] }}
                                    - {{ $account['primaryType'] }} / {{ $account['subType'] }}
                                </option>
                            @endforeach
                        </select>
                    </div> --}}

                    {{-- Payment Mode --}}
                    <div class="mb-3">
                        <label class="form-label">Payment Mode</label>
                        <select class="form-control" name="payment_mode" required>
                            <option value="">Select</option>
                            <option value="bank_transfer" {{ $repayment->payment_mode === 'bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
                            <option value="mobile_money" {{ $repayment->payment_mode === 'mobile_money' ? 'selected' : '' }}>Mobile Money</option>
                            <option value="credit_card" {{ $repayment->payment_mode === 'credit_card' ? 'selected' : '' }}>Credit Card</option>
                            <option value="cash" {{ $repayment->payment_mode === 'cash' ? 'selected' : '' }}>Cash</option>
                        </select>
                    </div>

                    {{-- Proof --}}
                    <div class="mb-3">
                        <label class="form-label">Proof of Payment (optional)</label>
                        <input type="file"
                               class="form-control"
                               name="proof_of_payment"
                               accept="image/*,application/pdf">

                        @if ($repayment->proof_of_payment)
                            <small class="text-muted">
                                Current:
                                <a href="{{ asset($repayment->proof_of_payment) }}" target="_blank">View file</a>
                            </small>
                        @endif
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-indigo">
                        Update Payment
                    </button>
                    <button type="button" class="btn btn-outline-light" data-dismiss="modal">
                        Close
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
