@extends('layouts.app')

@section('title', 'PerdinKu')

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
                <a href="{{ route('pegawai.dashboard') }}" class="menu-item-link active">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" class="mr-2"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    PerdinKu
                </a>
            </li>
        </ul>

        <div style="margin-top: auto;">
            <form action="{{ route('logout') }}" method="POST" id="logout-form">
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
                <div class="user-avatar">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
            </div>
        </div>

        <!-- Page Header -->
        <div class="page-header">
            <h1 class="page-title">PerdinKu</h1>
            <button class="btn btn-primary w-auto" id="open-modal-btn">
                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Tambah Perdin
            </button>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <!-- Main Card & Table -->
        <div class="card">
            <div class="table-responsive">
                <table class="premium-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Kota</th>
                            <th>Tanggal</th>
                            <th>Keterangan</th>
                            <th>Uang Saku</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($requests as $req)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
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
                                    <div style="max-width: 250px; font-size: 14px; line-height: 1.5;">
                                        {{ $req->purpose }}
                                    </div>
                                    @if($req->status === 'REJECTED' && $req->rejection_reason)
                                        <div style="margin-top: 8px; color: #ef4444; font-size: 12px; background: #fee2e2; padding: 4px 8px; border-radius: 4px;">
                                            <strong>Alasan:</strong> {{ $req->rejection_reason }}
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    @if($req->destinationCity->is_foreign)
                                        <div style="font-weight: 700; color: var(--secondary);">
                                            USD {{ number_format($req->total_allowance, 2) }}
                                        </div>
                                        <div style="font-size: 11px; color: var(--text-muted);">
                                            (USD 50.00 / Hari)
                                        </div>
                                    @else
                                        <div style="font-weight: 700; color: var(--primary);">
                                            Rp {{ number_format($req->total_allowance, 0, ',', '.') }}
                                        </div>
                                        <div style="font-size: 11px; color: var(--text-muted);">
                                            (Rp {{ number_format($req->daily_allowance, 0, ',', '.') }} / Hari)
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge badge-{{ strtolower($req->status) }}">
                                        {{ $req->status }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center" style="color: var(--text-muted); padding: 40px 0;">
                                    Belum ada pengajuan perjalanan dinas.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Form -->
<div class="modal-overlay" id="perdin-modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">Tambah Perjalanan Dinas</h3>
            <button class="modal-close-btn" id="close-modal-btn">&times;</button>
        </div>
        <form action="{{ route('perdin.store') }}" method="POST">
            @csrf
            <div class="modal-body">
                <div class="info-block-grid" style="grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label for="origin_city_id" class="form-label">Kota Asal</label>
                        <select name="origin_city_id" id="origin_city_id" class="form-input form-select" required>
                            <option value="">Pilih kota asal</option>
                            @foreach($cities as $city)
                                <option value="{{ $city->id }}">{{ $city->name }} ({{ $city->province }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group" style="margin-bottom: 0;">
                        <label for="destination_city_id" class="form-label">Kota Tujuan</label>
                        <select name="destination_city_id" id="destination_city_id" class="form-input form-select" required>
                            <option value="">Pilih kota tujuan</option>
                            @foreach($cities as $city)
                                <option value="{{ $city->id }}">{{ $city->name }} ({{ $city->province }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="info-block-grid" style="grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label for="start_date" class="form-label">Tanggal Awal</label>
                        <input type="date" name="start_date" id="start_date" class="form-input" required>
                    </div>

                    <div class="form-group" style="margin-bottom: 0;">
                        <label for="end_date" class="form-label">Tanggal Akhir</label>
                        <input type="date" name="end_date" id="end_date" class="form-input" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="purpose" class="form-label">Keterangan / Maksud Perjalanan</label>
                    <textarea name="purpose" id="purpose" class="form-input form-textarea" placeholder="Tulis maksud tujuan perjalanan dinas" required></textarea>
                </div>

                <!-- Dynamic Preview Stats Card -->
                <div id="dynamic-preview-box" class="info-highlight-box" style="display: none; transition: all 0.3s ease;">
                    <div class="highlight-stat">
                        <div class="highlight-val" id="prev-duration">0 Hari</div>
                        <div class="highlight-lbl">Durasi</div>
                    </div>
                    <div class="highlight-stat">
                        <div class="highlight-val secondary-color" id="prev-distance">0 KM</div>
                        <div class="highlight-lbl">Jarak</div>
                    </div>
                    <div class="highlight-stat">
                        <div class="highlight-val" id="prev-allowance">Rp 0</div>
                        <div class="highlight-lbl">Total Uang Saku</div>
                    </div>
                </div>
                
                <div id="prev-description-lbl" style="text-align: center; margin-top: 8px; font-size: 12px; color: var(--text-secondary); font-weight: 500;"></div>
            </div>
            
            <div class="modal-footer">
                <button type="button" class="btn btn-light w-auto" id="cancel-modal-btn">Kembali</button>
                <button type="submit" class="btn btn-primary w-auto">Tambah</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('perdin-modal');
        const openBtn = document.getElementById('open-modal-btn');
        const closeBtn = document.getElementById('close-modal-btn');
        const cancelBtn = document.getElementById('cancel-modal-btn');

        // Toggle Modal
        openBtn.addEventListener('click', () => modal.classList.add('active'));
        
        const closeModal = () => {
            modal.classList.remove('active');
            // reset form fields
            document.querySelector('#perdin-modal form').reset();
            document.getElementById('dynamic-preview-box').style.display = 'none';
            document.getElementById('prev-description-lbl').innerText = '';
        };

        closeBtn.addEventListener('click', closeModal);
        cancelBtn.addEventListener('click', closeModal);

        // Outside click to close
        modal.addEventListener('click', (e) => {
            if (e.target === modal) closeModal();
        });

        // Dynamic Calculations
        const originSelect = document.getElementById('origin_city_id');
        const destSelect = document.getElementById('destination_city_id');
        const startDateInput = document.getElementById('start_date');
        const endDateInput = document.getElementById('end_date');
        const previewBox = document.getElementById('dynamic-preview-box');

        const calculatePreview = () => {
            const origin = originSelect.value;
            const dest = destSelect.value;
            const start = startDateInput.value;
            const end = endDateInput.value;

            if (origin && dest && start && end) {
                // If start date is after end date, display warning or fix it
                if (new Date(start) > new Date(end)) {
                    previewBox.style.display = 'none';
                    document.getElementById('prev-description-lbl').innerText = 'Tanggal akhir harus setelah tanggal awal!';
                    document.getElementById('prev-description-lbl').style.color = '#ef4444';
                    return;
                }

                // Call API
                const url = `{{ route('perdin.estimate') }}?origin_id=${origin}&destination_id=${dest}&start_date=${start}&end_date=${end}`;
                
                fetch(url)
                    .then(response => response.json())
                    .then(data => {
                        document.getElementById('prev-duration').innerText = `${data.duration} Hari`;
                        document.getElementById('prev-distance').innerText = `${data.distance} KM`;
                        
                        // Currency formatting
                        let formattedTotal = '';
                        if (data.currency === 'USD') {
                            formattedTotal = `USD ${data.total.toFixed(2)}`;
                        } else {
                            formattedTotal = `Rp ${data.total.toLocaleString('id-ID')}`;
                        }
                        
                        document.getElementById('prev-allowance').innerText = formattedTotal;
                        document.getElementById('prev-description-lbl').innerText = data.description;
                        document.getElementById('prev-description-lbl').style.color = 'var(--text-secondary)';
                        
                        previewBox.style.display = 'flex';
                    })
                    .catch(error => {
                        console.error('Error fetching preview stats:', error);
                    });
            } else {
                previewBox.style.display = 'none';
                document.getElementById('prev-description-lbl').innerText = '';
            }
        };

        // Attach listeners
        originSelect.addEventListener('change', calculatePreview);
        destSelect.addEventListener('change', calculatePreview);
        startDateInput.addEventListener('change', calculatePreview);
        endDateInput.addEventListener('change', calculatePreview);
    });
</script>
@endsection
