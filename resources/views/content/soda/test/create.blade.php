@extends('layouts/contentNavbarLayout')

@section('title', 'Create Test Match')

@section('content')
<h4 class="py-3 mb-4">
  <span class="text-muted fw-light">SODA / Test /</span> Create Match
</h4>

<div class="card">
  <div class="card-header">
    <h5 class="mb-0">Create New Test Match</h5>
  </div>
  
  <div class="card-body">
    <form action="{{ route('test-matches.store') }}" method="POST">
      @csrf
      
      <div class="row mb-3">
        <div class="col-md-4">
          <label class="form-label" for="nation_a">Nation A *</label>
          <input type="text" class="form-control @error('nation_a') is-invalid @enderror" id="nation_a" name="nation_a" value="{{ old('nation_a') }}" required>
          @error('nation_a')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        
        <div class="col-md-4">
          <label class="form-label" for="nation_b">Nation B *</label>
          <input type="text" class="form-control @error('nation_b') is-invalid @enderror" id="nation_b" name="nation_b" value="{{ old('nation_b') }}" required>
          @error('nation_b')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        
        <div class="col-md-4">
          <label class="form-label" for="nation_c">Nation C (Draw/Other)</label>
          <input type="text" class="form-control @error('nation_c') is-invalid @enderror" id="nation_c" name="nation_c" value="{{ old('nation_c') }}">
          @error('nation_c')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
      </div>
      
      <div class="row mb-3">
        <div class="col-md-6">
          <label class="form-label" for="match_date">Match Date</label>
          <input type="date" class="form-control" id="match_date" name="match_date" value="{{ old('match_date') }}">
        </div>
        
        <div class="col-md-6">
          <label class="form-label" for="result">Result</label>
          <input type="text" class="form-control" id="result" name="result" value="{{ old('result') }}">
        </div>
      </div>
      
      <div class="mb-3">
        <label class="form-label" for="remarks">Remarks</label>
        <textarea class="form-control" id="remarks" name="remarks" rows="3">{{ old('remarks') }}</textarea>
      </div>
      
      <div class="d-flex justify-content-between">
        <a href="{{ route('test-matches.index') }}" class="btn btn-secondary">Cancel</a>
        <button type="submit" class="btn btn-primary">Create Match</button>
      </div>
    </form>
  </div>
</div>
@endsection
