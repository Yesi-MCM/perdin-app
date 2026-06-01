@extends('layouts.app')

@section('title', 'Master Kota')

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
                <a href="{{ route('sdm.dashboard') }}" class="menu-item-link">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" class="mr-2"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                    Pengajuan Perdin
                </a>
            </li>
            <li>
                <a href="{{ route('sdm.cities') }}" class="menu-item-link active">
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
            <h1 class="page-title">Master Kota</h1>
            <button class="btn btn-primary w-auto" onclick="openCityModal()">
                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Tambah Kota
            </button>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <!-- Card & Table -->
        <div class="card">
            <div class="table-responsive">
                <table class="premium-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama Kota</th>
                            <th>Provinsi</th>
                            <th>Pulau</th>
                            <th>Luar Negeri</th>
                            <th>Latitude</th>
                            <th>Longitude</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($cities as $city)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td><strong>{{ $city->name }}</strong></td>
                                <td>{{ $city->province }}</td>
                                <td>{{ $city->island }}</td>
                                <td>
                                    @if($city->is_foreign)
                                        <span class="badge badge-rejected" style="font-size: 11px;">Ya</span>
                                    @else
                                        <span class="badge badge-approved" style="font-size: 11px;">Tidak</span>
                                    @endif
                                </td>
                                <td><code>{{ number_format($city->latitude, 6) }}</code></td>
                                <td><code>{{ number_format($city->longitude, 6) }}</code></td>
                                <td>
                                    <div class="actions-cell">
                                        <!-- Edit button -->
                                        <button class="action-btn-icon" title="Edit Kota" 
                                                onclick="openCityModal({{ json_encode($city) }})">
                                            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                        </button>
                                        <!-- Delete form -->
                                        <form action="{{ route('cities.destroy', $city->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data kota {{ $city->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="action-btn-icon delete" title="Hapus Kota">
                                                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center" style="color: var(--text-muted); padding: 40px 0;">
                                    Belum ada data kota.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add/Edit City Modal -->
<div class="modal-overlay" id="city-modal">
    <div class="modal-content" style="max-width: 550px;">
        <div class="modal-header">
            <h3 class="modal-title" id="modal-city-title">Tambah Kota</h3>
            <button class="modal-close-btn" onclick="closeCityModal()">&times;</button>
        </div>
        <form action="{{ route('cities.store') }}" method="POST">
            @csrf
            <input type="hidden" name="id" id="city_id">
            
            <div class="modal-body">
                <div class="form-group">
                    <label for="city_name" class="form-label">Nama Kota</label>
                    <input type="text" name="name" id="city_name" class="form-input" placeholder="Contoh: Kota Bandung" required>
                </div>

                <div class="info-block-grid" style="grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label for="city_latitude" class="form-label">Latitude</label>
                        <input type="number" step="0.0000001" name="latitude" id="city_latitude" class="form-input" placeholder="-6.917500" required>
                    </div>

                    <div class="form-group" style="margin-bottom: 0;">
                        <label for="city_longitude" class="form-label">Longitude</label>
                        <input type="number" step="0.0000001" name="longitude" id="city_longitude" class="form-input" placeholder="107.619100" required>
                    </div>
                </div>

                <div class="info-block-grid" style="grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label for="city_province" class="form-label">Provinsi</label>
                        <input type="text" name="province" id="city_province" class="form-input" placeholder="Contoh: Jawa Barat" required>
                    </div>

                    <div class="form-group" style="margin-bottom: 0;">
                        <label for="city_island" class="form-label">Pulau</label>
                        <input type="text" name="island" id="city_island" class="form-input" placeholder="Contoh: Jawa" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="city_is_foreign" class="form-label">Luar Negeri</label>
                    <select name="is_foreign" id="city_is_foreign" class="form-input form-select" required>
                        <option value="0">Tidak</option>
                        <option value="1">Ya</option>
                    </select>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-light w-auto" onclick="closeCityModal()">Kembali</button>
                <button type="submit" class="btn btn-primary w-auto">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const cityModal = document.getElementById('city-modal');

    function openCityModal(cityData = null) {
        const titleEl = document.getElementById('modal-city-title');
        const idInput = document.getElementById('city_id');
        const nameInput = document.getElementById('city_name');
        const latInput = document.getElementById('city_latitude');
        const lonInput = document.getElementById('city_longitude');
        const provInput = document.getElementById('city_province');
        const islandInput = document.getElementById('city_island');
        const foreignSelect = document.getElementById('city_is_foreign');

        if (cityData) {
            // Edit Mode
            titleEl.innerText = 'Edit Kota';
            idInput.value = cityData.id;
            nameInput.value = cityData.name;
            latInput.value = cityData.latitude;
            lonInput.value = cityData.longitude;
            provInput.value = cityData.province;
            islandInput.value = cityData.island;
            foreignSelect.value = cityData.is_foreign ? "1" : "0";
        } else {
            // Add Mode
            titleEl.innerText = 'Tambah Kota';
            idInput.value = '';
            nameInput.value = '';
            latInput.value = '';
            lonInput.value = '';
            provInput.value = '';
            islandInput.value = '';
            foreignSelect.value = "0";
        }

        cityModal.classList.add('active');
    }

    function closeCityModal() {
        cityModal.classList.remove('active');
    }

    // Close on overlay click
    cityModal.addEventListener('click', (e) => {
        if (e.target === cityModal) closeCityModal();
    });
</script>
@endsection
