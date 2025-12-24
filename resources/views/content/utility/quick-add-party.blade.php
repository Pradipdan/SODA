@extends('layouts/contentNavbarLayout')

@section('title', 'Quick Add Party')

@section('content')
<h4 class="py-3 mb-4">
  <span class="text-muted fw-light">Utility /</span> Quick Add Party
</h4>

<div class="row">
  <div class="col-md-6 mx-auto">
    <div class="card">
      <div class="card-header">
        <h5 class="mb-0">Quick Add Party</h5>
      </div>
      <div class="card-body">
        @if(session('success'))
        <div class="alert alert-success alert-dismissible" role="alert">
          {{ session('success') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif
        
        <form action="{{ route('quick-add-party.store') }}" method="POST">
          @csrf
          
          <div class="mb-3">
            <label class="form-label" for="party_code">Party Code *</label>
            <input type="text" class="form-control @error('party_code') is-invalid @enderror" id="party_code" name="party_code" value="{{ old('party_code') }}" required>
            @error('party_code')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
          
          <div class="mb-3">
            <label class="form-label" for="party_name">Party Name *</label>
            <input type="text" class="form-control @error('party_name') is-invalid @enderror" id="party_name" name="party_name" value="{{ old('party_name') }}" required>
            @error('party_name')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
          
          <div class="mb-3">
            <label class="form-label" for="opening_balance">Opening Balance</label>
            <input type="number" class="form-control @error('opening_balance') is-invalid @enderror" id="opening_balance" name="opening_balance" value="{{ old('opening_balance', 0) }}" step="0.01">
            @error('opening_balance')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
          
          <div class="d-flex justify-content-between">
            <a href="{{ route('parties.index') }}" class="btn btn-secondary">View All Parties</a>
            <button type="submit" class="btn btn-primary">Add Party</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

@endsection
