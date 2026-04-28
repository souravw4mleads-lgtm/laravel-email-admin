<?php

namespace App\Http\Controllers;

use App\Models\Email;
use App\Models\ArchivedEmail;
use Illuminate\Http\Request;

class EmailListController extends Controller
{
    public function index(Request $request)
    {
        $query = Email::query();

        if ($request->filled('has_email') && $request->has_email !== 'all') {
            $query->where('has_email', $request->has_email === 'yes');
        }

        if ($request->filled('has_reddit') && $request->has_reddit !== 'all') {
            $query->where('has_reddit', $request->has_reddit === 'yes');
        }

        $emails = $query->orderBy('id')->paginate(50);

        return view('email-list', compact('emails'));
    }

    public function archive(Request $request, Email $email)
    {
        ArchivedEmail::create([
            'email' => $email->email,
            'has_email' => $email->has_email,
            'has_reddit' => $email->has_reddit,
            'archived_at' => now(),
        ]);

        $email->delete();

        return back()->with('success', 'Email archived successfully.');
    }

    public function archiveSelected(Request $request)
    {
        $request->validate(['ids' => 'required|array', 'ids.*' => 'integer']);

        $emails = Email::whereIn('id', $request->ids)->get();

        foreach ($emails as $email) {
            ArchivedEmail::create([
                'email' => $email->email,
                'has_email' => $email->has_email,
                'has_reddit' => $email->has_reddit,
                'archived_at' => now(),
            ]);
            $email->delete();
        }

        return back()->with('success', count($emails) . ' email(s) archived.');
    }

    public function copySelected(Request $request)
    {
        $request->validate(['ids' => 'required|array', 'ids.*' => 'integer']);

        $emails = Email::whereIn('id', $request->ids)->pluck('email');

        return response()->json(['emails' => $emails]);
    }

    public function archiveCsv(Request $request)
    {
        $request->validate(['csv_file' => 'required|file|mimes:csv,txt']);

        $file = $request->file('csv_file');
        $content = file_get_contents($file->getRealPath());
        $lines = array_filter(array_map('trim', explode("\n", $content)));

        $archivedCount = 0;

        foreach ($lines as $line) {
            $emailAddress = trim($line, ',');
            if (empty($emailAddress)) continue;

            $email = Email::where('email', $emailAddress)->first();
            if ($email) {
                ArchivedEmail::create([
                    'email' => $email->email,
                    'has_email' => $email->has_email,
                    'has_reddit' => $email->has_reddit,
                    'archived_at' => now(),
                ]);
                $email->delete();
                $archivedCount++;
            }
        }

        return back()->with('success', $archivedCount . ' email(s) archived from CSV.');
    }
}
