@extends('layouts.app')

@section('content')
<style>
    .mahasiswa-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 24px;
    }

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

    .data-table {
        width: 100%;
        border-collapse: collapse;
    }

    .data-table thead {
        background: linear-gradient(135deg, #0F2854 0%, #1C4D8D 100%);
        position: relative;
    }

    .data-table thead::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, #4988C4 0%, #BDE8F5 100%);
    }

    .data-table th {
        padding: 18px 24px;
        text-align: left;
        font-size: 13px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: white;
    }

    body { font-family: 'Lexend Deca', ui-sans-serif; }

    .data-table th.text-center {
        text-align: center;
    }

    .data-table tbody tr {
        border-bottom: 1px solid #f1f5f9;
        transition: all 0.2s ease;
    }

    .data-table tbody tr:hover {
        background: linear-gradient(135deg, #BDE8F505 0%, #4988C410 100%);
        transform: scale(1.005);
    }

    .data-table tbody tr:last-child {
        border-bottom: none;
    }

    .data-table td {
        padding: 20px 24px;
        font-size: 15px;
        color: #334155;
    }

    .data-table td.text-center {
        text-align: center;
    }

    .cell-number {
        font-weight: 600;
        color: #64748b;
    }

    .cell-nim {
        font-weight: 700;
        color: #0F2854;
    }

    .cell-name {
        font-weight: 600;
        color: #1e293b;
    }

    .cell-angkatan {
        background: linear-gradient(135deg, #4988C415 0%, #4988C425 100%);
        color: #1C4D8D;
        padding: 6px 14px;
        border-radius: 20px;
        font-weight: 700;
        font-size: 13px;
        display: inline-block;
        border: 1px solid #4988C430;
    }

    .cell-email {
        color: #64748b;
        font-size: 14px;
    }

    .action-buttons {
        display: flex;
        justify-content: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .btn-detail {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        padding: 8px 16px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        font-size: 13px;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
        display: inline-block;
    }

    .btn-detail:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
    }

    .btn-edit {
        background: linear-gradient(135deg, #f59e0b 0%, #f97316 100%);
        color: white;
        padding: 8px 16px;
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
        padding: 8px 16px;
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
        content: '👨‍🎓';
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
        .mahasiswa-container {
            padding: 16px;
        }

        .page-title {
            font-size: 24px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        .data-table {
            min-width: 900px;
        }

        .data-table th,
        .data-table td {
            padding: 12px 16px;
            font-size: 13px;
        }

        .action-buttons {
            flex-direction: column;
        }

        .btn-detail,
        .btn-edit,
        .btn-delete {
            width: 100%;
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

<div class="mahasiswa-container">
    <div class="page-header">
        <h1 class="page-title">
            👨‍🎓 Data Mahasiswa
        </h1>
    </div>

    @if(session('success'))
        <div class="alert-success">
            ✓ {{ session('success') }}
        </div>
    @endif

    <div class="table-wrapper">
        <table class="data-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Angkatan</th>
                    <th>Email</th>

                </tr>
            </thead>
            <tbody>
                @forelse($mahasiswa as $index => $mhs)
                    <tr>
                        <td class="cell-number">
                            {{ $mahasiswa->firstItem() + $index }}
                        </td>
                        <td class="cell-nim">
                            {{ $mhs->nim }}
                        </td>
                        <td class="cell-name">
                            {{ $mhs->nama }}
                        </td>
                        <td>
                            <span class="cell-angkatan">{{ $mhs->angkatan }}</span>
                        </td>
                        <td class="cell-email">
                            {{ $mhs->email ?? '-' }}
                        </td>
                    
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
            </tbody>
        </table>

        @if($mahasiswa->hasPages())
            <div class="pagination-wrapper">
                {{ $mahasiswa->links() }}
            </div>
        @endif
    </div>
</div>
@endsection