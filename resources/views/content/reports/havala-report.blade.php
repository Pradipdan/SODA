@extends('layouts/contentNavbarLayout')

@section('title', 'Havala Report')

@section('content')
<h4 class="py-3 mb-4">
  <span class="text-muted fw-light">Reports /</span> Havala Report
</h4>

<div class="card mb-3">
  <div class="card-body">
    <form action="{{ route('havala-report.index') }}" method="GET">
      <div class="row">
        <div class="col-md-3">
          <label class="form-label">Start Date</label>
          <input type="date" class="form-control" name="start_date" value="{{ request('start_date') }}">
        </div>
        <div class="col-md-3">
          <label class="form-label">End Date</label>
          <input type="date" class="form-control" name="end_date" value="{{ request('end_date') }}">
        </div>
        <div class="col-md-4">
          <label class="form-label">Search</label>
          <input type="text" class="form-control" name="search" placeholder="Party name, code, or remark" value="{{ request('search') }}">
        </div>
        <div class="col-md-2">
          <label class="form-label">&nbsp;</label>
          <button type="submit" class="btn btn-primary w-100">Filter</button>
        </div>
      </div>
    </form>
  </div>
</div>

<div class="card">
  <div class="card-header">
    <h5 class="mb-0">Havala Transactions</h5>
  </div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered" id="havalaReportTable">
        <thead>
          <tr>
            <th>ID</th>
            <th>Date</th>
            <th>From Party</th>
            <th>To Party</th>
            <th>Amount</th>
            <th>Remark</th>
            <th>Type</th>
          </tr>
        </thead>
        <tbody>
          @forelse($transactions as $txn)
          <tr>
            <td>{{ $txn->id }}</td>
            <td>{{ $txn->created_at->format('Y-m-d H:i') }}</td>
            <td>{{ $txn->party->party_code }} - {{ $txn->party->party_name }}</td>
            <td>{{ $txn->havalaParty->party_code }} - {{ $txn->havalaParty->party_name }}</td>
            <td class="text-end">₹{{ number_format($txn->amount, 2) }}</td>
            <td>{{ $txn->remark }}</td>
            <td><span class="badge bg-{{ $txn->transaction_type == 'manual' ? 'info' : 'success' }}">{{ ucfirst($txn->transaction_type) }}</span></td>
          </tr>
          @empty
          <tr>
            <td colspan="7" class="text-center">No transactions found</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

@endsection

@section('page-script')
<script>
  $(document).ready(function() {
    $('#havalaReportTable').DataTable({
      order: [[0, 'desc']]
    });
  });
</script>
@endsection
