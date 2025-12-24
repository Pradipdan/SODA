@extends('layouts/contentNavbarLayout')

@section('title', 'Select Match Report')

@section('content')
<h4 class="py-3 mb-4">
  <span class="text-muted fw-light">Reports /</span> Select Match Report
</h4>

<div class="card">
  <div class="card-header">
    <h5 class="mb-0">Select Matches for Report</h5>
  </div>
  <div class="card-body">
    <form action="{{ route('select-match.index') }}" method="GET">
      <div class="row">
        <div class="col-md-6">
          <h6>OneDay Matches</h6>
          <div class="list-group mb-3" style="max-height: 300px; overflow-y: auto;">
            @forelse($onedayMatches as $match)
            <label class="list-group-item">
              <input class="form-check-input me-1" type="checkbox" name="selected_matches[]" value="oneday_{{ $match->id }}">
              {{ $match->nation_a }} vs {{ $match->nation_b }} - {{ $match->match_date?->format('Y-m-d') ?? 'TBD' }}
            </label>
            @empty
            <div class="list-group-item">No OneDay matches found</div>
            @endforelse
          </div>
        </div>
        
        <div class="col-md-6">
          <h6>Test Matches</h6>
          <div class="list-group mb-3" style="max-height: 300px; overflow-y: auto;">
            @forelse($testMatches as $match)
            <label class="list-group-item">
              <input class="form-check-input me-1" type="checkbox" name="selected_matches[]" value="test_{{ $match->id }}">
              {{ $match->nation_a }} vs {{ $match->nation_b }} - {{ $match->match_date?->format('Y-m-d') ?? 'TBD' }}
            </label>
            @empty
            <div class="list-group-item">No Test matches found</div>
            @endforelse
          </div>
        </div>
      </div>
      
      <button type="submit" class="btn btn-primary">Generate Report</button>
    </form>
  </div>
</div>

@if(count($selectedMatches) > 0)
<div class="card mt-4">
  <div class="card-header">
    <h5 class="mb-0">Selected Matches Report</h5>
  </div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered">
        <thead>
          <tr>
            <th>Type</th>
            <th>Nation A</th>
            <th>Nation B</th>
            <th>Nation C</th>
            <th>Match Date</th>
            <th>Result/Winner</th>
          </tr>
        </thead>
        <tbody>
          @foreach($selectedMatches as $item)
          <tr>
            <td><span class="badge bg-primary">{{ $item['type'] }}</span></td>
            <td>{{ $item['match']->nation_a }}</td>
            <td>{{ $item['match']->nation_b }}</td>
            <td>{{ $item['match']->nation_c ?? '-' }}</td>
            <td>{{ $item['match']->match_date?->format('Y-m-d') ?? 'TBD' }}</td>
            <td>{{ $item['match']->winner ?? $item['match']->result ?? 'TBD' }}</td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>
@endif

@endsection
