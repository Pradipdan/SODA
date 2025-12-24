@extends('layouts/contentNavbarLayout')

@section('title', 'Import Party')

@section('content')
<h4 class="py-3 mb-4">
  <span class="text-muted fw-light">Utility /</span> Import Party
</h4>

<div class="row">
  <div class="col-md-8 mx-auto">
    <div class="card">
      <div class="card-header">
        <h5 class="mb-0">Import Parties from CSV</h5>
      </div>
      <div class="card-body">
        @if(session('success'))
        <div class="alert alert-success alert-dismissible" role="alert">
          {{ session('success') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif
        
        @if(session('error'))
        <div class="alert alert-danger alert-dismissible" role="alert">
          {{ session('error') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif
        
        <div class="alert alert-info">
          <h6 class="alert-heading">CSV Format Requirements:</h6>
          <ul class="mb-0">
            <li>First row should be headers: party_code, party_name, phone, city, opening_balance</li>
            <li>Party code must be unique</li>
            <li>Party name is required</li>
            <li>File size should not exceed 2MB</li>
          </ul>
        </div>
        
        <form action="{{ route('import-party.import') }}" method="POST" enctype="multipart/form-data">
          @csrf
          
          <div class="mb-3">
            <label class="form-label" for="file">Select CSV File *</label>
            <input type="file" class="form-control @error('file') is-invalid @enderror" id="file" name="file" accept=".csv" required>
            @error('file')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
          
          <div class="d-flex justify-content-between">
            <a href="{{ route('import-party.sample') }}" class="btn btn-secondary">
              <i class="ti ti-download me-1"></i> Download Sample CSV
            </a>
            <button type="submit" class="btn btn-primary">
              <i class="ti ti-upload me-1"></i> Import Parties
            </button>
          </div>
        </form>
      </div>
    </div>
    
    <div class="card mt-4">
      <div class="card-header">
        <h5 class="mb-0">Sample CSV Format</h5>
      </div>
      <div class="card-body">
        <pre class="bg-light p-3 rounded"><code>party_code,party_name,phone,city,opening_balance
P001,Sample Party 1,1234567890,Mumbai,10000
P002,Sample Party 2,0987654321,Delhi,5000</code></pre>
      </div>
    </div>
  </div>
</div>

@endsection
