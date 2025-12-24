@extends('layouts/contentNavbarLayout')

@section('title', 'Havala Account')

@section('content')
<h4 class="py-3 mb-4">
  <span class="text-muted fw-light">Reports /</span> Havala Account
</h4>

<div class="row">
  <div class="col-md-9">
    <div class="card">
      <div class="card-header d-flex justify-content-between">
        <h5 class="mb-0">Havala Transactions</h5>
        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createHavalaModal">
          <i class="ti ti-plus me-1"></i> Create Havala
        </button>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-bordered" id="havalaTable">
            <thead>
              <tr>
                <th>ID</th>
                <th>From Party</th>
                <th>To Party</th>
                <th>Amount</th>
                <th>Type</th>
                <th>Remark</th>
                <th>Status</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              @forelse($transactions as $txn)
              <tr>
                <td>{{ $txn->id }}</td>
                <td>{{ $txn->party->party_name }}</td>
                <td>{{ $txn->havalaParty->party_name }}</td>
                <td class="text-end">₹{{ number_format($txn->amount, 2) }}</td>
                <td><span class="badge bg-{{ $txn->transaction_type == 'manual' ? 'info' : 'success' }}">{{ ucfirst($txn->transaction_type) }}</span></td>
                <td>{{ $txn->remark }}</td>
                <td>
                  @if($txn->is_frozen)
                    <span class="badge bg-danger">Frozen</span>
                  @else
                    <span class="badge bg-success">Active</span>
                  @endif
                </td>
                <td>
                  @if(!$txn->is_frozen)
                  <form action="{{ route('havala-account.freeze', $txn->id) }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-warning" onclick="return confirm('Freeze this transaction?')">Freeze</button>
                  </form>
                  @endif
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="8" class="text-center">No transactions found</td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
  
  <div class="col-md-3">
    <div class="card">
      <div class="card-header">
        <h5 class="mb-0">Balance Summary</h5>
      </div>
      <div class="card-body">
        <div class="mb-3">
          <small class="text-muted">Opening Balance</small>
          <h4>₹{{ number_format($openingBalance, 2) }}</h4>
        </div>
        <div class="mb-3">
          <small class="text-muted">Transaction Amount</small>
          <h4>₹{{ number_format($transactionAmount, 2) }}</h4>
        </div>
        <hr>
        <div>
          <small class="text-muted">Closing Balance</small>
          <h3 class="text-primary">₹{{ number_format($closingBalance, 2) }}</h3>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Create Havala Modal -->
<div class="modal fade" id="createHavalaModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Create Havala Transaction</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form action="{{ route('havala-account.create-manual') }}" method="POST">
        @csrf
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">From Party</label>
            <select class="form-select" name="party_id" required>
              <option value="">Select Party</option>
              @foreach($parties as $p)
                <option value="{{ $p->id }}">{{ $p->party_code }} - {{ $p->party_name }}</option>
              @endforeach
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">To Party</label>
            <select class="form-select" name="havala_party_id" required>
              <option value="">Select Party</option>
              @foreach($parties as $p)
                <option value="{{ $p->id }}">{{ $p->party_code }} - {{ $p->party_name }}</option>
              @endforeach
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Amount</label>
            <input type="number" class="form-control" name="amount" step="0.01" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Remark</label>
            <textarea class="form-control" name="remark" rows="2"></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Create</button>
        </div>
      </form>
    </div>
  </div>
</div>

@endsection

@section('page-script')
<script>
  $(document).ready(function() {
    $('#havalaTable').DataTable({
      order: [[0, 'desc']]
    });
  });
</script>
@endsection
