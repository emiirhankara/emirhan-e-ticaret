<?php

namespace App\Http\Controllers\Dene;

use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use App\Models\Message;
use Illuminate\Http\Request;

class DeneController extends Controller
{
    public function iletfonksiyon()
    {
        return view('iletisim');
    }

    public function storeMessage(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string'],
        ]);

        Message::create([
            'name' => $request->name,
            'email' => $request->email,
            'subject' => $request->subject,
            'message' => $request->message,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Mesajınız başarıyla iletildi. Teşekkür ederiz!',
            ]);
        }

        return redirect()->back()->with('success', 'Mesajınız başarıyla iletildi. Teşekkür ederiz!');
    }

    public function showApplicationForm()
    {
        return view('application');
    }

    public function submitApplication(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'address' => ['required', 'string', 'max:500'],
            'message' => ['nullable', 'string'],
            'cv' => ['required', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
        ]);

        $cv = $request->file('cv');
        $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9_\-\.]/', '_', $request->name) . '.' . $cv->getClientOriginalExtension();
        $destinationPath = public_path('uploads/cv');
        if (!\Illuminate\Support\Facades\File::isDirectory($destinationPath)) {
            \Illuminate\Support\Facades\File::makeDirectory($destinationPath, 0777, true, true);
        }
        $cv->move($destinationPath, $filename);

        JobApplication::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'message' => $request->message,
            'cv_path' => 'uploads/cv/' . $filename,
        ]);

        return redirect()->route('application.show')->with('success', 'Başvurunuz alındı. En kısa zamanda sizinle iletişime geçeceğiz.');
    }
}
