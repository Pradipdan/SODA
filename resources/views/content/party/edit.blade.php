@extends('layouts/contentNavbarLayout')

@section('title', 'Edit Party')

@section('content')
<h4 class="py-3 mb-4">
  <span class="text-muted fw-light">Parties /</span> Edit Party
</h4>

<div class="row">
  <div class="col-md-12">
    <div class="card mb-4">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Basic Details</h5>
      </div>
      <div class="card-body">
        <form action="{{ route('parties.update', $party->id) }}" method="POST">
          @csrf
          @method('PUT')
          <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label" for="party_code">Party Code</label>
                <input type="text" class="form-control" id="party_code" name="party_code" value="{{ $party->party_code }}" />
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label" for="party_name">Party Name</label>
                <input type="text" class="form-control" id="party_name" name="party_name" value="{{ $party->party_name }}" required />
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label" for="city">City</label>
                <input type="text" class="form-control" id="city" name="city" value="{{ $party->city }}" />
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label" for="phone_number">Phone Number</label>
                <input type="text" class="form-control" id="phone_number" name="phone_number" value="{{ $party->phone_number }}" />
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label" for="opening_balance">Opening Balance</label>
                <input type="number" step="0.01" class="form-control" id="opening_balance" name="opening_balance" value="{{ $party->opening_balance }}" />
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label" for="vatav">Vatav</label>
                <input type="number" step="0.01" class="form-control" id="vatav" name="vatav" value="{{ $party->vatav }}" />
              </div>
              <div class="col-md-6 mb-3">
                  <label class="form-label" for="remarks">Remarks</label>
                  <textarea class="form-control" id="remarks" name="remarks">{{ $party->remarks }}</textarea>
              </div>
          </div>
          <hr>
          <h5>Commission Details</h5>
          <div class="row">
              <div class="col-md-4 mb-3">
                  <label class="form-label" for="partner_party_code">Partner Code</label>
                  <input type="text" class="form-control" id="partner_party_code" name="partner_party_code" value="{{ $party->partner_party_code }}" />
              </div>
              <div class="col-md-2 mb-3">
                  <label class="form-label" for="partner_code_per">%</label>
                  <input type="number" step="0.01" class="form-control" id="partner_code_per" name="partner_code_per" value="{{ $party->partner_code_per }}" />
              </div>
              <div class="col-md-4 mb-3">
                  <label class="form-label" for="partner_b_party_code">Partner B Code</label>
                  <input type="text" class="form-control" id="partner_b_party_code" name="partner_b_party_code" value="{{ $party->partner_b_party_code }}" />
              </div>
             <div class="col-md-2 mb-3">
                  <label class="form-label" for="partner_b_code_per">%</label>
                  <input type="number" step="0.01" class="form-control" id="partner_b_code_per" name="partner_b_code_per" value="{{ $party->partner_b_code_per }}" />
              </div>
              
               <div class="col-md-6 mb-3">
                  <label class="form-label" for="third_party_code">Third Party Code</label>
                  <input type="text" class="form-control" id="third_party_code" name="third_party_code" value="{{ $party->third_party_code }}" />
              </div>
          </div>
          <div class="row">
              <div class="col-md-3 mb-3">
                  <label class="form-label" for="party_session_comm">Party Session Comm</label>
                  <input type="number" step="0.01" class="form-control" id="party_session_comm" name="party_session_comm" value="{{ $party->party_session_comm }}" />
              </div>
              <div class="col-md-3 mb-3">
                  <label class="form-label" for="th_party_session_comm">Th Party Session Comm</label>
                  <input type="number" step="0.01" class="form-control" id="th_party_session_comm" name="th_party_session_comm" value="{{ $party->th_party_session_comm }}" />
              </div>
               <div class="col-md-3 mb-3">
                  <label class="form-label" for="party_oneday_comm">Party OneDay Comm</label>
                  <input type="number" step="0.01" class="form-control" id="party_oneday_comm" name="party_oneday_comm" value="{{ $party->party_oneday_comm }}" />
              </div>
              <div class="col-md-3 mb-3">
                  <label class="form-label" for="th_party_oneday_comm">Th Party OneDay Comm</label>
                  <input type="number" step="0.01" class="form-control" id="th_party_oneday_comm" name="th_party_oneday_comm" value="{{ $party->th_party_oneday_comm }}" />
              </div>
               <div class="col-md-3 mb-3">
                  <label class="form-label" for="party_test_comm">Party Test Comm</label>
                  <input type="number" step="0.01" class="form-control" id="party_test_comm" name="party_test_comm" value="{{ $party->party_test_comm }}" />
              </div>
              <div class="col-md-3 mb-3">
                  <label class="form-label" for="th_party_test_comm">Th Party Test Comm</label>
                  <input type="number" step="0.01" class="form-control" id="th_party_test_comm" name="th_party_test_comm" value="{{ $party->th_party_test_comm }}" />
              </div>
          </div>
          <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" id="is_view_in_general" name="is_view_in_general" value="1" {{ $party->is_view_in_general ? 'checked' : '' }}>
            <label class="form-check-label" for="is_view_in_general">View In General</label>
          </div>

          <button type="submit" class="btn btn-primary">Update</button>
          <a href="{{ route('parties.index') }}" class="btn btn-secondary">Back</a>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
