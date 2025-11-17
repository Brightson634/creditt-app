@extends('webmaster.partials.dashboard.main')

@section('title')
    {{ $page_title }}
@endsection

@section('css')
    <style>
        #calendar-container,
        #event-list {
            background-color: #f5f7fa;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
        }

        #calendar {
            max-width: 100%;
            margin: 0 auto;
        }

        .modal-content {
            background-color: #ffffff;
            border-radius: 8px;
            padding: 15px;
        }

        .form-control {
            border-radius: 5px;
            border: 1px solid #ced4da;
        }

        .btn-primary,
        .btn-danger {
            border-radius: 20px;
        }

        .btn-primary:hover {
            background-color: #007bff;
            border-color: #007bff;
        }

        .btn-danger:hover {
            background-color: #dc3545;
            border-color: #dc3545;
        }

        .modal-dialog {
            max-width: 500px;
        }
    </style>
@endsection

@section('content')

    @include('webmaster.partials.calendar')
    <div class="row justify-content-center">
        <!-- Calendar container with padding and background -->
        <div id="calendar-container" class="col-md-8">
            <div id="calendar"></div>
        </div>
        <div class="col-md-4" id="event-list" style="height: 400px; overflow-y: auto;">
            <label class="az-content-label tx-13 tx-bold mg-b-10">Loan Repayment Timeline</label>
            <nav class="nav az-nav-column az-nav-calendar-event" id='nav-event-list'>

            </nav>
        </div>
    </div>

    <!-- Event Modal -->
    <div id="eventModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="eventModalLabel">
        <div class="modal-dialog" role="document">
            <div class="modal-content modal-content-demo">
                <div class="modal-header">
                    <h5 class="modal-title" id="eventModalLabel"><span id='memberName'></span> Loan Details</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="loanDiv">
                        <p class="invoice-info-row"><span>Due Amount:</span><span id='dueAmount'></span></p>
                        <p class="invoice-info-row"><span>Due Date:</span><span id='dueDate'></span></p>
                        <p class="invoice-info-row"><span>Total Loan Amount:</span><span id='loanAmount'></span></p>
                        <p class="invoice-info-row"><span>Total Loan Payable:</span><span id='loanPayable'></span></p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-indigo addPayment">Add Payment</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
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
                    <form id="repaymentForm" enctype="multipart/form-data" method="POST"
                        action="{{ route('webmaster.loanpayment.save') }}">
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
                                placeholder="Enter amount" step="any" required>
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
                            <input type="date" class="form-control" name="payment_date" id="payment_date" required>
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
                                    <option value="{{ $account['id'] }}" @if ($defaultLoanPaymentAccId == $account['id']) selected @endif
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
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            $('#repaymentModal').on('shown.bs.modal', function() {
                $('#loan_account').select2({
                    dropdownParent: $('#repaymentModal')
                });
            });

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
                            calendar.refetchEvents();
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
            var note = '{{ session('note') }}';

            if (note) {
                toastr.warning(note);
            }
            //calendar
            var calendarEl = $('#calendar')[0];
            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                editable: true,
                selectable: true,
                events: '{{ route('webmaster.calendar.repayments') }}',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay,listMonth'
                },
                select: function(info) {
                    // Format start and end dates to match the datetime-local input format
                    var startDate = new Date(info.start);
                    var endDate = new Date(info.end);

                    // Convert dates to ISO format without seconds (required by datetime-local)
                    var formattedStart = startDate.toISOString().slice(0,
                        16);
                    var formattedEnd = endDate.toISOString().slice(0,
                        16);

                    // Set values in the modal inputs
                    $('#eventStart').val(formattedStart);
                    $('#eventEnd').val(formattedEnd);
                    $('#eventModal').modal('show');
                },
                eventClick: function(info) {
                    var event = info.event;
                    const extendedEventInfo = event.extendedProps;
                    const formattedStart = new Date(event.start).toLocaleDateString(
                        'en-US', {
                            month: 'long',
                            day: 'numeric',
                            year: 'numeric'
                        });
                    var eventDate = new Date(event.start);

                    var year = eventDate.getFullYear();
                    var month = String(eventDate.getMonth() + 1).padStart(2,
                        '0');
                    var day = String(eventDate.getDate()).padStart(2, '0');
                    var formattedDate = `${year}-${month}-${day}`;
                    $('#date_due').val(formattedDate);
                    $('#dueAmount').text(extendedEventInfo.payment_amount);
                    $('#amount').text(extendedEventInfo.payment_amount);
                    $('#dueDate').text(formattedStart);
                    $('#loanAmount').text(extendedEventInfo.total_amount);
                    $("#loanPayable").text(extendedEventInfo.total_payable_amount);
                    $('#memberName').text(extendedEventInfo.member);
                    $('#memberId').val(extendedEventInfo.member_id);
                    // $('#saveEvent').css('display', 'none');
                    // $('#update_cont').css('display', 'block');
                    // Show the modal
                    $('#eventModal').modal('show');

                    // $('#updateEvent').on('click', function(ev) {
                    //     ev.preventDefault()
                    //     // Get updated values from the form
                    //     var updatedTitle = $('#eventTitle').val();
                    //     var updatedStart = $('#eventStart').val();
                    //     var updatedEnd = $('#eventEnd').val();
                    //     if (updatedTitle && updatedStart && updatedEnd) {
                    //         var newEvent = {
                    //             title: updatedTitle,
                    //             start: updatedStart,
                    //             end: updatedEnd
                    //         };

                    //         var baseUrl =
                    //             "{{ route('webmaster.calendar.event.update', ['id' => ':id']) }}";
                    //         const updateUrl = baseUrl.replace(':id', event.id);
                    //         $.ajax({
                    //             url: updateUrl,
                    //             type: 'PUT',
                    //             data: {
                    //                 title: updatedTitle,
                    //                 start: updatedStart,
                    //                 end: updatedEnd,
                    //                 _token: '{{ csrf_token() }}'
                    //             },
                    //             success: function(response) {
                    //                 if (response.message) {
                    //                     toastr.success('Event Updated')
                    //                     eventList();
                    //                     calendar.refetchEvents();
                    //                 }
                    //                 console.log(response)
                    //             },
                    //             error: function(response) {
                    //                 console.log(response)
                    //                 toastr.error("An unexpected error!")
                    //             }
                    //         });


                    //         // location.reload(true);

                    //         // Close the modal
                    //         $('#eventModal').modal('hide');

                    //         // Reset form
                    //         $('#eventForm')[0].reset();
                    //     } else {
                    //         toastr.warning('Please fill all fields.');
                    //     }

                    // })

                    // Handle event deletion
                    $('#deleteEventBtn').off('click').on('click', function() {
                        var baseUrl =
                            "{{ route('webmaster.calendar.event.destroy', ['id' => ':id']) }}";
                        const deleteUrl = baseUrl.replace(':id', event.id);
                        if (confirm('Are you sure you want to delete this event?')) {
                            event.remove();

                            $.ajax({
                                url: deleteUrl,
                                type: 'DELETE',
                                data: {
                                    _token: '{{ csrf_token() }}'
                                },
                                success: function(response) {
                                    toastr.success('Event deleted successfully!');
                                },
                                error: function(response) {
                                    toastr.error('Error deleting event!');
                                }
                            });
                            $('#eventModal').modal('hide');
                        }
                    });
                },
                eventDidMount: function(info) {
                    const paymentStatus = info.event.extendedProps.payment_status;
                    if (paymentStatus == 'paid') {
                        info.el.style.backgroundColor = 'green';
                        info.el.style.borderColor = 'green';
                    } else {
                        info.el.style.backgroundColor = 'red';
                        info.el.style.borderColor = 'red';
                    }
                }

            });
            calendar.render();

            $('#saveEvent').on('click', function(event) {
                event.preventDefault()
                var title = $('#eventTitle').val();
                var start = $('#eventStart').val();
                var end = $('#eventEnd').val();

                if (title && start && end) {
                    var newEvent = {
                        title: title,
                        start: start,
                        end: end
                    };

                    // Add event to calendar
                    // calendar.addEvent(newEvent);

                    // Optional: Send the event data to the backend using AJAX
                    $.ajax({
                        url: '{{ route('webmaster.calendar.event.store') }}',
                        type: 'POST',
                        data: {
                            title: title,
                            start: start,
                            end: end,
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if (response.message) {
                                toastr.success('Event Created')
                                eventList();
                                calendar.refetchEvents();
                            }
                            console.log(response)
                        },
                        error: function(response) {
                            toastr.error("An unexpected error!")
                        }
                    });

                    // Close the modal
                    $('#eventModal').modal('hide');
                } else {
                    alert('Please fill all fields.');
                }

            });

            $('#eventModal').on('hidden.bs.modal', function() {
                // $('#saveEvent').css('display', 'block');
                // $('#update_cont').css('display', 'none');
            });

            //initial fetch of events
            eventList()
            //function to fill event list
            function eventList() {

                $.ajax({
                    type: "get",
                    url: `{{ route('webmaster.calendar.repayments') }}`,
                    success: function(response) {

                        $('#nav-event-list').empty();
                        const colorClasses = ['tx-primary', 'tx-success', 'tx-danger', 'tx-warning',
                            'tx-info'
                        ];
                        response.forEach(function(event, index) {
                            const formattedStart = new Date(event.start).toLocaleDateString(
                                'en-US', {
                                    month: 'long',
                                    day: 'numeric',
                                    year: 'numeric'
                                });
                            const formattedEnd = new Date(event.end).toLocaleDateString(
                                'en-US', {
                                    month: 'long',
                                    day: 'numeric',
                                    year: 'numeric'
                                });

                            const colorClass = colorClasses[index % colorClasses.length];
                            const eventHTML = `
                                        <a href="" class="nav-link">
                                            <i class="icon ion-ios-calendar ${colorClass}"></i>
                                            <div>${event.title} (${formattedStart})</div>
                                        </a>
                                    `;

                            $('#nav-event-list').append(eventHTML);
                        });
                    }
                });
            }

            $(document).on('click', '.addPayment', function(event) {
                event.preventDefault();
                const dueAmount = parseFloat($("#dueAmount").text().replace(/,/g, ''));
                $("#amount").val(dueAmount);
                $('#eventModal').modal('hide');
                setTimeout(function() {
                    $('#repaymentModal').modal('show');
                }, 800);
            });
        });
    </script>
@endsection
