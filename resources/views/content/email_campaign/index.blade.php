@extends('layouts/layoutMaster')

@section('title', 'Email Campaigns')

@section('vendor-style')
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css') }}" />
@endsection

@section('vendor-script')
    <script src="{{ asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js') }}"></script>
@endsection

@section('page-script')
    <script>
        $(document).ready(function() {
            $('#campaigns-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route('email-campaigns.index') }}',
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'title', name: 'title' },
                    { data: 'subject', name: 'subject' },
                    { data: 'schedule_date_time', name: 'schedule_date_time' },
                    { data: 'status', name: 'status' },
                    // { data: 'created_at', name: 'created_at' },
                    { data: 'action', name: 'action', orderable: false, searchable: false }
                ],
                dom: '<"card-header flex-column flex-md-row"<"head-label text-center"><"dt-action-buttons text-end pt-3 pt-md-0"B>><"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6 d-flex justify-content-center justify-content-md-end"f>>t<"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
                displayLength: 10,
                buttons: [{
                    text: '<i class="ti ti-plus me-sm-1"></i> <span class="d-none d-sm-inline-block">Create Campaign</span>',
                    className: 'btn btn-primary',
                    action: function(e, dt, node, config) {
                        window.location.href = '{{ route('email-campaigns.create') }}';
                    }
                }]
            });
            $('div.head-label').html('<h5 class="card-title mb-0">Email Campaigns</h5>');

            // Delete Record
            $(document).on('click', '.delete-record', function() {
                var campaign_id = $(this).data('id');
                var url = $(this).data('url');
                var dtrModal = $('.dtr-bs-modal.show');

                // hide responsive modal in small screen
                if (dtrModal.length) {
                    dtrModal.modal('hide');
                }

                if (confirm('Are you sure you want to delete this campaign? This action is irreversible.')) {
                    $.ajax({
                        url: url,
                        type: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(result) {
                            $('#campaigns-table').DataTable().ajax.reload();
                            alert(result.success);
                        }
                    });
                }
            });
        });
    </script>
@endsection

@section('content')
    <div class="card">
        <div class="card-datatable table-responsive">
            <table class="datatables-campaigns table border-top" id="campaigns-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Subject</th>
                        <th>Schedule</th>
                        <th>Status</th>
                        <!-- <th>Created At</th> -->
                        <th>Actions</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
@endsection
