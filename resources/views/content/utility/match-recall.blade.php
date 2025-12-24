@extends('layouts/contentNavbarLayout')

@section('title', 'Match Recall')

@section('content')
<h4 class="py-3 mb-4">
  <span class="text-muted fw-light">Utility /</span> Match Recall
</h4>

<div class="card mb-3">
  <div class="card-body">
    <form action="{{ route('match-recall.index') }}" method="GET">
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
          <label class="form-label">Nation</label>
          <input type="text" class="form-control" name="nation" placeholder="Search by nation name" value="{{ request('nation') }}">
        </div>
        <div class="col-md-2">
          <label class="form-label">&nbsp;</label>
          <button type="submit" class="btn btn-primary w-100">Search</button>
        </div>
      </div>
    </form>
  </div>
</div>

<div class="row">
  <div class="col-md-6">
    <div class="card">
      <div class="card-header bg-primary text-white">
        <h5 class="mb-0">OneDay Matches</h5>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-sm">
            <thead>
              <tr>
                <th>Date</th>
                <th>Nations</th>
                <th>Winner</th>
              </tr>
            </thead>
            <tbody>
              @forelse($onedayMatches as $match)
              <tr>
                <td>{{ $match->match_date?->format('Y-m-d') ?? 'TBD' }}</td>
                <td>{{ $match->nation_a }} vs {{ $match->nation_b }}</td>
                <td>{{ $match->winner ?? 'TBD' }}</td>
              </tr>
              @empty
              <tr>
                <td colspan="3" class="text-center">No matches found</td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
  
  <div class="col-md-6">
    <div class="card">
      <div class="card-header bg-success text-white">
        <h5 class="mb-0">Test Matches</h5>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-sm">
            <thead>
              <tr>
                <th>Date</th>
                <th>Nations</th>
                <th>Result</th>
              </tr>
            </thead>
            <tbody>
              @forelse($testMatches as $match)
              <tr>
                <td>{{ $match->match_date?->format('Y-m-d') ?? 'TBD' }}</td>
                <td>{{ $match->nation_a }} vs {{ $match->nation_b }}</td>
                <td>{{ $match->result ?? 'TBD' }}</td>
              </tr>
              @empty
              <tr>
                <td colspan="3" class="text-center">No matches found</td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

@endsection
