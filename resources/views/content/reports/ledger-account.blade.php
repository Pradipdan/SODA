@extends('layouts/contentNavbarLayout')

@section('title', 'Ledger Account')

@section('content')
<h4 class="py-3 mb-4">
  <span class="text-muted fw-light">Reports /</span> Ledger Account
</h4>

<div class="card mb-4">
  <div class="card-header">
    <h5 class="mb-0">Select Party and Date Range</h5>
  </div>
  <div class="card-body">
    <form action="{{ route('ledger-account.index') }}" method="GET">
      <div class="row">
        <div class="col-md-4 mb-3">
          <label class="form-label" for="party_id">Party *</label>
          <select class="form-select" id="party_id" name="party_id" required>
            <option value="">Select Party</option>
            @foreach($parties as $p)
              <option value="{{ $p->id }}" {{ request('party_id') == $p->id ? 'selected' : '' }}>
                {{ $p->party_code }} - {{ $p->party_name }}
              </option>
            @endforeach
          </select>
        </div>
        
        <div class="col-md-3 mb-3">
          <label class="form-label" for="start_date">Start Date</label>
          <input type="date" class="form-control" id="start_date" name="start_date" value="{{ $startDate ?? '' }}">
        </div>
        
        <div class="col-md-3 mb-3">
          <label class="form-label" for="end_date">End Date</label>
          <input type="date" class="form-control" id="end_date" name="end_date" value="{{ $endDate ?? '' }}">
        </div>
        
        <div class="col-md-2 mb-3">
          <label class="form-label">&nbsp;</label>
          <button type="submit" class="btn btn-primary w-100">View Report</button>
        </div>
      </div>
    </form>
  </div>
</div>

@if($ledgerEntries)
<div class="card">
  <div class="card-header d-flex justify-content-between">
    <h5 class="mb-0">Ledger for {{ $party->party_name }}</h5>
    <span class="badge bg-primary">Opening Balance: ₹{{ number_format($party->opening_balance, 2) }}</span>
  </div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered">
        <thead>
          <tr>
            <th>Date</th>
            <th>Narration</th>
            <th>Debit</th>
            <th>Credit</th>
            <th>Balance</th>
          </tr>
        </thead>
        <tbody>
          @forelse($ledgerEntries as $entry)
          <tr>
            <td>{{ $entry->entry_date->format('Y-m-d') }}</td>
            <td>{{ $entry->narration }}</td>
            <td class="text-end">{{ $entry->debit > 0 ? number_format($entry->debit, 2) : '-' }}</td>
            <td class="text-end">{{ $entry->credit > 0 ? number_format($entry->credit, 2) : '-' }}</td>
            <td class="text-end">{{ number_format($entry->balance, 2) }}</td>
          </tr>
          @empty
          <tr>
            <td colspan="5" class="text-center">No entries found for selected period</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endif

@endsection
