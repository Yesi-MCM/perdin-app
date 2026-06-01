@extends('layouts.app')

@section('title', 'Daftar Perdin')

@section('content')
<div class="dashboard-container">
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-brand">
            <div class="brand-logo-custom">
                <div class="brand-rhombus rhombus-1"></div>
                <div class="brand-rhombus rhombus-2"></div>
                <div class="brand-rhombus rhombus-3"></div>
            </div>
            <div class="brand-name">AKHDANI</div>
        </div>

        <div class="sidebar-role-indicator">
            {{ Auth::user()->role }}
        </div>

        <ul class="sidebar-menu">
            <li>
                <a href="{{ route('sdm.dashboard') }}" class="menu-item-link active">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" class="mr-2"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                    Pengajuan Perdin
                </a>
            </li>
            <li>
                <a href="{{ route('sdm.cities') }}" class="menu-item-link">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" class="mr-2"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    Master Kota
                </a>
            </li>
        </ul>

        <div style="margin-top: auto;">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-danger btn-sm" style="padding: 10px 16px;">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" style="margin-right: 8px;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    Keluar
                </button>
            </form>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-wrapper">
        <!-- Topbar -->
        <div class="topbar">
            <div class="user-profile">
                <span class="user-name">Halo, {{ Auth::user()->name }}</span>
                <div class="user-avatar" style="background: linear-gradient(135deg, var(--secondary) 0%, #f97316 100%);">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
            </div>
        </div>

        <!-- Page Header -->
        <div class="page-header">
            <h1 class="page-title">Pengajuan Perjalanan Dinas</h1>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <!-- Card container -->
        <div class="card">
            <!-- Tabs Navigation -->
            <div class="tabs-navigation">
                <button class="tab-btn active" id="tab-pending-btn" onclick="switchTab('pending')">
                    Pengajuan Baru <span class="tab-badge" id="pending-count">{{ count($pending) }}</span>
                </button>
                <button class="tab-btn" id="tab-history-btn" onclick="switchTab('history')">
                    History Pengajuan
                </button>
            </div>

            <!-- Tab 1: Pending Requests -->
            <div id="tab-pending" class="tab-content">
                <div class="table-responsive">
                    <table class="premium-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Nama Pegawai</th>
                                <th>Kota</th>
                                <th>Tanggal</th>
                                <th>Keterangan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pending as $req)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <strong>{{ $req->user->name }}</strong>
                                        <div style="font-size: 12px; color: var(--text-muted); margin-top: 4px;">
                                            Username: {{ $req->user->username }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="city-pill-wrapper">
                                            <strong>{{ $req->originCity->name }}</strong>
                                            <span class="city-arrow">→</span>
                                            <strong>{{ $req->destinationCity->name }}</strong>
                                        </div>
                                        <div style="font-size: 12px; color: var(--text-muted); margin-top: 4px;">
                                            Jarak: {{ round($req->distance_km, 1) }} KM
                                        </div>
                                    </td>
                                    <td>
                                        <div>{{ $req->start_date->format('d M') }} - {{ $req->end_date->format('d M Y') }}</div>
                                        <div style="font-size: 12px; color: var(--text-secondary); font-weight: 600; margin-top: 4px;">
                                            ({{ $req->duration_days }} Hari)
                                        </div>
                                    </td>
                                    <td>
                                        <div style="max-width: 250px; font-size: 14px; line-height: 1.5; color: var(--text-secondary);">
                                            {{ $req->purpose }}
                                        </div>
                                    </td>
                                    <td>
                                        <button class="action-btn-icon" title="Lihat Detail & Proses" 
                                                onclick="openApprovalModal({{ json_encode([
                                                    'id' => $req->id,
                                                    'name' => $req->user->name,
                                                    'origin' => $req->originCity->name,
                                                    'destination' => $req->destinationCity->name,
                                                    'start' => $req->start_date->format('d F Y'),
                                                    'end' => $req->end_date->format('d F Y'),
                                                    'duration' => $req->duration_days,
                                                    'distance' => round($req->distance_km, 1),
                                                    'purpose' => $req->purpose,
                                                    'daily_allowance' => $req->daily_allowance,
                                                    'total_allowance' => $req->total_allowance,
                                                    'is_foreign' => $req->destinationCity->is_foreign
                                                ]) }})">
                                            <svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center" style="color: var(--text-muted); padding: 40px 0;">
                                        Tidak ada permohonan baru yang perlu diproses.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Tab 2: History Requests -->
            <div id="tab-history" class="tab-content" style="display: none;">
                <div class="table-responsive">
                    <table class="premium-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Nama Pegawai</th>
                                <th>Kota</th>
                                <th>Tanggal</th>
                                <th>Total Uang Saku</th>
                                <th>Status</th>
                                <th>Keterangan Proses</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($history as $req)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <strong>{{ $req->user->name }}</strong>
                                        <div style="font-size: 11px; color: var(--text-muted);">
                                            {{ $req->user->username }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="city-pill-wrapper">
                                            <strong>{{ $req->originCity->name }}</strong>
                                            <span class="city-arrow">→</span>
                                            <strong>{{ $req->destinationCity->name }}</strong>
                                        </div>
                                        <div style="font-size: 11px; color: var(--text-muted); margin-top: 2px;">
                                            {{ round($req->distance_km, 1) }} KM
                                        </div>
                                    </td>
                                    <td>
                                        <div>{{ $req->start_date->format('d M') }} - {{ $req->end_date->format('d M Y') }}</div>
                                        <div style="font-size: 12px; color: var(--text-secondary); font-weight: 600; margin-top: 2px;">
                                            ({{ $req->duration_days }} Hari)
                                        </div>
                                    </td>
                                    <td>
                                        @if($req->destinationCity->is_foreign)
                                            <div style="font-weight: 700; color: var(--secondary);">
                                                USD {{ number_format($req->total_allowance, 2) }}
                                            </div>
                                        @else
                                            <div style="font-weight: 700; color: var(--primary);">
                                                Rp {{ number_format($req->total_allowance, 0, ',', '.') }}
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ strtolower($req->status) }}">
                                            {{ $req->status }}
                                        </span>
                                    </td>
                                    <td>
                                        <div style="font-size: 13px;">
                                            <strong>Oleh:</strong> {{ $req->processor->name ?? 'Sistem' }}
                                        </div>
                                        @if($req->processed_at)
                                            <div style="font-size: 11px; color: var(--text-muted); margin-top: 2px;">
                                                {{ $req->processed_at->format('d M Y, H:i') }}
                                            </div>
                                        @endif
                                        @if($req->status === 'REJECTED' && $req->rejection_reason)
                                            <div style="margin-top: 4px; color: #ef4444; font-size: 12px; background: #fee2e2; padding: 4px 8px; border-radius: 4px; max-width: 200px;">
                                                <strong>Alasan:</strong> {{ $req->rejection_reason }}
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center" style="color: var(--text-muted); padding: 40px 0;">
                                        Belum ada riwayat persetujuan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Approval/Detail Modal -->
<div class="modal-overlay" id="approval-modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">Approval Pengajuan Perdin</h3>
            <button class="modal-close-btn" onclick="closeApprovalModal()">&times;</button>
        </div>
        <div class="modal-body">
            <div class="info-block-grid">
                <div>
                    <div class="info-label">Nama Pegawai</div>
                    <div class="info-value" id="detail-name">-</div>
                </div>
                <div>
                    <div class="info-label">Kota Tujuan</div>
                    <div class="info-value" id="detail-cities">-</div>
                </div>
            </div>

            <div class="info-block-grid">
                <div>
                    <div class="info-label">Tanggal Perjalanan</div>
                    <div class="info-value" id="detail-dates">-</div>
                </div>
                <div>
                    <div class="info-label">Maksud Perjalanan</div>
                    <div class="info-value" style="font-weight: 500; font-size: 14px; line-height: 1.5; color: var(--text-secondary);" id="detail-purpose">-</div>
                </div>
            </div>

            <hr style="border: 0; border-top: 1px solid #e2e8f0; margin: 20px 0;">

            <!-- Summary Table -->
            <div style="background: #f8fafc; border-radius: var(--radius-md); padding: 20px; border: 1px solid #e2e8f0;">
                <div style="display: grid; grid-template-columns: 1fr 1.2fr 1fr; gap: 15px; text-align: center;">
                    <div>
                        <div class="info-label">Total Hari</div>
                        <div style="font-size: 18px; font-weight: 700; color: var(--text-primary);" id="summary-days">-</div>
                    </div>
                    <div>
                        <div class="info-label">Jarak Tempuh</div>
                        <div style="font-size: 18px; font-weight: 700; color: var(--secondary);" id="summary-distance">-</div>
                        <div style="font-size: 10px; color: var(--text-muted); margin-top: 4px;" id="summary-rate">-</div>
                    </div>
                    <div>
                        <div class="info-label">Total Uang Perdin</div>
                        <div style="font-size: 18px; font-weight: 800; color: var(--primary);" id="summary-total">-</div>
                    </div>
                </div>
            </div>

            <!-- Rejection Form Input Area (hidden by default, shown when Reject clicked) -->
            <div id="reject-reason-container" style="display: none; margin-top: 20px; animation: fadeInUp 0.3s ease;">
                <div class="form-group">
                    <label for="rejection_reason" class="form-label" style="color: #ef4444;">Alasan Penolakan</label>
                    <textarea id="rejection_reason" class="form-input form-textarea" placeholder="Tulis alasan mengapa pengajuan ini ditolak..." required></textarea>
                </div>
            </div>
        </div>

        <div class="modal-footer">
            <!-- Normal Approval State Actions -->
            <div id="normal-actions" class="flex" style="gap: 12px; width: 100%; justify-content: flex-end;">
                <button type="button" class="btn btn-danger w-auto" id="reject-trigger-btn" onclick="showRejectInput()">Reject</button>
                <form id="approve-form" method="POST" action="">
                    @csrf
                    <button type="submit" class="btn btn-primary w-auto">Approve</button>
                </form>
            </div>

            <!-- Confirm Rejection State Actions -->
            <div id="reject-actions" class="flex" style="display: none !important; gap: 12px; width: 100%; justify-content: flex-end;">
                <button type="button" class="btn btn-light w-auto" onclick="cancelRejectInput()">Kembali</button>
                <form id="reject-form" method="POST" action="">
                    @csrf
                    <input type="hidden" name="rejection_reason" id="hidden-reject-reason">
                    <button type="submit" class="btn btn-danger w-auto">Konfirmasi Tolak</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Tab switching logic
    function switchTab(tabId) {
        document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
        document.querySelectorAll('.tab-content').forEach(content => content.style.display = 'none');

        if (tabId === 'pending') {
            document.getElementById('tab-pending-btn').classList.add('active');
            document.getElementById('tab-pending').style.display = 'block';
        } else {
            document.getElementById('tab-history-btn').classList.add('active');
            document.getElementById('tab-history').style.display = 'block';
        }
    }

    // Modal Control
    const approvalModal = document.getElementById('approval-modal');

    function openApprovalModal(data) {
        // Set info details
        document.getElementById('detail-name').innerText = data.name;
        document.getElementById('detail-cities').innerText = `${data.origin} → ${data.destination}`;
        document.getElementById('detail-dates').innerText = `${data.start} s/d ${data.end}`;
        document.getElementById('detail-purpose').innerText = data.purpose;

        document.getElementById('summary-days').innerText = `${data.duration} Hari`;
        document.getElementById('summary-distance').innerText = `${data.distance} KM`;

        // Format currency
        let allowanceFormatted = '';
        let totalFormatted = '';
        if (data.is_foreign) {
            allowanceFormatted = `USD 50.00 / Hari`;
            totalFormatted = `USD ${data.total_allowance.toFixed(2)}`;
        } else {
            allowanceFormatted = `Rp ${data.daily_allowance.toLocaleString('id-ID')} / Hari`;
            totalFormatted = `Rp ${data.total_allowance.toLocaleString('id-ID')},-`;
        }

        document.getElementById('summary-rate').innerText = allowanceFormatted;
        document.getElementById('summary-total').innerText = totalFormatted;

        // Setup forms URLs
        document.getElementById('approve-form').action = `/sdm/perdin/${data.id}/approve`;
        document.getElementById('reject-form').action = `/sdm/perdin/${data.id}/reject`;

        // Reset rejection inputs
        cancelRejectInput();

        approvalModal.classList.add('active');
    }

    function closeApprovalModal() {
        approvalModal.classList.remove('active');
    }

    // Rejection inputs toggling
    function showRejectInput() {
        document.getElementById('reject-reason-container').style.display = 'block';
        document.getElementById('normal-actions').style.setProperty('display', 'none', 'important');
        document.getElementById('reject-actions').style.setProperty('display', 'flex', 'important');
        document.getElementById('rejection_reason').focus();
    }

    function cancelRejectInput() {
        document.getElementById('reject-reason-container').style.display = 'none';
        document.getElementById('rejection_reason').value = '';
        document.getElementById('normal-actions').style.setProperty('display', 'flex', 'important');
        document.getElementById('reject-actions').style.setProperty('display', 'none', 'important');
    }

    // Map the visible textarea to hidden form before submit
    document.getElementById('reject-form').addEventListener('submit', function(e) {
        const textReason = document.getElementById('rejection_reason').value.trim();
        document.getElementById('hidden-reject-reason').value = textReason;
    });

    // Close on overlay click
    approvalModal.addEventListener('click', (e) => {
        if (e.target === approvalModal) closeApprovalModal();
    });
</script>
@endsection
