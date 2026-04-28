<?php

namespace App\Http\Controllers;

use App\Models\Email;
use App\Models\ArchivedEmail;

class DashboardController extends Controller
{
    public function index()
    {
        $totalEmails = Email::count();
        $totalArchived = ArchivedEmail::count();

        return view('dashboard', compact('totalEmails', 'totalArchived'));
    }
}
