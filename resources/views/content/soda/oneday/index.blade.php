@extends('layouts/contentNavbarLayout')

@section('title', 'OneDay Matches')

@section('content')
<h4 class="py-3 mb-4">
  <span class="text-muted fw-light">SODA /</span> OneDay Matches
</h4>

<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h5 class="mb-0">OneDay Matches List</h5>
    <a href="{{ route('oneday-matches.create') }}" class="btn btn-primary">
      <i class="ti ti-plus me-1"></i> Create New Match
    </a>
  </div>
  
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered" id="onedayMatchesTable">
        <thead>
          <tr>
            <th>ID</th>
            <th>Nation A</th>
            <th>Nation B</th>
            <th>Match Date</th>
            <th>Winner</th>
            <th>Last Modified By</th>
            <th>Last Modified On</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($matches as $match)
          <tr>
            <td>{{ $match->id }}</td>
            <td>{{ $match->nation_a }}</td>
            <td>{{ $match->nation_b }}</td>
            <td>{{ $match->match_date ? $match->match_date->format('Y-m-d') : 'N/A' }}</td>
            <td>{{ $match->winner ?? 'TBD' }}</td>
            <td>{{ $match->updater->name ?? 'N/A' }}</td>
            <td>{{ $match->updated_at->format('Y-m-d H:i') }}</td>
            <td>
              <div class="dropdown">
                <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                  <i class="ti ti-dots-vertical"></i>
                </button>
                <div class="dropdown-menu">
                  <a class="dropdown-item" href="{{ route('oneday-matches.edit', $match->id) }}">
                    <i class="ti ti-pencil me-1"></i> Edit
                  </a>
                  <form action="{{ route('oneday-matches.destroy', $match->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="dropdown-item" onclick="return confirm('Are you sure you want to delete this match?')">
                      <i class="ti ti-trash me-1"></i> Delete
                    </button>
                  </form>
                </div>
              </div>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="8" class="text-center">No matches found</td>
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
    $('#onedayMatchesTable').DataTable({
      order: [[0, 'desc']],
      pageLength: 25
    });
  });
</script>
@endsection
