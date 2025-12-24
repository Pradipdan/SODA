@extends('layouts/contentNavbarLayout')

@section('title', 'Create OneDay Match')

@section('content')
<h4 class="py-3 mb-4">
  <span class="text-muted fw-light">SODA / OneDay /</span> Create Match
</h4>

<div class="card">
  <div class="card-header">
    <h5 class="mb-0">Create New OneDay Match</h5>
  </div>
  
  <div class="card-body">
    <form action="{{ route('oneday-matches.store') }}" method="POST">
      @csrf
      
      <div class="row mb-3">
        <div class="col-md-6">
          <label class="form-label" for="nation_a">Nation A *</label>
          <input type="text" class="form-control @error('nation_a') is-invalid @enderror" id="nation_a" name="nation_a" value="{{ old('nation_a') }}" required>
          @error('nation_a')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>
        
        <div class="col-md-6">
          <label class="form-label" for="nation_b">Nation B *</label>
          <input type="text" class="form-control @error('nation_b') is-invalid @enderror" id="nation_b" name="nation_b" value="{{ old('nation_b') }}" required>
          @error('nation_b')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>
      </div>
      
      <div class="row mb-3">
        <div class="col-md-6">
          <label class="form-label" for="match_date">Match Date</label>
          <input type="date" class="form-control @error('match_date') is-invalid @enderror" id="match_date" name="match_date" value="{{ old('match_date') }}">
          @error('match_date')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>
        
        <div class="col-md-6">
          <label class="form-label" for="winner">Winner</label>
          <input type="text" class="form-control @error('winner') is-invalid @enderror" id="winner" name="winner" value="{{ old('winner') }}">
          @error('winner')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>
      </div>
      
      <div class="mb-3">
        <label class="form-label" for="remarks">Remarks</label>
        <textarea class="form-control @error('remarks') is-invalid @enderror" id="remarks" name="remarks" rows="3">{{ old('remarks') }}</textarea>
        @error('remarks')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>
      
      <div class="d-flex justify-content-between">
        <a href="{{ route('oneday-matches.index') }}" class="btn btn-secondary">Cancel</a>
        <button type="submit" class="btn btn-primary">Create Match</button>
      </div>
    </form>
  </div>
</div>
@endsection
