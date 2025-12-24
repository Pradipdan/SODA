@extends('layouts/contentNavbarLayout')

@section('title', 'Parties')

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css') }}">
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js') }}"></script>
@endsection

@section('content')
<h4 class="py-3 mb-4">
  <span class="text-muted fw-light">Admin /</span> Parties
</h4>

<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h5 class="mb-0">Party List</h5>
    <a href="{{ route('parties.create') }}" class="btn btn-primary">Add Party</a>
  </div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered yajra-datatable">
        <thead>
          <tr>
            <th>No</th>
            <th>Party Code</th>
            <th>Party Name</th>
            <th>City</th>
            <th>Phone</th>
            <th>Opening Balance</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection

@section('page-script')
<script type="text/javascript">
  $(function () {
    var table = $('.yajra-datatable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('parties.index') }}",
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
            {data: 'party_code', name: 'party_code'},
            {data: 'party_name', name: 'party_name'},
            {data: 'city', name: 'city'},
            {data: 'phone_number', name: 'phone_number'},
            {data: 'opening_balance', name: 'opening_balance'},
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ]
    });
  });
</script>
@endsection
