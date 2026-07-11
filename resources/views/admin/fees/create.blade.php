@extends('layouts.admin')

@section('title', 'Collect Fee')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Collect Fee</h3>
            <p class="text-muted">Record a new fee payment</p>
        </div>
        <a href="{{ route('fees.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row">

        <div class="col-lg-8">
            <div class="card shadow border-0">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-cash-stack me-2"></i>Payment Details</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('fees.store') }}" method="POST" id="feeForm">
                        @csrf

                        {{-- Student Select --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Student <span class="text-danger">*</span></label>
                            <select name="student_id" id="studentSelect" class="form-select" required>
                                <option value="">— Select Student —</option>
                                @foreach($students as $student)
                                    <option value="{{ $student->id }}"
                                        data-course="{{ $student->course->course_name }}"
                                        data-roll="{{ $student->roll_no }}"
                                        data-fee="{{ $student->course->fees }}"
                                        {{ (old('student_id', $selectedStudent?->id) == $student->id) ? 'selected' : '' }}>
                                        {{ $student->user->name }} — {{ $student->roll_no }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Student Info Preview --}}
                        <div id="studentInfo" class="alert alert-info d-none mb-3">
                            <div class="row">
                                <div class="col-md-4">
                                    <small class="text-muted d-block">Course</small>
                                    <strong id="infoCourse">—</strong>
                                </div>
                                <div class="col-md-4">
                                    <small class="text-muted d-block">Roll No</small>
                                    <strong id="infoRoll">—</strong>
                                </div>
                                <div class="col-md-4">
                                    <small class="text-muted d-block">Course Fee</small>
                                    <strong id="infoFee">—</strong>
                                </div>
                            </div>
                        </div>

                        <div class="row">

                            {{-- Total Fee --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Total Course Fee (₹) <span class="text-danger">*</span></label>
                                <input type="number"
                                       name="total_fee"
                                       id="totalFee"
                                       class="form-control"
                                       min="0" step="0.01"
                                       value="{{ old('total_fee') }}"
                                       required>
                            </div>

                            {{-- Paid Amount --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Amount Paying Now (₹) <span class="text-danger">*</span></label>
                                <input type="number"
                                       name="paid_amount"
                                       id="paidAmount"
                                       class="form-control"
                                       min="0" step="0.01"
                                       value="{{ old('paid_amount') }}"
                                       required>
                            </div>

                            {{-- Payment Method --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Payment Method <span class="text-danger">*</span></label>
                                <select name="payment_method" class="form-select" required>
                                    <option value="">— Select Method —</option>
                                    <option value="cash"   {{ old('payment_method') == 'cash'   ? 'selected' : '' }}>Cash</option>
                                    <option value="bank"   {{ old('payment_method') == 'bank'   ? 'selected' : '' }}>Bank Transfer</option>
                                    <option value="upi"    {{ old('payment_method') == 'upi'    ? 'selected' : '' }}>UPI</option>
                                    <option value="cheque" {{ old('payment_method') == 'cheque' ? 'selected' : '' }}>Cheque</option>
                                </select>
                            </div>

                            {{-- Payment Date --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Payment Date <span class="text-danger">*</span></label>
                                <input type="date"
                                       name="payment_date"
                                       class="form-control"
                                       value="{{ old('payment_date', date('Y-m-d')) }}"
                                       required>
                            </div>

                            {{-- Remarks --}}
                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-semibold">Remarks</label>
                                <textarea name="remarks"
                                          class="form-control"
                                          rows="2"
                                          placeholder="Optional notes...">{{ old('remarks') }}</textarea>
                            </div>

                        </div>

                        <hr>

                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-check-circle me-1"></i> Record Payment
                        </button>
                        <a href="{{ route('fees.index') }}" class="btn btn-secondary ms-2">Cancel</a>

                    </form>
                </div>
            </div>
        </div>

        {{-- Due Amount Preview --}}
        <div class="col-lg-4">
            <div class="card shadow border-0">
                <div class="card-header bg-white">
                    <h6 class="mb-0 fw-semibold"><i class="bi bi-calculator me-2"></i>Payment Summary</h6>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Total Fee</span>
                        <strong id="summaryTotal">₹0.00</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Paying Now</span>
                        <strong class="text-success" id="summaryPaid">₹0.00</strong>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <span class="fw-semibold">Remaining Due</span>
                        <strong class="text-danger fs-5" id="summaryDue">₹0.00</strong>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>

<script>
    const studentSelect = document.getElementById('studentSelect');
    const totalFeeInput = document.getElementById('totalFee');
    const paidAmountInput = document.getElementById('paidAmount');

    function updateSummary() {
        const total = parseFloat(totalFeeInput.value) || 0;
        const paid  = parseFloat(paidAmountInput.value) || 0;
        const due   = Math.max(0, total - paid);
        document.getElementById('summaryTotal').textContent = '₹' + total.toFixed(2);
        document.getElementById('summaryPaid').textContent  = '₹' + paid.toFixed(2);
        document.getElementById('summaryDue').textContent   = '₹' + due.toFixed(2);
    }

    studentSelect.addEventListener('change', function () {
        const opt = this.options[this.selectedIndex];
        if (this.value) {
            document.getElementById('infoCourse').textContent = opt.dataset.course || '—';
            document.getElementById('infoRoll').textContent   = opt.dataset.roll   || '—';
            document.getElementById('infoFee').textContent    = '₹' + (parseFloat(opt.dataset.fee) || 0).toFixed(2);
            document.getElementById('studentInfo').classList.remove('d-none');
            // Auto-fill total fee from course fee
            if (!totalFeeInput.value) {
                totalFeeInput.value = opt.dataset.fee || '';
                updateSummary();
            }
        } else {
            document.getElementById('studentInfo').classList.add('d-none');
        }
    });

    totalFeeInput.addEventListener('input', updateSummary);
    paidAmountInput.addEventListener('input', updateSummary);

    // Trigger on page load if student pre-selected
    if (studentSelect.value) {
        studentSelect.dispatchEvent(new Event('change'));
    }
</script>

@endsection
