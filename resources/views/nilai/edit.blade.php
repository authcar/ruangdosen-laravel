@extends('layouts.app')

@section('title', 'Edit Nilai')

@section('content')
<div class="max-w-3xl mx-auto bg-white rounded-xl shadow p-6">
    
    <h1 class="text-2xl font-bold text-slate-800 mb-6">
        ✏️ Edit Nilai Mahasiswa
    </h1>

    {{-- Error Validation --}}
    @if ($errors->any())
        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('nilai.update', $nilai->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        {{-- Nama Mahasiswa --}}
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">
                Nama Mahasiswa
            </label>
            <input type="text"
                   value="{{ $nilai->mahasiswa->nama ?? '-' }}"
                   class="w-full px-4 py-2 border rounded-lg bg-slate-100"
                   readonly>
            <input type="hidden" name="mahasiswa_id" value="{{ $nilai->mahasiswa_id }}">
        </div>

        {{-- Mata Kuliah --}}
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">
                Mata Kuliah
            </label>
            <input type="text"
                   value="{{ $nilai->kelas->mataKuliah->nama ?? 'N/A' }}"
                   class="w-full px-4 py-2 border rounded-lg bg-slate-100"
                   readonly>
            <input type="hidden" name="kelas_id" value="{{ $nilai->kelas_id }}">
        </div>

        {{-- Nilai Tugas --}}
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">
                Nilai Tugas
            </label>
            <input type="number"
                   name="nilai_tugas"
                   value="{{ old('nilai_tugas', $nilai->nilai_tugas) }}"
                   class="w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-200"
                   required>
        </div>

        {{-- Nilai UTS --}}
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">
                Nilai UTS
            </label>
            <input type="number"
                   name="nilai_uts"
                   value="{{ old('nilai_uts', $nilai->nilai_uts) }}"
                   class="w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-200"
                   required>
        </div>

        {{-- Nilai UAS --}}
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">
                Nilai UAS
            </label>
            <input type="number"
                   name="nilai_uas"
                   value="{{ old('nilai_uas', $nilai->nilai_uas) }}"
                   class="w-full px-4 py-2 border rounded-lg focus:ring focus:ring-blue-200"
                   required>
        </div>

        {{-- Tombol --}}
        <div class="flex justify-end gap-3 pt-4">
            <a href="{{ route('nilai.index') }}"
               class="px-5 py-2 rounded-lg bg-slate-200 text-slate-700 hover:bg-slate-300">
                Batal
            </a>

            <button type="submit"
                    class="px-5 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
