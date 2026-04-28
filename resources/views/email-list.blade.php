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

<div class="action-buttons">
    <button class="btn-archive-selected" onclick="archiveSelected()">Archive Selected</button>
    <button class="btn-copy-selected" onclick="copySelected()">Copy Selected</button>

    <form action="{{ route('email.archive-csv') }}" method="POST" enctype="multipart/form-data" style="display: flex; align-items: center; gap: 8px;">
        @csrf
        <span style="font-size: 14px;">CSV File</span>
        <input type="file" name="csv_file" accept=".csv,.txt">
        <button type="submit" class="btn-archive-csv">Archive CSV</button>
    </form>
</div>

<div class="table-container">
    <table class="table table-hover mb-0">
        <thead>
            <tr>
                <th width="40"><input type="checkbox" id="selectAll" onchange="toggleSelectAll()"></th>
                <th>ID</th>
                <th>EMAIL</th>
                <th>HAS EMAIL</th>
                <th>HAS REDDIT</th>
                <th>ACTION</th>
            </tr>
        </thead>
        <tbody>
            @forelse($emails as $email)
            <tr>
                <td><input type="checkbox" class="email-checkbox" value="{{ $email->id }}"></td>
                <td>{{ $email->id }}</td>
                <td>{{ $email->email }}</td>
                <td>
                    @if($email->has_email)
                        <span class="badge-yes">Yes</span>
                    @else
                        <span class="badge-no">No</span>
                    @endif
                </td>
                <td>
                    @if($email->has_reddit)
                        <span class="badge-yes">Yes</span>
                    @else
                        <span class="badge-no">No</span>
                    @endif
                </td>
                <td>
                    <form action="{{ route('email.archive', $email) }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn-archive">Archive</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center py-4">No emails found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3">
    {{ $emails->appends(request()->query())->links() }}
</div>

@push('scripts')
<script>
    function applyFilters() {
        const hasEmail = document.getElementById('filterHasEmail').value;
        const hasReddit = document.getElementById('filterHasReddit').value;
        let url = '{{ route("email-list") }}?';
        if (hasEmail !== 'all') url += 'has_email=' + hasEmail + '&';
        if (hasReddit !== 'all') url += 'has_reddit=' + hasReddit + '&';
        window.location.href = url.replace(/&$/, '');
    }

    function toggleSelectAll() {
        const checked = document.getElementById('selectAll').checked;
        document.querySelectorAll('.email-checkbox').forEach(cb => cb.checked = checked);
    }

    function getSelectedIds() {
        return Array.from(document.querySelectorAll('.email-checkbox:checked')).map(cb => cb.value);
    }

    function archiveSelected() {
        const ids = getSelectedIds();
        if (ids.length === 0) {
            alert('Please select at least one email.');
            return;
        }
        if (!confirm('Archive ' + ids.length + ' selected email(s)?')) return;

        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route("email.archive-selected") }}';

        const csrf = document.createElement('input');
        csrf.type = 'hidden';
        csrf.name = '_token';
        csrf.value = '{{ csrf_token() }}';
        form.appendChild(csrf);

        ids.forEach(id => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'ids[]';
            input.value = id;
            form.appendChild(input);
        });

        document.body.appendChild(form);
        form.submit();
    }

    function copySelected() {
        const ids = getSelectedIds();
        if (ids.length === 0) {
            alert('Please select at least one email.');
            return;
        }

        fetch('{{ route("email.copy-selected") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ ids: ids })
        })
        .then(response => response.json())
        .then(data => {
            const emailText = data.emails.join('\n');
            navigator.clipboard.writeText(emailText).then(() => {
                alert('Copied ' + data.emails.length + ' email(s) to clipboard!');
            }).catch(() => {
                const textarea = document.createElement('textarea');
                textarea.value = emailText;
                document.body.appendChild(textarea);
                textarea.select();
                document.execCommand('copy');
                document.body.removeChild(textarea);
                alert('Copied ' + data.emails.length + ' email(s) to clipboard!');
            });
        });
    }
</script>
@endpush
@endsection
