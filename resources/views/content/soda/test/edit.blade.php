@extends('layouts/contentNavbarLayout')

@section('title', 'Edit Test Match')

@section('content')
<h4 class="py-3 mb-4">
  <span class="text-muted fw-light">SODA / Test /</span> Edit Match
</h4>

<div class="card">
  <div class="card-header">
    <h5 class="mb-0">Edit Test Match</h5>
  </div>
  
  <div class="card-body">
    <form action="{{ route('test-matches.update', $testMatch->id) }}" method="POST">
      @csrf
      @method('PUT')
      
      <div class="row mb-3">
        <div class="col-md-4">
          <label class="form-label" for="nation_a">Nation A *</label>
          <input type="text" class="form-control" id="nation_a" name="nation_a" value="{{ old('nation_a', $testMatch->nation_a) }}" required>
        </div>
        
        <div class="col-md-4">
          <label class="form-label" for="nation_b">Nation B *</label>
          <input type="text" class="form-control" id="nation_b" name="nation_b" value="{{ old('nation_b', $testMatch->nation_b) }}" required>
        </div>
        
        <div class="col-md-4">
          <label class="form-label" for="nation_c">Nation C (Draw/Other)</label>
          <input type="text" class="form-control" id="nation_c" name="nation_c" value="{{ old('nation_c', $testMatch->nation_c) }}">
        </div>
      </div>
      
      <div class="row mb-3">
        <div class="col-md-6">
          <label class="form-label" for="match_date">Match Date</label>
          <input type="date" class="form-control" id="match_date" name="match_date" value="{{ old('match_date', $testMatch->match_date?->format('Y-m-d')) }}">
        </div>
        
        <div class="col-md-6">
          <label class="form-label" for="result">Result</label>
          <input type="text" class="form-control" id="result" name="result" value="{{ old('result', $testMatch->result) }}">
        </div>
      </div>
      
      <div class="mb-3">
        <label class="form-label" for="remarks">Remarks</label>
        <textarea class="form-control" id="remarks" name="remarks" rows="3">{{ old('remarks', $testMatch->remarks) }}</textarea>
      </div>
      
      <div class="d-flex justify-content-between">
        <a href="{{ route('test-matches.index') }}" class="btn btn-secondary">Cancel</a>
        <button type="submit" class="btn btn-primary">Update Match</button>
      </div>
    </form>
  </div>
</div>
@endsection
