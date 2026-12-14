<x-default-layout>
<div class="container-fluid mt-4">

    @if ($errors->any())
        <div class="alert alert-danger shadow-sm">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    @if (session('message'))
        <div class="alert alert-{{ session('alert-type', 'success') }}">{{ session('message') }}</div>
    @endif

    <form method="POST" action="{{ route('spot-bookings.due.store') }}">
        @csrf
        <input type="hidden" name="invoice_number" value="{{ $invoice }}">

        <div class="row g-5">

            {{-- LEFT: SUMMARY + FORM --}}
            <div class="col-lg-4">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-light">
                        <h4 class="mb-0">Due Collection</h4>
                    </div>
                    <div class="card-body fs-6">

                        <div class="mb-2">
                            <strong>Invoice:</strong>
                            <span class="text-primary fw-bold">{{ $invoice }}</span>
                        </div>
                        <div class="mb-2">
                            <strong>Booking Date:</strong>
                            {{ $booking ? \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') : '—' }}
                        </div>
                        <div class="mb-3">
                            <strong>Customer:</strong><br>
                            <span class="fw-semibold">{{ $customer->account_name ?? 'N/A' }}</span>
                            @if(!empty($customer->account_mobile))
                                <br><small class="text-muted">{{ $customer->account_mobile }}</small>
                            @endif
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between mb-2">
                            <span>Net Total:</span>
                            <strong>{{ number_format($summary['total'], 2) }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Total Received:</span>
                            <strong class="text-success">{{ number_format($summary['received'], 2) }}</strong>
                        </div>
                        <div class="d-flex justify-content-between border-top pt-3 mt-3">
                            <span class="fw-bold">Due Amount:</span>
                            <strong class="text-danger fs-5">{{ number_format($summary['due'], 2) }}</strong>
                        </div>

                        <hr class="my-4">

                        <div class="mb-3">
                            <label class="form-label fw-semibold required">Payment Date</label>
                            <input type="date" name="payment_date" class="form-control form-control-sm"
                                   value="{{ old('payment_date', now()->toDateString()) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold required">Payment Type</label>
                            <select data-control="select2" name="payment_type" id="paymentType"
                                    class="form-select form-select-sm" required>
                                <option value="">Select Payment Type</option>
                                <option value="Cash">Cash</option>
                                <option value="Bank">Bank</option>
                                <option value="mBank">Mobile Bank</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold required">To Account</label>
                            <select data-control="select2" name="receive_account" id="accountsName"
                                    class="form-select form-select-sm" required>
                                <option value="">Select Account</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold required">Receive Amount</label>
                            <input type="number" step="0.01" min="1" max="{{ $summary['due'] }}"
                                   name="amount" id="receiveAmount"
                                   value="{{ old('amount', $summary['due']) }}"
                                   class="form-control form-control-sm" required>
                            <small class="text-muted">Max: {{ number_format($summary['due'], 2) }}</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Remarks</label>
                            <input type="text" name="remarks" class="form-control form-control-sm"
                                   placeholder="Optional remarks" value="{{ old('remarks') }}">
                        </div>

                        <div class="d-flex justify-content-end mt-4">
                            <a href="{{ route('spot-bookings.index') }}" class="btn btn-light me-3">Cancel</a>
                            <button type="submit" class="btn btn-success">Save Payment</button>
                        </div>

                    </div>
                </div>
            </div>

            {{-- RIGHT: PAYMENT HISTORY --}}
            <div class="col-lg-8">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-light">
                        <h4 class="mb-0">Payment History</h4>
                    </div>
                    <div class="card-body">
                        <table class="table table-striped table-hover align-middle text-center">
                            <thead class="table-light">
                                <tr class="fw-bold text-uppercase">
                                    <th>SL</th>
                                    <th>Date</th>
                                    <th>Voucher</th>
                                    <th>Method</th>
                                    <th>Received In</th>
                                    <th class="text-end">Paid Amount</th>
                                    <th>Receipt</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($payments as $payment)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ \Carbon\Carbon::parse($payment->transaction_date)->format('d M Y') }}</td>
                                        <td>{{ $payment->voucher_no }}</td>
                                        <td>{{ $payment->payment_type ?? '—' }}</td>
                                        <td>{{ $payment->to_acc_name ?? '—' }}</td>
                                        <td class="text-end text-success fw-semibold">
                                            {{ number_format($payment->amount, 2) }}
                                        </td>
                                        <td>
    <a href="{{ route('spot-bookings.receipt', $payment->id) }}" target="_blank"
       class="btn btn-sm btn-light-primary">Print</a>
</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="text-muted py-3">No payment received yet.</td></tr>
                                @endforelse
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <th colspan="5" class="text-end">Total Received:</th>
                                    <th class="text-end text-success fs-6">
                                        {{ number_format($summary['received'], 2) }}
                                    </th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </form>
</div>

<script>
    setTimeout(function () {
        $('#paymentType').on('change', function () {
            var paymentType = $(this).val();
            var code = 100020002; // Cash

            if (paymentType === 'Bank')  code = 100020004;
            if (paymentType === 'mBank') code = 100020003;

            var url = "{{ route('account_list', ['code' => ':code']) }}".replace(':code', code);

            $.ajax({
                url: url,
                type: 'GET',
                data: { '_token': '{{ csrf_token() }}' },
                dataType: 'json',
                success: function (response) {
                    var list = response.acList;
                    $('#accountsName').empty().append('<option value="">Select Account</option>');
                    if (list && Object.keys(list).length > 0) {
                        $.each(list, function (id, name) {
                            $('#accountsName').append('<option value="' + id + '">' + name + '</option>');
                        });
                    }
                }
            });
        });
    }, 500);
</script>
</x-default-layout>