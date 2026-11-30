<?php

namespace App\Http\Controllers;

use App\Mail\Email;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class EmailController extends Controller
{
    public function index()
    {
        if (!Auth::user()->hasRole('Superadmin')) {
            return redirect('/home');
        }

        return view('emails.send_email_to_user_index');
    }

    public function sendEmail(Request $request)
    {
        if (!Auth::user()->hasRole('Superadmin')) {
            return redirect('/home');
        }

        $request->validate([
            'subject' => ['required', 'string'],
            'content' => ['nullable', 'string'],
            'email' => ['required', 'email', 'exists:users,email'],
            'cc' => ['nullable', 'array'],
            'cc.*' => ['email', 'exists:users,email'],
            'files' => ['nullable', 'array'],
            'files.*' => ['file', 'max:10240', 'mimes:jpg,jpeg,png,gif,pdf,mp4,docx,xlsx']
        ]);

        $emailSubject = $request->get('subject');
        $content = $request->get('content') ?? '';
        $email = $request->get('email');
        $cc = $request->get('cc') ?? [];
        $files = $request->file('files', []);

        $emailAttachments = [];
        foreach ($files as $file) {
            $filename = Str::random(40) . '.' . $file->extension();
            $mime = $file->getMimeType();
            $path = 'email_attachments/' . $filename;
            $file->move(public_path('email_attachments'), $filename);
            $emailAttachments[] = [
                'name' => $file->getClientOriginalName(),
                'mime' => $mime,
                'path' => $path
            ];
        }

        Mail::to($email)->send(new Email($emailSubject, $content, $cc, $emailAttachments));

        return view('emails.email_template', compact('emailSubject', 'content', 'emailAttachments'));
    }

    public function searchUsers(Request $request)
    {
        if (!Auth::user()->hasRole('Superadmin')) {
            return collect([]);
        }

        return User::select('id', 'name', 'email')
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('donation_streak_new')
                    ->whereColumn('donation_streak_new.user_id', 'users.id');
            })
            ->when($request->filled('q'), function ($query) use ($request) {
                $query->where('name', 'LIKE', '%' . $request->q . '%');
            })
            ->orderBy('name')
            ->simplePaginate(20);
    }
}
