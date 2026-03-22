<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Jobs\SendEmailJob;
use App\Models\EmailCampaign;
use App\Models\JobTitle;
use App\Models\User;
use Illuminate\Http\Request;

class EmailCampaignController extends Controller
{
    //
    public function jobTitles()
{
    return response()->json(JobTitle::all());
}
public function users()
{
    return response()->json(User::select('id', 'name', 'email')->get());
}
   // POST /api/email-campaigns
    public function store(Request $request)
    {
        // Validation
        $validated = $request->validate([
            'job_title_id' => 'required|exists:job_titles,id',
            'subject' => 'required|string|max:255',
            'body' => 'required|string',
            'candidate_emails' => 'required|array|min:1',
            'candidate_emails.*' => 'email',
            'cc_users' => 'nullable|array',
            'cc_users.*' => 'exists:users,id',
            'attachment' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
        ]);

        // Handle file upload
        $filePath = null;
        if ($request->hasFile('attachment')) {
            $filePath = $request->file('attachment')->store('attachments', 'public');
        }

        // Create Email Campaign
        $campaign = EmailCampaign::create([
            'job_title_id' => $validated['job_title_id'],
            'subject' => $validated['subject'],
            'body' => $validated['body'],
            'attachment_path' => $filePath,
            'created_by' => auth()->id(),
        ]);

        // Remove duplicate emails
        // Original emails from user input
$originalEmails = array_map('trim', $validated['candidate_emails']); // trim to avoid accidental spaces

//  Remove duplicates
$emails = array_unique($originalEmails);

// Find duplicates that were removed
$duplicates = array_diff_assoc($originalEmails, $emails); // keeps order, shows duplicate entries
$duplicateMessage = null;
if (!empty($duplicates)) {
    $duplicateMessage = "Duplicate emails were removed: " . implode(", ", array_unique($duplicates));
}

        // Save candidate emails
        foreach ($emails as $email) {
            $campaign->candidates()->create([
                'email' => $email,
                'status' => 'pending',
            ]);
        }

        // Attach CC users
        if (!empty($validated['cc_users'])) {
            $campaign->ccUsers()->sync($validated['cc_users']);
        }

        // Dispatch Email Jobs
        $ccEmails = User::whereIn('id', $validated['cc_users'] ?? [])
            ->pluck('email')
            ->toArray();

        foreach ($emails as $email) {
            dispatch(new SendEmailJob(
                $email,
                $validated['subject'],
                $validated['body'],
                $ccEmails,
                $filePath
            ));
        }

        // Return response
        return response()->json([
            'message' => 'Emails are being sent successfully',
            'campaign_id' => $campaign->id,
             'duplicates_removed' => $duplicateMessage, // this will be null if no duplicates
        ], 201);
    }
}
