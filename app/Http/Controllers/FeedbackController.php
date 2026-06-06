<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FeedbackController extends Controller
{
    public function store(Request $request, Project $project)
    {
        $user = Auth::user();

        abort_unless(
            $user->isAdmin()
            || $user->isProjectManager()
            || ($user->isClient() && $project->client?->user_id === $user->id),
            403
        );

        $data = $request->validate([
            'message' => ['required', 'string', 'max:1000'],
        ]);

        Feedback::create([
            'project_id' => $project->id,
            'user_id' => $user->id,
            'message' => $data['message'],
        ]);

        return back()->with('success', 'Feedback berhasil disimpan.');
    }
}
