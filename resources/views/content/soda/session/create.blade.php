@extends('layouts/contentNavbarLayout')

@section('title', 'Create Session')

@section('content')
<h4 class="py-3 mb-4">
  <span class="text-muted fw-light">SODA / Session /</span> Create
</h4>

<div class="card">
  <div class="card-header">
    <h5 class="mb-0">Create New Session</h5>
  </div>
  
  <div class="card-body">
    <form action="{{ route('match-sessions.store') }}" method="POST">
      @csrf
      
      <div class="row mb-3">
        <div class="col-md-6">
          <label class="form-label" for="nation">Nation *</label>
          <input type="text" class="form-control" id="nation" name="nation" value="{{ old('nation') }}" required>
        </div>
        
        <div class="col-md-6">
          <label class="form-label" for="overs">Overs *</label>
          <input type="number" class="form-control" id="overs" name="overs" value="{{ old('overs') }}" required min="1">
        </div>
      </div>
      
      <div class="mb-3">
        <label class="form-label" for="remarks">Remarks</label>
        <textarea class="form-control" id="remarks" name="remarks" rows="3">{{ old('remarks') }}</textarea>
      </div>
      
      <div class="d-flex justify-content-between">
        <a href="{{ route('match-sessions.index') }}" class="btn btn-secondary">Cancel</a>
        <button type="submit" class="btn btn-primary">Create Session</button>
      </div>
    </form>
  </div>
</div>
@endsection
