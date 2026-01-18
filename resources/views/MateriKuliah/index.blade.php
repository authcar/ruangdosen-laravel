@extends('layouts.app')

@section('content')
<style>
    .materi-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 24px;
    }

    .page-header {
        margin-bottom: 32px;
    }

    .page-title {
        font-size: 32px;
        font-weight: 700;
        color: #0F2854;
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 8px;
    }

    .page-subtitle {
        color: #64748b;
        font-size: 15px;
        margin: 0;
    }

    .content-grid {
        display: grid;
        grid-template-columns: 2fr 3fr;
        gap: 24px;
    }

    .form-card,
    .list-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        overflow: hidden;
    }

    .card-header {
        background: linear-gradient(135deg, #0F2854 0%, #1C4D8D 100%);
        color: white;
        padding: 20px 24px;
        font-weight: 700;
        font-size: 18px;
        position: relative;
    }

    .card-header::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, #4988C4 0%, #BDE8F5 100%);
    }
    body { font-family: 'Lexend Deca', ui-sans-serif; }

    .card-body {
        padding: 28px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-label {
        display: block;
        color: #0F2854;
        font-weight: 600;
        margin-bottom: 8px;
        font-size: 14px;
    }

    .form-input,
    .form-textarea,
    .form-file {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid #e5e7eb;
        border-radius: 10px;
        font-size: 15px;
        transition: all 0.3s ease;
        background-color: #fafafa;
        font-family: inherit;
    }

    .form-input:focus,
    .form-textarea:focus,
    .form-file:focus {
        outline: none;
        border-color: #4988C4;
        background-color: white;
        box-shadow: 0 0 0 3px rgba(73, 136, 196, 0.1);
    }

    .form-textarea {
        resize: vertical;
        min-height: 90px;
    }

    .form-hint {
        display: block;
        margin-top: 6px;
        font-size: 13px;
        color: #64748b;
    }

    .btn-upload {
        width: 100%;
        padding: 14px;
        background: linear-gradient(135deg, #1C4D8D 0%, #4988C4 100%);
        color: white;
        border: none;
        border-radius: 10px;
        font-size: 16px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
        margin-top: 8px;
    }

    .btn-upload:hover {
        background: linear-gradient(135deg, #0F2854 0%, #1C4D8D 100%);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(28, 77, 141, 0.3);
    }

    .materi-table {
        width: 100%;
        border-collapse: collapse;
    }

    .materi-table thead {
        background: #f8fafc;
        border-bottom: 2px solid #e5e7eb;
    }

    .materi-table th {
        padding: 16px 20px;
        text-align: left;
        font-size: 13px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #0F2854;
    }

    .materi-table tbody tr {
        border-bottom: 1px solid #f1f5f9;
        transition: all 0.2s ease;
    }

    .materi-table tbody tr:hover {
        background: linear-gradient(135deg, #BDE8F505 0%, #4988C410 100%);
    }

    .materi-table tbody tr:last-child {
        border-bottom: none;
    }

    .materi-table td {
        padding: 18px 20px;
        font-size: 15px;
        color: #334155;
    }

    .cell-number {
        font-weight: 700;
        color: #64748b;
        width: 60px;
    }

    .cell-matkul {
        font-weight: 600;
        color: #0F2854;
    }

    .cell-title {
        color: #1e293b;
    }

    .action-buttons {
        display: flex;
        gap: 8px;
    }

    .btn-view {
        background: linear-gradient(135deg, #4988C4 0%, #BDE8F5 100%);
        color: white;
        padding: 7px 16px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        font-size: 13px;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
    }

    .btn-view:hover {
        background: linear-gradient(135deg, #1C4D8D 0%, #4988C4 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(73, 136, 196, 0.3);
    }

    .btn-delete {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: white;
        padding: 7px 16px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 13px;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
    }

    .btn-delete:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
    }

    .empty-state {
        padding: 60px 24px;
        text-align: center;
    }

    .empty-state::before {
        content: '📚';
        display: block;
        font-size: 64px;
        margin-bottom: 16px;
        opacity: 0.3;
    }

    .empty-state-text {
        color: #94a3b8;
        font-size: 16px;
        font-weight: 500;
    }

    @media (max-width: 1024px) {
        .content-grid {
            grid-template-columns: 1fr;
        }

        .form-card {
            order: 1;
        }

        .list-card {
            order: 2;
        }
    }

    @media (max-width: 768px) {
        .materi-container {
            padding: 16px;
        }

        .page-title {
            font-size: 24px;
        }

        .card-body {
            padding: 20px;
        }

        .materi-table {
            font-size: 13px;
        }

        .materi-table th,
        .materi-table td {
            padding: 12px 10px;
        }

        .action-buttons {
            flex-direction: column;
        }

        .btn-view,
        .btn-delete {
            width: 100%;
            text-align: center;
        }
    }

    /* File upload styling */
    .form-file {
        cursor: pointer;
    }

    .form-file::file-selector-button {
        padding: 8px 16px;
        margin-right: 12px;
        background: linear-gradient(135deg, #4988C415 0%, #4988C425 100%);
        color: #1C4D8D;
        border: 1px solid #4988C4;
        border-radius: 6px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .form-file::file-selector-button:hover {
        background: linear-gradient(135deg, #4988C425 0%, #4988C435 100%);
    }
</style>

<div class="materi-container">
    <!-- Header -->
    <div class="page-header">
        <h1 class="page-title">📚 Materi Kuliah</h1>
        <p class="page-subtitle">
            Kelola dan upload materi perkuliahan untuk mahasiswa Anda
        </p>
    </div>

    <div class="content-grid">
        <!-- Form Upload Materi -->
        <div class="form-card">
            <div class="card-header">
                Tambah Materi
            </div>
            <div class="card-body">
                <form action="{{ route('materi.store') }}"
                    method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">ID Kelas</label>
                        <input type="text" name="kelas_id" class="form-input" placeholder="Contoh: 2" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Judul Materi</label>
                        <input type="text" name="judul" class="form-input" placeholder="Pertemuan 1 - Pengantar" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" class="form-textarea" placeholder="Deskripsi singkat materi" required></textarea >
                    </div>

                    <div class="form-group">
                        <label class="form-label">Link Materi</label>
                            <input type="url"
                                name="link_materi"
                                class="form-input"
                                placeholder="https://drive.google.com/..."
                            >
                            <small class="form-hint">
                                Bisa link Google Drive, PDF, YouTube, dll
                            </small>
                    </div>

                    <button type="submit" class="btn-upload">
                        📤 Upload Materi
                    </button>
                </form>
            </div>
        </div>

        <!-- List Materi -->
        <div class="list-card">
            <div class="card-header">
                Daftar Materi Kuliah
            </div>
            <div class="card-body" style="padding: 0;">
                <table class="materi-table">
                    <thead>
                        <tr>
                            <th class="cell-number">No</th>
                            <th>ID Kelas</th>
                            <th>Judul</th>
                            <th>Deskripsi</th>
                            <th>Link</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($materi as $index => $m)
                        <tr>
                            <td class="cell-number">
                                {{ $loop->iteration }}
                            </td>
                            <td class="cell-kelas-id">{{ $m->kelas_id }}</td>
                            <td class="cell-matkul">{{ $m->judul }}</td>
                            <td class="cell-title">{{ $m->deskripsi }}</td>
                            <td class="cell-filepath">{{ $m->file_path }}</td>
                            
            
                        </tr>
                       @empty
                            <tr>
                                <td colspan="6">
                                    <div class="empty-state">
                                        <div class="empty-state-text">Belum ada data mahasiswa</div>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                        <!-- End Dummy -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection