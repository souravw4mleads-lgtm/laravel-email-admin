@extends('layouts.app')

@section('content')
<div class="row g-4">
    <div class="col-md-4">
        <a href="{{ route('email-list') }}" class="card-dashboard">
            <h3>Email List</h3>
            <p>Manage your email list</p>
        </a>
    </div>
    <div class="col-md-4">
        <div class="card-dashboard">
            <h3 style="font-size: 20px; text-align: center;">Email Count</h3>
            <p style="text-align: center; font-size: 16px; color: #333; margin-top: 16px;">
                Total Emails: <strong>{{ number_format($totalEmails) }}</strong>
            </p>
        </div>
    </div>
    <div class="col-md-4">
        <a href="{{ route('archived-emails') }}" class="card-dashboard">
            <h3>Archived Emails</h3>
            <p>Manage archived email records</p>
        </a>
    </div>
</div>
@endsection
