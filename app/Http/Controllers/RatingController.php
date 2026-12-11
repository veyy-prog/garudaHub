<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Rating;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RatingController extends Controller
{
    public function store(Request $request, Project $project)
    {
        $user = Auth::user();

        abort_unless(
            $user->role === 'klien' &&
            $project->client_id == $user->id,
            403
        );

        abort_unless($project->status === 'ditutup', 403);

        $winner = $project->bids()
            ->where('is_winner', true)
            ->first();

        abort_unless($winner, 403);

        abort_if($project->rating()->exists(), 403);

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'komentar' => ['nullable', 'string', 'max:1000'],
        ]);

        Rating::create([
            'project_id' => $project->id,
            'client_id' => $user->id,
            'developer_id' => $winner->developer_id,
            'rating' => $validated['rating'],
            'komentar' => $validated['komentar'] ?? null,
        ]);

        return redirect()
            ->route('projects.show', $project)
            ->with('success', 'Rating berhasil diberikan.');
    }
}
