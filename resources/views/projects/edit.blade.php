@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-50 py-10 px-4">
    <div class="max-w-3xl mx-auto">

        <a href="{{ route('projects.index') }}"
           class="text-sm text-blue-700 hover:underline">
            ← Kembali ke daftar proyek
        </a>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 md:p-8 mt-5">

            <h1 class="text-2xl font-bold text-slate-900">
                Edit Proyek
            </h1>

            <p class="text-sm text-slate-500 mt-2 mb-7">
                Perbarui informasi proyek yang sudah dibuat.
            </p>

            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 rounded-lg p-4 mb-6">
                    <ul class="list-disc pl-5 text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('projects.update', $project) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-5">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Judul Proyek
                    </label>
                    <input
                        type="text"
                        name="judul"
                        value="{{ old('judul', $project->judul) }}"
                        required
                        class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >
                </div>

                <div class="mb-5">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Kategori
                    </label>
                    <input
                        type="text"
                        name="kategori"
                        value="{{ old('kategori', $project->kategori) }}"
                        required
                        class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >
                </div>

                <div class="mb-5">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Deskripsi Proyek
                    </label>
                    <textarea
                        name="deskripsi"
                        rows="5"
                        required
                        class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >{{ old('deskripsi', $project->deskripsi) }}</textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            Budget Minimum
                        </label>
                        <input
                            type="number"
                            name="budget_min"
                            value="{{ old('budget_min', $project->budget_min) }}"
                            min="1"
                            required
                            class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        >
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            Budget Maksimum
                        </label>
                        <input
                            type="number"
                            name="budget_max"
                            value="{{ old('budget_max', $project->budget_max) }}"
                            min="1"
                            required
                            class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        >
                    </div>
                </div>

                <div class="mb-7">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Batas Lelang
                    </label>
                    <input
                        type="date"
                        name="batas_lelang"
                        value="{{ old('batas_lelang', $project->batas_lelang) }}"
                        required
                        class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >
                </div>

                <div class="flex justify-end gap-3">
                    <a
                        href="{{ route('projects.show', $project) }}"
                        class="px-5 py-3 rounded-lg border border-slate-300 text-slate-700 font-semibold hover:bg-slate-50"
                    >
                        Batal
                    </a>

                    <button
                        type="submit"
                        class="px-5 py-3 rounded-lg bg-blue-700 text-white font-semibold hover:bg-blue-800"
                    >
                        Simpan Perubahan
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection
