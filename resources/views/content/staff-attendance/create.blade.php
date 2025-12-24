@extends('layouts/layoutMaster')

@section('title', 'Add Staff Attendance')

@section('content')
    <div class="row">
        <div class="col-xl-12">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Add New Staff Attendance Record</h5>
                    <a href="{{ route('staff-attendance.index') }}" class="btn btn-secondary">
                        <i class="ti ti-arrow-left me-1"></i> Back to List
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('staff-attendance.store') }}" method="POST">
                        @csrf

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="branch_id">Branch <span class="text-danger">*</span></label>
                                <select class="form-select @error('branch_id') is-invalid @enderror" id="branch_id"
                                    name="branch_id" required>
                                    <option value="">Select Branch</option>
                                    @foreach ($branches as $branch)
                                        <option value="{{ $branch->id }}"
                                            {{ old('branch_id') == $branch->id ? 'selected' : '' }}>
                                            {{ $branch->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('branch_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="name">Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror"
                                    id="name" name="name" value="{{ old('name') }}" placeholder="Enter name"
                                    required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="mobile_number">Mobile Number <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('mobile_number') is-invalid @enderror"
                                    id="mobile_number" name="mobile_number" value="{{ old('mobile_number') }}"
                                    placeholder="Enter mobile number" required>
                                @error('mobile_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="staff_name">Staff Name <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('staff_name') is-invalid @enderror"
                                    id="staff_name" name="staff_name" value="{{ old('staff_name') }}"
                                    placeholder="Enter staff name" required>
                                @error('staff_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="in_time">In Time <span class="text-danger">*</span></label>
                                <input type="time" class="form-control @error('in_time') is-invalid @enderror"
                                    id="in_time" name="in_time" value="{{ old('in_time') }}" required>
                                @error('in_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="out_time">Out Time <span class="text-danger">*</span></label>
                                <input type="time" class="form-control @error('out_time') is-invalid @enderror"
                                    id="out_time" name="out_time" value="{{ old('out_time') }}" required>
                                @error('out_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="payment_mode">Payment Mode <span
                                        class="text-danger">*</span></label>
                                <select class="form-select @error('payment_mode') is-invalid @enderror" id="payment_mode"
                                    name="payment_mode" required>
                                    <option value="">Select Payment Mode</option>
                                    <option value="cash" {{ old('payment_mode') == 'cash' ? 'selected' : '' }}>Cash
                                    </option>
                                    <option value="online" {{ old('payment_mode') == 'online' ? 'selected' : '' }}>Online
                                    </option>
                                </select>
                                @error('payment_mode')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="amount">Amount <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">₹</span>
                                    <input type="number" step="0.01"
                                        class="form-control @error('amount') is-invalid @enderror" id="amount"
                                        name="amount" value="{{ old('amount') }}" placeholder="0.00" required>
                                    @error('amount')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary me-2">
                                <i class="ti ti-device-floppy me-1"></i> Save Record
                            </button>
                            <a href="{{ route('staff-attendance.index') }}" class="btn btn-label-secondary">
                                <i class="ti ti-x me-1"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('page-script')
    <script>
        $(document).ready(function() {
            // Calculate duration when times change
            $('#in_time, #out_time').on('change', function() {
                var inTime = $('#in_time').val();
                var outTime = $('#out_time').val();

                if (inTime && outTime) {
                    var start = new Date('2000-01-01 ' + inTime);
                    var end = new Date('2000-01-01 ' + outTime);

                    if (end > start) {
                        var diff = Math.abs(end - start) / 1000;
                        var hours = Math.floor(diff / 3600);
                        var minutes = Math.floor((diff % 3600) / 60);

                        var duration = hours.toString().padStart(2, '0') + ':' + minutes.toString()
                            .padStart(2, '0');

                        toastr.info('Duration: ' + duration + ' hours', 'Calculated');
                    } else {
                        toastr.warning('Out time must be after in time!', 'Invalid Time');
                    }
                }
            });
        });
    </script>
@endsection
