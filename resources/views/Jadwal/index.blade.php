@extends('layouts.app')

@section('title', 'Jadwal Kuliah')

@section('content')
<style>
    body { font-family: 'Lexend Deca', ui-sans-serif; }
    .schedule-container {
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

    .schedule-wrapper {
        background: white;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        overflow: hidden;
    }

    .day-section {
        border-bottom: 1px solid #e5e7eb;
    }

    .day-section:last-child {
        border-bottom: none;
    }

    .day-header {
        background: linear-gradient(135deg, #0F2854 0%, #1C4D8D 100%);
        color: white;
        padding: 20px 28px;
        position: relative;
        overflow: hidden;
    }

    .day-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 200px;
        height: 200px;
        background: rgba(189, 232, 245, 0.1);
        border-radius: 50%;
    }

    .day-header h2 {
        font-size: 24px;
        font-weight: 700;
        position: relative;
        z-index: 1;
    }

    .classes-grid {
        padding: 24px;
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 20px;
    }

    .class-card {
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        padding: 20px;
        transition: all 0.3s ease;
        background: white;
        position: relative;
        overflow: hidden;
    }

    .class-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 4px;
        height: 100%;
        background: linear-gradient(180deg, #1C4D8D 0%, #4988C4 100%);
        transition: width 0.3s ease;
    }

    .class-card:hover {
        border-color: #4988C4;
        box-shadow: 0 8px 24px rgba(73, 136, 196, 0.15);
        transform: translateY(-4px);
    }

    .class-card:hover::before {
        width: 6px;
    }

    .class-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 16px;
        gap: 12px;
    }

    .class-name {
        font-size: 18px;
        font-weight: 700;
        color: #0F2854;
        line-height: 1.3;
        flex: 1;
    }

    .sks-badge {
        background: linear-gradient(135deg, #4988C415 0%, #4988C425 100%);
        color: #1C4D8D;
        font-size: 12px;
        padding: 6px 12px;
        border-radius: 20px;
        font-weight: 700;
        white-space: nowrap;
        border: 1px solid #4988C430;
    }

    .class-details {
        display: flex;
        flex-direction: column;
        gap: 10px;
        margin-bottom: 16px;
    }

    .detail-row {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 14px;
        color: #64748b;
    }

    .detail-row strong {
        color: #0F2854;
        font-weight: 600;
        min-width: 60px;
    }

    .class-actions {
        display: flex;
        gap: 10px;
        margin-top: 16px;
        padding-top: 16px;
        border-top: 1px solid #f1f5f9;
    }

    .btn-edit {
        flex: 1;
        background: linear-gradient(135deg, #f59e0b 0%, #f97316 100%);
        color: white;
        padding: 10px 16px;
        border-radius: 8px;
        text-align: center;
        font-weight: 600;
        font-size: 14px;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
        text-decoration: none;
        display: block;
    }

    .btn-edit:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
    }

    .btn-delete {
        flex: 1;
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: white;
        padding: 10px 16px;
        border-radius: 8px;
        text-align: center;
        font-weight: 600;
        font-size: 14px;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
    }

    .btn-delete:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
    }

    .empty-state {
        padding: 48px 24px;
        text-align: center;
        color: #94a3b8;
        font-size: 15px;
    }

    .empty-state::before {
        content: '📅';
        display: block;
        font-size: 48px;
        margin-bottom: 12px;
        opacity: 0.5;
    }

    @media (max-width: 768px) {
        .schedule-container {
            padding: 16px;
        }

        .page-title {
            font-size: 24px;
        }

        .classes-grid {
            grid-template-columns: 1fr;
            padding: 16px;
        }

        .day-header {
            padding: 16px 20px;
        }

        .day-header h2 {
            font-size: 20px;
        }
    }
</style>

<div class="schedule-container">
    <div class="page-header">
        <h1 class="page-title">
            📅 Jadwal Kuliah
        </h1>
    </div>

    @if(session('success'))
        <div class="alert-success">
            ✓ {{ session('success') }}
        </div>
    @endif

    <div class="schedule-wrapper">
        @foreach($jadwal as $hari => $kelasHari)
            <div class="day-section">
                <div class="day-header">
                    <h2>{{ $hari }}</h2>
                </div>
                
                @if($kelasHari->count() > 0)
                    <div class="classes-grid">
                        @foreach($kelasHari as $kelas)
                            <div class="class-card">
                                <div class="class-header">
                                    <h3 class="class-name">
                                        {{ $kelas->mataKuliah->nama ?? 'N/A' }}
                                    </h3>
                                    <span class="sks-badge">
                                        {{ $kelas->mataKuliah->sks ?? 0 }} SKS
                                    </span>
                                </div>
                                
                                <div class="class-details">
                                    <div class="detail-row">
                                        <strong>Kode:</strong>
                                        <span>{{ $kelas->mataKuliah->kode ?? '-' }}</span>
                                    </div>
                                    <div class="detail-row">
                                        <strong>Dosen:</strong>
                                        <span>{{ $kelas->dosen->nama ?? 'N/A' }}</span>
                                    </div>
                                    <div class="detail-row">
                                        <strong>Waktu:</strong>
                                        <span>{{ substr($kelas->jam_mulai, 0, 5) }} - {{ substr($kelas->jam_selesai, 0, 5) }}</span>
                                    </div>
                                </div>

                            
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state">
                        Tidak ada jadwal untuk hari ini
                    </div>
                @endif
            </div>
        @endforeach
    </div>
</div>
@endsection