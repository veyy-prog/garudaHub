<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    // Menampilkan daftar pengguna dan proyek
    public function index()
    {
        abort_unless(Auth::user()->role === 'admin', 403);

        $users = User::orderBy('id')->get();

        $projects = Project::with('client')
            ->latest()
            ->get();

        return view('admin.index', compact('users', 'projects'));
    }
    // Mengubah role pengguna
    public function updateRole(Request $request, User $user)
    {
        abort_unless(Auth::user()->role === 'admin', 403);
        abort_if($user->id === Auth::id(), 403);

        $validated = $request->validate([
            'role' => ['required', 'in:klien,developer,admin'],
        ]);

        $user->update([
            'role' => $validated['role'],
        ]);

        return redirect()->route('admin.index')
            ->with('success', 'Role pengguna berhasil diperbarui.');
    }
    // Menghapus pengguna
    public function destroyUser(User $user)
    {
        abort_unless(Auth::user()->role === 'admin', 403);
        abort_if($user->id === Auth::id(), 403);

        $user->delete();

        return redirect()->route('admin.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }
    // Menghapus proyek
    public function destroyProject(Project $project)
    {
        abort_unless(Auth::user()->role === 'admin', 403);

        $project->delete();

        return redirect()->route('admin.index')
            ->with('success', 'Proyek berhasil dihapus.');
    }
}
