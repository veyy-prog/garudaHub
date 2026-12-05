<?php

namespace App\Http\Controllers;

use App\Models\Bid;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BidController extends Controller
{
    // Menyimpan penawaran developer
    public function store(Request $request, Project $project)
    {
        abort_unless(Auth::user()->role === 'developer', 403);

        abort_unless(
            $project->status === 'terbuka' &&
            $project->batas_lelang >= today(),
            403
        );

        $alreadyBid = Bid::where('project_id', $project->id)
            ->where('developer_id', Auth::id())
            ->exists();

        if ($alreadyBid) {
            return back()->with('error', 'Kamu sudah mengajukan penawaran untuk proyek ini.');
        }

        $validated = $request->validate([
            'harga' => ['required', 'integer', 'min:1'],
            'durasi' => ['required', 'integer', 'min:1'],
            'proposal' => ['required', 'string'],
        ]);

        Bid::create([
            'project_id' => $project->id,
            'developer_id' => Auth::id(),
            'harga' => $validated['harga'],
            'durasi' => $validated['durasi'],
            'proposal' => $validated['proposal'],
            'is_winner' => false,
        ]);

        return redirect()
            ->route('projects.show', $project)
            ->with('success', 'Penawaran berhasil diajukan.');
    }

    // Memilih developer sebagai pemenang
    public function selectWinner(Project $project, Bid $bid)
    {
        abort_unless(Auth::user()->role === 'klien', 403);

        abort_unless($project->client_id === Auth::id(), 403);

        abort_unless($project->status === 'terbuka', 403);

        abort_unless($bid->project_id === $project->id, 404);

        DB::transaction(function () use ($project, $bid) {
            $project->bids()->update([
                'is_winner' => false,
            ]);

            $bid->update([
                'is_winner' => true,
            ]);

            $project->update([
                'status' => 'ditutup',
            ]);
        });

        return redirect()
            ->route('projects.show', $project)
            ->with('success', 'Developer berhasil dipilih sebagai pemenang.');
    }

}
