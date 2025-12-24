@extends('layouts/contentNavbarLayout')

@section('title', 'Interest Calculation')

@section('content')
<h4 class="py-3 mb-4">
  <span class="text-muted fw-light">Reports /</span> Interest Calculation
</h4>

<div class="card mb-4">
  <div class="card-header">
    <h5 class="mb-0">Calculate Interest</h5>
  </div>
  <div class="card-body">
    <form action="{{ route('interest-calculation.index') }}" method="GET">
      <div class="row">
        <div class="col-md-3">
          <label class="form-label">Party *</label>
          <select class="form-select" name="party_id" required>
            <option value="">Select Party</option>
            @foreach($parties as $p)
              <option value="{{ $p->id }}" {{ request('party_id') == $p->id ? 'selected' : '' }}>
                {{ $p->party_code }} - {{ $p->party_name }}
              </option>
            @endforeach
          </select>
        </div>
        <div class="col-md-2">
          <label class="form-label">Start Date</label>
          <input type="date" class="form-control" name="start_date" value="{{ request('start_date') }}">
        </div>
        <div class="col-md-2">
          <label class="form-label">End Date</label>
          <input type="date" class="form-control" name="end_date" value="{{ request('end_date') }}">
        </div>
        <div class="col-md-2">
          <label class="form-label">Rate (%)</label>
          <input type="number" class="form-control" name="rate" value="{{ request('rate', 12) }}" step="0.01">
        </div>
        <div class="col-md-3">
          <label class="form-label">&nbsp;</label>
          <button type="submit" class="btn btn-primary w-100">Calculate</button>
        </div>
      </div>
    </form>
  </div>
</div>

@if($calculation)
<div class="card">
  <div class="card-header bg-primary text-white">
    <h5 class="mb-0">Interest Calculation for {{ $party->party_name }}</h5>
  </div>
  <div class="card-body">
    <div class="row mb-4">
      <div class="col-md-3">
        <div class="card bg-light">
          <div class="card-body">
            <small class="text-muted">Principal Amount</small>
            <h4>₹{{ number_format($calculation->principal, 2) }}</h4>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card bg-light">
          <div class="card-body">
            <small class="text-muted">Interest Rate</small>
            <h4>{{ $calculation->rate }}%</h4>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card bg-light">
          <div class="card-body">
            <small class="text-muted">Days</small>
            <h4>{{ $calculation->days }}</h4>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card bg-success text-white">
          <div class="card-body">
            <small>Total Interest</small>
            <h4>₹{{ number_format($calculation->interest_amount, 2) }}</h4>
          </div>
        </div>
      </div>
    </div>
    
    <h6>Day-wise Breakdown</h6>
    <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
      <table class="table table-sm table-bordered">
        <thead class="table-light sticky-top">
          <tr>
            <th>Date</th>
            <th>Balance</th>
            <th>Days</th>
            <th class="text-end">Interest</th>
          </tr>
        </thead>
        <tbody>
          @foreach($calculation->day_wise_breakdown as $day)
          <tr>
            <td>{{ $day['date'] }}</td>
            <td>₹{{ number_format($day['balance'], 2) }}</td>
            <td>{{ $day['days'] }}</td>
            <td class="text-end">₹{{ number_format($day['interest'], 2) }}</td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>
@endif

@endsection
