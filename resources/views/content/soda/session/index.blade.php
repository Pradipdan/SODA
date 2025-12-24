@extends('layouts/contentNavbarLayout')

@section('title', 'Match Sessions')

@section('content')
<h4 class="py-3 mb-4">
  <span class="text-muted fw-light">SODA /</span> Sessions
</h4>

<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h5 class="mb-0">Match Sessions List</h5>
    <a href="{{ route('match-sessions.create') }}" class="btn btn-primary">
      <i class="ti ti-plus me-1"></i> Create New Session
    </a>
  </div>
  
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered" id="sessionsTable">
        <thead>
          <tr>
            <th>ID</th>
            <th>Nation</th>
            <th>Overs</th>
            <th>Last Modified By</th>
            <th>Last Modified On</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($sessions as $session)
          <tr>
            <td>{{ $session->id }}</td>
            <td>{{ $session->nation }}</td>
            <td>{{ $session->overs }}</td>
            <td>{{ $session->updater->name ?? 'N/A' }}</td>
            <td>{{ $session->updated_at->format('Y-m-d H:i') }}</td>
            <td>
              <div class="dropdown">
                <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                  <i class="ti ti-dots-vertical"></i>
                </button>
                <div class="dropdown-menu">
                  <a class="dropdown-item" href="{{ route('match-sessions.edit', $session->id) }}">
                    <i class="ti ti-pencil me-1"></i> Edit
                  </a>
                  <form action="{{ route('match-sessions.destroy', $session->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="dropdown-item" onclick="return confirm('Are you sure?')">
                      <i class="ti ti-trash me-1"></i> Delete
                    </button>
                  </form>
                </div>
              </div>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="6" class="text-center">No sessions found</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

@endsection

@section('page-script')
<script>
  $(document).ready(function() {
    $('#sessionsTable').DataTable({
      order: [[0, 'desc']],
      pageLength: 25
    });
  });
</script>
@endsection
