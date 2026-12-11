<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactSubmission;
use Illuminate\Http\Request;
class ContactSubmissionController extends Controller
{
    public function index(Request $request)
{
    $type = $request->route()->getName();

    $query = ContactSubmission::latest();

    if ($type === 'backend.cab-submissions.index') {
        $query->where('source', 'cab');
        $pageTitle = 'Cab Form Submissions';
    } elseif ($type === 'backend.ferry-submissions.index') {
        $query->where('source', 'ferry');
        $pageTitle = 'Ferry Form Submissions';
    } else {
        $query->where(function ($q) {
            $q->whereNull('source')
              ->orWhereNotIn('source', ['cab', 'ferry']);
        });
        $pageTitle = 'Contact Form Submissions';
    }

    $submissions = $query->get();
    return view('backend.pages.contact-submissions', compact('submissions', 'pageTitle'));
}

    public function show(ContactSubmission $submission)
    {
        if (!$submission->is_read) {
            $submission->update(['is_read' => true]);
        }

        return response()->json([
            'id'         => $submission->id,
            'name'       => $submission->name,
            'email'      => $submission->email,
            'phone'      => $submission->phone,
            'subject'    => $submission->subject,
            'message'    => $submission->message,
            'source'     => $submission->source,
            'created_at' => $submission->created_at->format('d M Y, h:i A'),
        ]);
    }

   public function destroy(ContactSubmission $submission)
{
    $source = $submission->source;
    $submission->delete();

    $route = match ($source) {
        'cab'   => 'backend.cab-submissions.index',
        'ferry' => 'backend.ferry-submissions.index',
        default => 'backend.contact-submissions.index',
    };

    return redirect()->route($route)->with('success', 'Message deleted.');
}
}
