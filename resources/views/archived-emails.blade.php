@extends('layouts.app')

@section('content')
<div class="filter-section">
    <div>
        <label>Has Email:</label>
        <select id="filterHasEmail" onchange="applyFilters()">
            <option value="all" {{ request('has_email', 'all') == 'all' ? 'selected' : '' }}>All</option>
            <option value="yes" {{ request('has_email') == 'yes' ? 'selected' : '' }}>Yes</option>
            <option value="no" {{ request('has_email') == 'no' ? 'selected' : '' }}>No</option>
        </select>
    </div>
    <div>
        <label>Has Reddit:</label>
        <select id="filterHasReddit" onchange="applyFilters()">
            <option value="all" {{ request('has_reddit', 'all') == 'all' ? 'selected' : '' }}>All</option>
            <option value="yes" {{ request('has_reddit') == 'yes' ? 'selected' : '' }}>Yes</option>
            <option value="no" {{ request('has_reddit') == 'no' ? 'selected' : '' }}>No</option>
        </select>
    </div>
</div>

<div class="table-container">
    <table class="table table-hover mb-0">
        <thead>
            <tr>
                <th>ID</th>
                <th>EMAIL</th>
                <th>HAS EMAIL</th>
                <th>HAS REDDIT</th>
                <th>ARCHIVED AT</th>
                <th>ACTION</th>
            </tr>
        </thead>
        <tbody>
            @forelse($archivedEmails as $archived)
            <tr>
                <td>{{ $archived->id }}</td>
                <td>{{ $archived->email }}</td>
                <td>
                    @if($archived->has_email)
                        <span class="badge-yes">Yes</span>
                    @else
                        <span class="badge-no">No</span>
                    @endif
                </td>
                <td>
                    @if($archived->has_reddit)
                        <span class="badge-yes">Yes</span>
                    @else
                        <span class="badge-no">No</span>
                    @endif
                </td>
                <td>{{ $archived->archived_at->format('Y-m-d H:i') }}</td>
                <td>
                    <form action="{{ route('archived.restore', $archived) }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-success">Restore</button>
                    </form>
                    <form action="{{ route('archived.delete', $archived) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete permanently?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center py-4">No archived emails found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3">
    {{ $archivedEmails->appends(request()->query())->links() }}
</div>

@push('scripts')
<script>
    function applyFilters() {
        const hasEmail = document.getElementById('filterHasEmail').value;
        const hasReddit = document.getElementById('filterHasReddit').value;
        let url = '{{ route("archived-emails") }}?';
        if (hasEmail !== 'all') url += 'has_email=' + hasEmail + '&';
        if (hasReddit !== 'all') url += 'has_reddit=' + hasReddit + '&';
        window.location.href = url.replace(/&$/, '');
    }
</script>
@endpush
@endsection
