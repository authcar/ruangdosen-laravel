@extends('layouts.app')

@section('content')
<style>
    .nilai-container {
        max-width: 1600px;
        margin: 0 auto;
        padding: 24px;
    }

    body { font-family: 'Lexend Deca', ui-sans-serif; }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 32px;
        flex-wrap: wrap;
        gap: 16px;
    }

    .page-title {
        font-size: 32px;
        font-weight: 700;
        color: #0F2854;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .btn-add {
        background: linear-gradient(135deg, #1C4D8D 0%, #4988C4 100%);
        color: white;
        padding: 12px 24px;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
        box-shadow: 0 4px 12px rgba(28, 77, 141, 0.2);
        display: inline-block;
    }

    .btn-add:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(28, 77, 141, 0.3);
    }

    .alert-success {
        background: linear-gradient(135deg, #10b98115 0%, #10b98125 100%);
        border-left: 4px solid #10b981;
        color: #065f46;
        padding: 16px 20px;
        border-radius: 10px;
        margin-bottom: 24px;
        font-weight: 500;
    }

    .table-wrapper {
        background: white;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        overflow: hidden;
    }

    .table-scroll {
        overflow-x: auto;
    }

    .nilai-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 1400px;
    }

    .nilai-table thead {
        background: linear-gradient(135deg, #0F2854 0%, #1C4D8D 100%);
        position: relative;
    }

    .nilai-table thead::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, #4988C4 0%, #BDE8F5 100%);
    }

    .nilai-table th {
        padding: 18px 16px;
        text-align: left;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: white;
        white-space: nowrap;
    }

    .nilai-table th.text-center {
        text-align: center;
    }

    .nilai-table tbody tr {
        border-bottom: 1px solid #f1f5f9;
        transition: all 0.2s ease;
    }

    .nilai-table tbody tr:hover {
        background: linear-gradient(135deg, #BDE8F505 0%, #4988C410 100%);
        transform: scale(1.002);
    }

    .nilai-table tbody tr:last-child {
        border-bottom: none;
    }

    .nilai-table td {
        padding: 18px 16px;
        font-size: 14px;
        color: #334155;
    }

    .nilai-table td.text-center {
        text-align: center;
    }

    .cell-number {
        font-weight: 600;
        color: #64748b;
    }

    .cell-nim {
        font-weight: 700;
        color: #0F2854;
        font-family: 'Courier New', monospace;
    }

    .cell-name {
        font-weight: 600;
        color: #1e293b;
    }

    .cell-matkul {
        color: #334155;
        font-weight: 500;
    }

    .cell-score {
        font-weight: 600;
        color: #475569;
    }

    .cell-final {
        font-weight: 700;
        color: #0F2854;
        font-size: 15px;
    }

    .badge {
        padding: 6px 14px;
        border-radius: 20px;
        font-weight: 700;
        font-size: 12px;
        display: inline-block;
        border: 1px solid;
    }

    .badge-grade-a {
        background: linear-gradient(135deg, #10b98115 0%, #10b98125 100%);
        color: #047857;
        border-color: #10b98130;
    }

    .badge-grade-b {
        background: linear-gradient(135deg, #4988C415 0%, #4988C425 100%);
        color: #1C4D8D;
        border-color: #4988C430;
    }

    .badge-grade-c {
        background: linear-gradient(135deg, #f59e0b15 0%, #f59e0b25 100%);
        color: #d97706;
        border-color: #f59e0b30;
    }

    .badge-grade-d {
        background: linear-gradient(135deg, #ef444415 0%, #ef444425 100%);
        color: #dc2626;
        border-color: #ef444430;
    }

    .badge-status-lulus {
        background: linear-gradient(135deg, #10b98115 0%, #10b98125 100%);
        color: #047857;
        border-color: #10b98130;
    }

    .badge-status-tidak-lulus {
        background: linear-gradient(135deg, #ef444415 0%, #ef444425 100%);
        color: #dc2626;
        border-color: #ef444430;
    }

    .badge-status-default {
        background: linear-gradient(135deg, #64748b15 0%, #64748b25 100%);
        color: #475569;
        border-color: #64748b30;
    }

    .action-buttons {
        display: flex;
        justify-content: center;
        gap: 8px;
    }

    .btn-edit {
        background: linear-gradient(135deg, #f59e0b 0%, #f97316 100%);
        color: white;
        padding: 7px 16px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        font-size: 13px;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
        display: inline-block;
    }

    .btn-edit:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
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
        padding: 80px 24px;
        text-align: center;
    }

    .empty-state::before {
        content: '📊';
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

    .pagination-wrapper {
        padding: 20px 24px;
        background: #f8fafc;
        border-top: 1px solid #e5e7eb;
    }

    @media (max-width: 1024px) {
        .nilai-container {
            padding: 16px;
        }

        .page-title {
            font-size: 24px;
        }

        .nilai-table {
            min-width: 1200px;
        }

        .nilai-table th,
        .nilai-table td {
            padding: 12px 10px;
            font-size: 12px;
        }
    }

    @media (max-width: 768px) {
        .page-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .btn-add {
            width: 100%;
            text-align: center;
        }
    }
</style>

<div class="nilai-container">
    <div class="page-header">
        <h1 class="page-title">
            📊 Data Nilai Mahasiswa
        </h1>
    </div>

    @if(session('success'))
        <div class="alert-success">
            ✓ {{ session('success') }}
        </div>
    @endif

    <div class="table-wrapper">
        <div class="table-scroll">
            <table class="nilai-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIM</th>
                        <th>Nama Mahasiswa</th>
                        <th>Mata Kuliah</th>
                        <th class="text-center">Tugas</th>
                        <th class="text-center">UTS</th>
                        <th class="text-center">UAS</th>
                        <th class="text-center">Nilai Akhir</th>
                        <th class="text-center">Grade</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($nilai as $index => $n)
                        <tr>
                            <td class="cell-number">
                                {{ $nilai->firstItem() + $index }}
                            </td>
                            <td class="cell-nim">
                                {{ $n->mahasiswa->nim ?? 'N/A' }}
                            </td>
                            <td class="cell-name">
                                {{ $n->mahasiswa->nama ?? 'N/A' }}
                            </td>
                            <td class="cell-matkul">
                                {{ $n->kelas->mataKuliah->nama ?? 'N/A' }}
                            </td>
                            <td class="cell-score text-center">
                                {{ $n->nilai_tugas ?? '-' }}
                            </td>
                            <td class="cell-score text-center">
                                {{ $n->nilai_uts ?? '-' }}
                            </td>
                            <td class="cell-score text-center">
                                {{ $n->nilai_uas ?? '-' }}
                            </td>
                            <td class="cell-final text-center">
                                {{ number_format($n->nilai_akhir, 2) }}
                            </td>
                            <td class="text-center">
                                <span class="badge 
                                    @if($n->nilai_huruf == 'A' || $n->nilai_huruf == 'A-') badge-grade-a
                                    @elseif($n->nilai_huruf == 'B+' || $n->nilai_huruf == 'B' || $n->nilai_huruf == 'B-') badge-grade-b
                                    @elseif($n->nilai_huruf == 'C+' || $n->nilai_huruf == 'C') badge-grade-c
                                    @else badge-grade-d
                                    @endif">
                                    {{ $n->nilai_huruf }}
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="badge 
                                    @if($n->status == 'lulus') badge-status-lulus
                                    @elseif($n->status == 'tidak lulus') badge-status-tidak-lulus
                                    @else badge-status-default
                                    @endif">
                                    {{ ucfirst($n->status) }}
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="action-buttons">
                                    <a href="{{ route('nilai.edit', $n->id) }}" class="btn-edit">
                                        Edit
                                    </a>
                                    
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11">
                                <div class="empty-state">
                                    <div class="empty-state-text">Belum ada data nilai</div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($nilai->hasPages())
            <div class="pagination-wrapper">
                {{ $nilai->links() }}
            </div>
        @endif
    </div>
</div>
@endsection