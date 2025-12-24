@extends('layouts/layoutMaster')

@section('title', 'Edit Campaign')

@section('vendor-style')
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/quill/katex.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/quill/editor.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/flatpickr/flatpickr.css') }}" />
@endsection

@section('vendor-script')
    <script src="{{ asset('assets/vendor/libs/quill/katex.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/quill/quill.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/flatpickr/flatpickr.js') }}"></script>
@endsection

@section('page-script')
    <script>
        $(document).ready(function() {
            var quill = new Quill('#snow-editor', {
                theme: 'snow',
                modules: {
                    toolbar: [
                        [{ 'font': [] }, { 'size': [] }],
                        [ 'bold', 'italic', 'underline', 'strike' ],
                        [{ 'color': [] }, { 'background': [] }],
                        [{ 'script': 'super' }, { 'script': 'sub' }],
                        [{ 'header': '1' }, { 'header': '2' }, 'blockquote', 'code-block' ],
                        [{ 'list': 'ordered' }, { 'list': 'bullet'}, { 'indent': '-1' }, { 'indent': '+1' }],
                        [ 'direction', { 'align': [] }],
                        [ 'link', 'image', 'video', 'formula' ],
                        [ 'clean' ]
                    ]
                }
            });

            // Load existing content
            var existingContent = `{!! addslashes($emailCampaign->body) !!}`;
            quill.clipboard.dangerouslyPasteHTML(existingContent);

            $('#campaign-form').on('submit', function() {
                var html = quill.root.innerHTML;
                $('#body-input').val(html);
            });

            $('#schedule_date_time').flatpickr({
                enableTime: true,
                dateFormat: "Y-m-d H:i",
                minDate: "today",
                defaultDate: "{{ $emailCampaign->schedule_date_time }}"
            });
        });
    </script>
@endsection

@section('content')
    <div class="card">
        <div class="card-header">
            <h4 class="card-title mb-0">Edit Email Campaign</h4>
            <div class="alert alert-warning mt-2 mb-0">
                <i class="ti ti-alert-triangle me-1"></i> Warning: Updating this campaign will delete all previously generated emails and regenerate them based on the new content.
            </div>
        </div>
        <div class="card-body">
            <form id="campaign-form" action="{{ route('email-campaigns.update', $emailCampaign->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label">Campaign Title</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $emailCampaign->title) }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email Subject</label>
                    <input type="text" name="subject" class="form-control" value="{{ old('subject', $emailCampaign->subject) }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Schedule Date & Time</label>
                    <input type="text" id="schedule_date_time" name="schedule_date_time" class="form-control" required placeholder="YYYY-MM-DD HH:MM">
                </div>
                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="active" {{ old('status', $emailCampaign->status) == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status', $emailCampaign->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        <option value="completed" {{ old('status', $emailCampaign->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email Body</label>
                    <p class="text-muted small">Available placeholders: <code>{customer_name}</code>, <code>{customer_email}</code>, <code>{Customer_compony}</code></p>
                    <div id="snow-editor" style="height: 300px;"></div>
                    <input type="hidden" name="body" id="body-input">
                </div>
                <button type="submit" class="btn btn-primary">Update Campaign</button>
                <a href="{{ route('email-campaigns.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
@endsection
