@extends('layouts/contentNavbarLayout')

@section('title', 'Trial Balance')

@section('content')
<h4 class="py-3 mb-4">
  <span class="text-muted fw-light">Reports /</span> Trial Balance
</h4>

<div class="card mb-3">
  <div class="card-body">
    <form action="{{ route('trial-balance.index') }}" method="GET" class="d-flex gap-2">
      <div class="form-check">
        <input class="form-check-input" type="checkbox" name="is_all_tally" id="is_all_tally" value="1" {{ $isAllTally ? 'checked' : '' }}>
        <label class="form-check-label" for="is_all_tally">Show Only Tally</label>
      </div>
      <button type="submit" class="btn btn-sm btn-primary">Apply Filter</button>
    </form>
  </div>
</div>

<div class="row">
  <div class="col-md-6">
    <div class="card">
      <div class="card-header bg-danger text-white">
        <h5 class="mb-0">Debit Balances</h5>
      </div>
      <div class="card-body">
        <table class="table table-sm">
          <thead>
            <tr>
              <th>Party Code</th>
              <th>Party Name</th>
              <th class="text-end">Amount</th>
            </tr>
          </thead>
          <tbody>
            @forelse($debitParties as $party)
            <tr>
              <td>{{ $party->party_code }}</td>
              <td>{{ $party->party_name }}</td>
              <td class="text-end">₹{{ number_format(abs($party->current_balance), 2) }}</td>
            </tr>
            @empty
            <tr>
              <td colspan="3" class="text-center">No debit balances</td>
            </tr>
            @endforelse
          </tbody>
          <tfoot>
            <tr class="fw-bold">
              <td colspan="2">Total Debit</td>
              <td class="text-end">₹{{ number_format($totalDebit, 2) }}</td>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>
  </div>
  
  <div class="col-md-6">
    <div class="card">
      <div class="card-header bg-success text-white">
        <h5 class="mb-0">Credit Balances</h5>
      </div>
      <div class="card-body">
        <table class="table table-sm">
          <thead>
            <tr>
              <th>Party Code</th>
              <th>Party Name</th>
              <th class="text-end">Amount</th>
            </tr>
          </thead>
          <tbody>
            @forelse($creditParties as $party)
            <tr>
              <td>{{ $party->party_code }}</td>
              <td>{{ $party->party_name }}</td>
              <td class="text-end">₹{{ number_format($party->current_balance, 2) }}</td>
            </tr>
            @empty
            <tr>
              <td colspan="3" class="text-center">No credit balances</td>
            </tr>
            @endforelse
          </tbody>
          <tfoot>
            <tr class="fw-bold">
              <td colspan="2">Total Credit</td>
              <td class="text-end">₹{{ number_format($totalCredit, 2) }}</td>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>
  </div>
</div>

@endsection
