<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    // Menampilkan semua proyek
   public function index()
    {
        $user = Auth::user();

        $query = Project::with('client');

        if ($user->role === 'klien') {
            $query->where('client_id', $user->id);
        } elseif ($user->role === 'developer') {
            $query->where('status', 'terbuka')
                ->whereDate('batas_lelang', '>=', today());
        }

        $projects = $query->latest()->get();

        return view('projects.index', compact('projects'));
    }
    // Menampilkan form membuat proyek
    public function create()
    {
        abort_unless(Auth::user()->role === 'klien', 403);

        return view('projects.create');
    }

    // Menyimpan proyek baru
    public function store(Request $request)
    {
        abort_unless(Auth::user()->role === 'klien', 403);

        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:200'],
            'deskripsi' => ['required', 'string'],
            'kategori' => ['required', 'string', 'max:50'],
            'budget_min' => ['required', 'integer', 'min:0'],
            'budget_max' => ['required', 'integer', 'gte:budget_min'],
            'batas_lelang' => ['required', 'date', 'after_or_equal:today'],
        ]);

        Project::create([
            'client_id' => Auth::id(),
            'judul' => $validated['judul'],
            'deskripsi' => $validated['deskripsi'],
            'kategori' => $validated['kategori'],
            'budget_min' => $validated['budget_min'],
            'budget_max' => $validated['budget_max'],
            'batas_lelang' => $validated['batas_lelang'],
            'status' => 'terbuka',
        ]);

        return redirect()->route('projects.index')
            ->with('success', 'Proyek berhasil dibuat.');
    }
        // Menampilkan detail proyek
    public function show(Project $project)
    {
        $user = Auth::user();

        if ($user->role === 'klien') {
            abort_unless($project->client_id === $user->id, 403);
        } elseif ($user->role === 'developer') {
            abort_unless(
                $project->status === 'terbuka' &&
                $project->batas_lelang >= today(),
                403
            );
        }

        $project->load('client', 'bids.developer');

        return view('projects.show', compact('project'));
    }
}
