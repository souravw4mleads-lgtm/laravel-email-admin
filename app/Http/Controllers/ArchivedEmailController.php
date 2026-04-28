<?php

namespace App\Http\Controllers;

use App\Models\ArchivedEmail;
use App\Models\Email;
use Illuminate\Http\Request;

class ArchivedEmailController extends Controller
{
    public function index(Request $request)
    {
        $query = ArchivedEmail::query();

        if ($request->filled('has_email') && $request->has_email !== 'all') {
            $query->where('has_email', $request->has_email === 'yes');
        }

        if ($request->filled('has_reddit') && $request->has_reddit !== 'all') {
            $query->where('has_reddit', $request->has_reddit === 'yes');
        }

        $archivedEmails = $query->orderBy('id')->paginate(50);

        return view('archived-emails', compact('archivedEmails'));
    }

    public function restore(ArchivedEmail $archivedEmail)
    {
        Email::create([
            'email' => $archivedEmail->email,
            'has_email' => $archivedEmail->has_email,
            'has_reddit' => $archivedEmail->has_reddit,
        ]);

        $archivedEmail->delete();

        return back()->with('success', 'Email restored successfully.');
    }

    public function delete(ArchivedEmail $archivedEmail)
    {
        $archivedEmail->delete();

        return back()->with('success', 'Archived email deleted permanently.');
    }
}
