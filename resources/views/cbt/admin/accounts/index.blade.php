@extends('layouts.app')
@section('title', 'Manajemen Akun CBT')

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<style>
    /* Custom Premium Styles */
    .stat-card {
        transition: all 0.3s ease;
        border: none;
        border-radius: 16px;
    }
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.08) !important;
    }
    .icon-box {
        width: 54px;
        height: 54px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
        font-size: 1.5rem;
    }
    .table-custom thead th {
        background-color: #f8f9fa;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
        color: #6c757d;
        border-bottom: 2px solid #e9ecef;
        padding-top: 1rem;
        padding-bottom: 1rem;
    }
    .table-custom tbody tr {
        transition: background-color 0.2s;
    }
    .table-custom tbody tr:hover {
        background-color: #f8f9fc;
    }
    .btn-action-top {
        font-weight: 500;
        padding: 0.5rem 1rem;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }
    .search-input:focus {
        box-shadow: none;
        border-color: #ced4da;
    }

    /* Modern Pill Search Bar */
    .search-wrapper {
        border-radius: 50px;
        transition: all 0.3s ease;
    }
    .search-wrapper:focus-within {
        box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.15) !important;
        border-color: #86b7fe !important;
    }
    .search-wrapper .form-select, 
    .search-wrapper .form-control {
        background-color: transparent;
    }
    .search-wrapper .form-select:focus, 
    .search-wrapper .form-control:focus {
        box-shadow: none;
    }
    /* Pembatas garis di dalam search bar */
    .search-divider {
        width: 1px;
        background-color: #dee2e6;
        height: 24px;
        margin: auto 0;
    }

    .cbt-copy-button { display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0; min-width: 32px; min-height: 32px; padding: 6px; border-radius: 8px; }
    .cbt-copy-button:focus-visible { outline: 2px solid #0d6efd; outline-offset: 2px; }

    .cbt-page { --cbt-ink:#17233b; --cbt-muted:#64748b; --cbt-line:#e5eaf2; --cbt-blue:#315cda; max-width: 1500px; color:var(--cbt-ink); }
    .cbt-page .cbt-hero { background:linear-gradient(125deg,#172e67,#315cda 75%,#4278ec) !important; color:#fff; border-radius:24px !important; padding:28px !important; box-shadow:0 12px 30px #2345a324 !important; }
    .cbt-hero h4,.cbt-hero h4 i { color:#fff !important; } .cbt-hero p { color:#e2eaff !important; max-width:36rem; }
    .cbt-kicker { font-size:.7rem; font-weight:700; letter-spacing:.14em; color:#dce7ff; margin-bottom:10px; }
    .cbt-actions { display:grid !important; grid-template-columns:repeat(3,minmax(0,1fr)); gap:10px !important; }
    .cbt-actions form { margin:0; min-width:0; }
    .cbt-page .btn-action-top { width:100%; justify-content:center; min-height:44px; font-size:.82rem; border-radius:11px; white-space:normal; }
    .cbt-actions .btn-outline-success,.cbt-actions .btn-outline-danger { background:#fff; }
    .cbt-page .cbt-actions .btn-outline-success:is(:hover, :focus-visible, :active) { color:#fff; background:#198754; border-color:#198754; }
    .cbt-page .cbt-actions .btn-outline-danger:is(:hover, :focus-visible, :active) { color:#fff; background:#dc3545; border-color:#dc3545; }
    .cbt-actions .btn-primary { background:#fff; color:#254bbb; border-color:#fff; }
    .cbt-page .stat-card { border:1px solid var(--cbt-line) !important; border-radius:18px; padding:18px !important; box-shadow:0 4px 16px #17233b09 !important; min-width:0; }
    .cbt-page .icon-box { flex:0 0 48px; width:48px; height:48px; border-radius:14px; font-size:1.25rem; }
    .cbt-page .stat-card h3,.cbt-page .stat-card h4 { font-size:clamp(1.15rem,2vw,1.75rem); font-variant-numeric:tabular-nums; }
    .cbt-page .stat-card .small { font-size:.73rem; }
    .cbt-page .stat-card .flex-grow-1 { min-width:0; gap:8px; }
    .cbt-page .cbt-panel { border:1px solid var(--cbt-line) !important; border-radius:20px !important; box-shadow:0 5px 24px #17233b09 !important; }
    .cbt-page .search-bar { border-bottom:1px solid var(--cbt-line) !important; }
    .cbt-page .search-wrapper { border-radius:12px; background:#f8fafc !important; min-height:46px; }
    .cbt-page .table-custom thead th { background:#f5f7fb; color:#52617a; border:0; }
    .cbt-page .table-custom td { padding-top:15px; padding-bottom:15px; border-color:var(--cbt-line); overflow-wrap:anywhere; }
    .cbt-page .table-custom td .btn { display:inline-flex; align-items:center; justify-content:center; width:38px; height:38px; }
    .cbt-page .pagination { flex-wrap:wrap; gap:4px; margin-bottom:0; }
    .cbt-page .pagination .page-link { border-radius:8px !important; min-width:36px; text-align:center; }
    .cbt-page .cbt-section-title { font-size:.78rem; font-weight:700; text-transform:uppercase; letter-spacing:.09em; color:var(--cbt-muted); margin-bottom:12px; }
    @media (min-width:1200px) { .cbt-actions { grid-template-columns:repeat(5,minmax(0,1fr)); } }
    @media (max-width:991.98px) { .cbt-page .stat-card .icon-box { margin-right:10px !important; } .cbt-page .stat-card .text-end { padding-left:8px !important; padding-right:0 !important; } }
    @media (max-width:767.98px) {
        .cbt-page { padding:12px !important; }
        .cbt-page .cbt-hero { padding:20px !important; border-radius:19px !important; }
        .cbt-hero h4 { font-size:1.25rem; } .cbt-actions { grid-template-columns:repeat(2,minmax(0,1fr)); }
        .cbt-actions form:first-child { grid-column:1/-1; }
        .cbt-page .stat-card { padding:14px !important; }
        .cbt-page .search-bar { padding:16px !important; align-items:stretch !important; }
        .cbt-page .search-bar h5 { text-align:left !important; font-size:1.05rem; }
        .cbt-page #searchForm { max-width:none !important; }
        .cbt-page .search-wrapper { display:grid; grid-template-columns:32px minmax(0,1fr); padding:6px !important; gap:0; }
        .cbt-page #statusFilter { grid-column:1/-1; width:100%; max-width:none !important; border-bottom:1px solid var(--cbt-line) !important; border-radius:0; min-height:44px; }
        .cbt-page .search-divider { display:none; }
        .cbt-page #searchInput { width:100%; min-height:44px; font-size:16px !important; }
        .cbt-page .table-responsive { overflow:visible; background:#f5f7fb; padding:12px; }
        .cbt-page .table-custom,.cbt-page .table-custom tbody { display:block; width:100%; }
        .cbt-page .table-custom thead { position:absolute; width:1px; height:1px; overflow:hidden; clip:rect(0,0,0,0); }
        .cbt-page .table-custom tbody tr { display:grid; grid-template-columns:minmax(0,1fr) minmax(0,1fr); gap:0 12px; background:#fff; border:1px solid var(--cbt-line); border-radius:15px; padding:14px; margin-bottom:12px; box-shadow:0 3px 10px #17233b08; }
        .cbt-page .table-custom tbody tr:last-child { margin-bottom:0; }
        .cbt-page .table-custom td { display:block; min-width:0 !important; width:auto !important; padding:10px 0 !important; border:0; text-align:left !important; background:transparent; box-shadow:none; }
        .cbt-page .table-custom td[data-label]::before { content:attr(data-label); display:block; font-size:.68rem; font-weight:700; color:var(--cbt-muted); margin-bottom:6px; text-transform:uppercase; letter-spacing:.05em; }
        .cbt-page .table-custom td:first-child:not([colspan]) { grid-column:1/-1; padding:0 !important; font-size:.72rem; }
        .cbt-page .table-custom td:nth-child(2) { grid-column:1/-1; border-bottom:1px solid var(--cbt-line); padding-top:5px !important; }
        .cbt-page .table-custom td:nth-child(5),.cbt-page .table-custom td:nth-child(6) { grid-column:1/-1; border-top:1px solid var(--cbt-line); }
        .cbt-page .table-custom td[colspan] { grid-column:1/-1; }
        .cbt-page .table-custom td .rounded-pill { max-width:100%; padding-left:9px !important; padding-right:9px !important; overflow-wrap:anywhere; }
        .cbt-page .table-custom td .font-monospace { min-width:0; overflow-wrap:anywhere; font-size:.82rem; }
        .cbt-page .table-custom td .btn { width:44px; height:44px; border-radius:11px !important; margin-right:8px !important; }
        .cbt-page .card-footer { padding:14px !important; }
    }
    @media (max-width:360px) { .cbt-page .stat-card .icon-box { display:none; } .cbt-page .table-custom tbody tr { grid-template-columns:1fr; } }
    @media (prefers-reduced-motion:reduce) { .cbt-page *, .cbt-page *::before { transition:none !important; } .cbt-page .stat-card:hover { transform:none; } }
    .swal2-popup { border-radius:20px !important; } .swal2-styled { border-radius:10px !important; min-height:44px; }
</style>
@endpush

@section('content')
<div class="container-fluid py-4 px-3 px-lg-4 cbt-page">
    <div class="row align-items-center mb-4 bg-white p-4 rounded-4 shadow-sm mx-0 cbt-hero">
        <div class="col-xl-3 col-lg-12 mb-3 mb-xl-0 px-0">
            <div class="cbt-kicker">COMPUTER BASED TEST</div>
            <h4 class="fw-bold mb-2 text-dark"><i class="bi bi-shield-lock-fill text-primary me-2"></i>Manajemen Akun CBT</h4>
            <p class="text-muted small mb-0">Kelola akses ujian dan generate akun santri secara otomatis.</p>
        </div>
        <div class="col-xl-9 col-lg-12 text-xl-end px-0 d-flex flex-wrap gap-2 justify-content-xl-end cbt-actions">
            <form action="{{ route('admin.cbt.generate.batch') }}" method="POST" id="form-generate">
                @csrf
                <button type="button" id="btnGenerate" class="btn btn-primary btn-action-top shadow-sm">
                    <i class="bi bi-magic"></i> Generate Akun
                </button>
            </form>

            <a href="{{ route('admin.cbt.accounts.print') }}" target="_blank" rel="noopener" class="btn btn-outline-success btn-action-top shadow-sm">
                <i class="bi bi-printer"></i> Cetak Kartu
            </a>

            <form action="{{ route('admin.cbt.accounts.activate_massal') }}" method="POST" id="form-activate-massal">
                @csrf
                <button type="button" class="btn btn-success btn-action-top shadow-sm btn-activate-massal">
                    <i class="bi bi-unlock-fill"></i> Aktifkan Semua
                </button>
            </form>

            <form action="{{ route('admin.cbt.accounts.deactivate_massal') }}" method="POST" id="form-deactivate-massal">
                @csrf
                <button type="button" class="btn btn-outline-danger btn-action-top shadow-sm btn-deactivate-massal">
                    <i class="bi bi-lock-fill"></i> Blokir Semua
                </button>
            </form>

            <form action="{{ route('admin.cbt.reset.batch') }}" method="POST" id="form-reset-massal">
                @csrf
                <button type="button" id="btnReset" class="btn btn-danger btn-action-top shadow-sm">
                    <i class="bi bi-arrow-clockwise"></i> Reset Massal
                </button>
            </form>
        </div>
    </div>

    <div class="cbt-section-title">Ringkasan akun</div>
    <div class="row mb-4 g-3">
        <div class="col-12 col-lg-3">
            <div class="stat-card p-3 bg-white shadow-sm d-flex align-items-center h-100 border-start border-primary border-4">
                <div class="icon-box bg-primary bg-opacity-10 text-primary me-3">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div>
                    <div class="text-muted small fw-bold">Total Santri</div>
                    <h3 class="fw-bold mb-0 text-dark">{{ number_format($totalStudents) }}</h3>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-4">
            <div class="stat-card p-3 bg-white shadow-sm d-flex align-items-center h-100 border-start border-success border-4">
                <div class="icon-box bg-success bg-opacity-10 text-success me-3">
                    <i class="bi bi-person-check-fill"></i>
                </div>
                <div class="flex-grow-1 d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small fw-bold">Santri Aktif</div>
                        <h3 class="fw-bold mb-0 text-dark">{{ number_format($totalActiveStudentAccounts) }}</h3>
                    </div>
                    <div class="text-end border-start ps-3">
                        <div class="text-muted small fw-bold">Non-Aktif</div>
                        <h4 class="fw-bold mb-0 text-danger">{{ number_format($totalInactiveStudentAccounts) }}</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-5">
            <div class="stat-card p-3 bg-white shadow-sm d-flex align-items-center h-100 border-start border-info border-4">
                <div class="icon-box bg-info bg-opacity-10 text-info me-3">
                    <i class="bi bi-hdd-network-fill"></i>
                </div>
                <div class="flex-grow-1 d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small fw-bold">Akun Siap Ujian</div>
                        <h3 class="fw-bold mb-0 text-dark">{{ number_format($activeAccounts) }}</h3>
                    </div>
                    <div class="text-end border-start ps-3 pe-3">
                        <div class="text-muted small fw-bold">Terblokir</div>
                        <h4 class="fw-bold mb-0 text-warning">{{ number_format($inactiveAccounts) }}</h4>
                    </div>
                    <div class="text-end border-start ps-3">
                        <div class="text-muted small fw-bold">Belum Punya</div>
                        <h4 class="fw-bold mb-0 text-danger">{{ number_format($missingAccounts) }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden cbt-panel">
        <div class="search-bar card-header bg-white border-bottom-0 pt-4 pb-3 px-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <h5 class="fw-bold mb-0 text-dark text-center text-md-start w-100 w-md-auto">Data Akun Ujian Santri</h5>
            
            <form action="{{ url()->current() }}" method="GET" class="w-100" style="max-width: 500px;" id="searchForm">
                <div class="input-group search-wrapper border bg-white shadow-sm p-1 align-items-center">
                    
                    <select name="status" aria-label="Filter status akun" id="statusFilter" class="form-select border-0 text-muted fw-medium py-2 ps-3 pe-4" style="max-width: 135px; font-size: 0.85rem; cursor: pointer;">
                        <option value="">Semua Status</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Akun Aktif</option>
                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Non-Aktif</option>
                        <option value="none" {{ request('status') == 'none' ? 'selected' : '' }}>Belum Ada</option>
                    </select>

                    <div class="search-divider"></div>

                    <span class="input-group-text bg-transparent border-0 text-muted ps-3 pe-2 py-0">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" name="search" aria-label="Cari nama santri" id="searchInput" class="form-control border-0 ps-1 py-2 search-input" placeholder="Cari nama santri..." value="{{ request('search') }}" style="font-size: 0.9rem;">
                    
                </div>
            </form>
        </div>

        <div id="tableDataContainer">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-custom align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4" width="5%">No</th>
                            <th>Nama Santri</th>
                            <th class="text-center">Username CBT</th>
                            <th class="text-center">PIN / Password</th>
                            <th class="text-center">Status Akses</th>
                            <th class="text-center" width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($students as $index => $student)
                        <tr>
                            <td class="ps-4 text-muted" aria-label="Nomor urut">{{ $students->firstItem() + $index }}</td>
                            <td class="fw-bold text-dark" style="min-width: 250px;">
                                {{ $student->name }}
                                <div class="small text-muted fw-normal mt-1">
                                    <i class="bi bi-building me-1 opacity-75"></i> {{ $student->classrooms->last()->name ?? 'Tanpa Kelas' }}
                                </div>
                            </td>

                            @if($student->cbtAccount)
                            <td data-label="Username CBT" class="text-center" style="min-width: 180px;">
                                <div class="d-inline-flex align-items-center bg-light px-3 py-1 rounded-pill border">
                                    <i class="bi bi-person-badge text-muted me-2 small"></i>
                                    <span class="font-monospace text-dark">{{ $student->cbtAccount->username }}</span>
                                </div>
                            </td>
                            <td data-label="PIN / Password" class="text-center" style="min-width: 180px;">
                                <div class="d-inline-flex align-items-center bg-light px-3 py-1 rounded-pill border border-danger border-opacity-25">
                                    <i class="bi bi-key text-danger me-2 small"></i>
                                    <span class="font-monospace text-danger fw-bold tracking-wide">{{ $student->cbtAccount->raw_pin }}</span>
                                </div>
                            </td>
                            <td data-label="Status akses" class="text-center" style="min-width: 100px;">
                                @if($student->cbtAccount->is_active)
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success px-3 py-2 rounded-pill"><i class="bi bi-check-circle-fill me-1"></i> Aktif</span>
                                @else
                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger px-3 py-2 rounded-pill"><i class="bi bi-x-circle-fill me-1"></i> Diblokir</span>
                                @endif
                            </td>
                            <td data-label="Aksi akun" class="text-center" style="min-width: 150px;">
                                <button type="button" class="btn btn-sm btn-light text-primary rounded-circle me-1 border shadow-sm cbt-copy-button" data-copy-name="{{ $student->name }}" data-copy-username="{{ $student->cbtAccount->username }}" data-copy-pin="{{ $student->cbtAccount->raw_pin }}" title="Salin nama, username CBT, dan PIN/password" aria-label="Salin data akun {{ $student->name }}"><i class="bi bi-copy" aria-hidden="true"></i></button>
                                <form action="{{ route('admin.cbt.accounts.reset', $student->cbtAccount->id) }}" method="POST" class="d-inline form-reset">
                                    @csrf
                                    <button type="button" class="btn btn-sm btn-light text-warning rounded-circle me-1 border shadow-sm btn-reset" aria-label="Reset PIN Baru" title="Reset PIN Baru" data-bs-toggle="tooltip">
                                        <i class="bi bi-arrow-clockwise"></i>
                                    </button>
                                </form>

                                <form action="{{ route('admin.cbt.accounts.toggle', $student->cbtAccount->id) }}" method="POST" class="d-inline form-toggle">
                                    @csrf
                                    <button type="button" class="btn btn-sm border shadow-sm {{ $student->cbtAccount->is_active ? 'btn-light text-danger' : 'btn-light text-success' }} rounded-circle btn-toggle" title="{{ $student->cbtAccount->is_active ? 'Blokir Akses' : 'Buka Blokir' }}" data-status="{{ $student->cbtAccount->is_active ? 'active' : 'inactive' }}" data-bs-toggle="tooltip">
                                        <i class="bi {{ $student->cbtAccount->is_active ? 'bi-lock-fill' : 'bi-unlock-fill' }}"></i>
                                    </button>
                                </form>
                            </td>
                            @else
                            <td colspan="4">
                                <div class="text-muted fst-italic py-2 d-flex align-items-center">
                                    <i class="bi bi-exclamation-circle text-warning me-2"></i> Belum di-generate.
                                </div>
                            </td>
                            @endif
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <img src="https://cdn-icons-png.flaticon.com/512/7486/7486754.png" alt="No Data" width="80" class="mb-3 opacity-50">
                                <h6 class="text-muted fw-bold">Belum ada data atau tidak ditemukan.</h6>
                                @if(request('search'))
                                    <a href="{{ url()->current() }}" class="btn btn-sm btn-outline-primary mt-2">Reset Pencarian</a>
                                @endif
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white border-top-0 py-3 px-4">
            {{ $students->appends(request()->query())->links('pagination::bootstrap-5') }}
        </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
  // Script asli JS Anda tetap sama, saya hanya merapikannya sedikit
  document.addEventListener('DOMContentLoaded', function() {
    
    // Inisialisasi Tooltips Bootstrap (opsional jika Anda pakai Bootstrap JS)
    function initTooltips() {
      var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
      tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
      })
    }
    initTooltips();

    async function copyAccountValue(value) {
      if (window.isSecureContext && navigator.clipboard?.writeText) {
        try {
          await navigator.clipboard.writeText(value);
          return;
        } catch (_) {
          // Fallback untuk browser yang menolak Clipboard API.
        }
      }
      const activeElement = document.activeElement;
      const input = document.createElement('textarea');
      input.value = value;
      input.readOnly = true;
      input.style.cssText = 'position:fixed;left:-9999px;top:0;opacity:0;';
      document.body.appendChild(input);
      try {
        input.select();
        input.setSelectionRange(0, input.value.length);
        if (!document.execCommand('copy')) throw new Error('Copy failed');
      } finally {
        input.remove();
        activeElement?.focus({ preventScroll: true });
      }
    }

    // Delegasi tetap bekerja setelah pencarian, filter, dan pagination AJAX.
    document.getElementById('tableDataContainer').addEventListener('click', async function(event) {
      const button = event.target.closest('.cbt-copy-button');
      if (!button || button.disabled) return;
      const value = `Nama: ${button.dataset.copyName}\nUsername CBT: ${button.dataset.copyUsername}\nPIN/Password: ${button.dataset.copyPin}`;
      button.disabled = true;
      try {
        await copyAccountValue(value);
        Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Data akun berhasil disalin', timer: 1800, showConfirmButton: false });
      } catch (_) {
        Swal.fire({ icon: 'error', title: 'Gagal menyalin', text: 'Browser tidak mengizinkan penyalinan. Silakan pilih teks dan salin secara manual.' });
      } finally {
        button.disabled = false;
      }
    });

    // Fitur Live Search & Filter
    const searchForm = document.getElementById('searchForm');
    const searchInput = document.getElementById('searchInput');
    const statusFilter = document.getElementById('statusFilter');
    let searchTimeout;

    function fetchTableData(url) {
      const container = document.getElementById('tableDataContainer');
      container.style.opacity = '0.5'; // Visual feedback loading
      
      fetch(url, {
        headers: {
          'X-Requested-With': 'XMLHttpRequest',
          'Accept': 'text/html'
        }
      })
      .then(response => response.text())
      .then(html => {
        const parser = new DOMParser();
        const doc = parser.parseFromString(html, 'text/html');
        const newContainer = doc.getElementById('tableDataContainer');
        
        if (newContainer) {
          container.innerHTML = newContainer.innerHTML;
          initTooltips(); // Re-init tooltips after DOM update
          // Update URL in browser history
          window.history.pushState({}, '', url);
        }
      })
      .catch(error => console.error('Error fetching data:', error))
      .finally(() => {
        container.style.opacity = '1';
      });
    }

    function handleFilterChange() {
      const url = new URL(searchForm.action);
      if (searchInput.value) url.searchParams.set('search', searchInput.value);
      if (statusFilter.value) url.searchParams.set('status', statusFilter.value);
      
      fetchTableData(url.toString());
    }

    searchInput.addEventListener('input', function() {
      clearTimeout(searchTimeout);
      searchTimeout = setTimeout(handleFilterChange, 500); // 500ms delay
    });

    statusFilter.addEventListener('change', handleFilterChange);

    searchForm.addEventListener('submit', function(e) {
      e.preventDefault();
      handleFilterChange();
    });

    // Event Delegation untuk elemen dalam tabel (agar tetap jalan setelah AJAX)
    document.addEventListener('click', function(e) {
      // Konfirmasi Reset PIN
      const btnReset = e.target.closest('.btn-reset');
      if (btnReset) {
        e.preventDefault();
        const form = btnReset.closest('.form-reset');
        Swal.fire({
          title: 'Reset PIN?',
          text: "PIN lama akan diganti dengan yang baru secara acak.",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#ffc107',
          cancelButtonColor: '#6c757d',
          confirmButtonText: 'Ya, Reset PIN',
          cancelButtonText: 'Batal'
        }).then((result) => {
          if (result.isConfirmed) form.submit();
        });
      }

      // Konfirmasi Toggle Status
      const btnToggle = e.target.closest('.btn-toggle');
      if (btnToggle) {
        e.preventDefault();
        const form = btnToggle.closest('.form-toggle');
        const isActive = btnToggle.getAttribute('data-status') === 'active';
        
        Swal.fire({
          title: isActive ? 'Blokir Akses?' : 'Buka Blokir?',
          text: isActive ? "Santri tidak akan bisa login ujian." : "Santri akan diizinkan login kembali.",
          icon: isActive ? 'warning' : 'question',
          showCancelButton: true,
          confirmButtonColor: isActive ? '#dc3545' : '#198754',
          cancelButtonColor: '#6c757d',
          confirmButtonText: 'Ya, Lakukan',
          cancelButtonText: 'Batal'
        }).then((result) => {
          if (result.isConfirmed) form.submit();
        });
      }
      
      // Handle pagination click for AJAX
      const paginationLink = e.target.closest('.pagination a');
      if (paginationLink) {
        e.preventDefault();
        fetchTableData(paginationLink.href);
      }
    });

    // 1. Konfirmasi Generate Akun
    const btnGenerate = document.getElementById('btnGenerate');
    if (btnGenerate) {
      btnGenerate.addEventListener('click', function() {
        Swal.fire({
          title: 'Generate Akun Otomatis?',
          text: "Sistem akan membuatkan akun untuk santri yang belum memiliki secara bertahap.",
          icon: 'question',
          showCancelButton: true,
          confirmButtonColor: '#0d6efd',
          cancelButtonColor: '#6c757d',
          confirmButtonText: 'Ya, Mulai Generate',
          cancelButtonText: 'Batal'
        }).then((result) => {
          if (result.isConfirmed) startGeneration();
        });
      });
    }

    // 4. Konfirmasi Reset Massal
    const btnReset = document.getElementById('btnReset');
    if (btnReset) {
      btnReset.addEventListener('click', function() {
        Swal.fire({
          title: 'RESET MASSAL?',
          text: "PERHATIAN KRITIKAL! Ini akan MENGACAK ULANG seluruh PIN dan MENONAKTIFKAN semua akun.",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#dc3545',
          cancelButtonColor: '#6c757d',
          confirmButtonText: 'Ya, Reset Semua',
          cancelButtonText: 'Batal'
        }).then((result) => {
          if (result.isConfirmed) startReset();
        });
      });
    }

    // 5. Konfirmasi Aktifkan Semua
    const btnActivateMassal = document.querySelector('.btn-activate-massal');
    if (btnActivateMassal) {
      btnActivateMassal.addEventListener('click', function() {
        Swal.fire({
          title: 'Aktifkan Semua Akun?',
          text: "Seluruh santri akan diizinkan login menggunakan kartu ujian mereka.",
          icon: 'question',
          showCancelButton: true,
          confirmButtonColor: '#198754',
          cancelButtonColor: '#6c757d',
          confirmButtonText: 'Ya, Aktifkan',
          cancelButtonText: 'Batal'
        }).then((result) => {
          if (result.isConfirmed) document.getElementById('form-activate-massal').submit();
        });
      });
    }

    // 6. Konfirmasi Nonaktifkan Semua
    const btnDeactivateMassal = document.querySelector('.btn-deactivate-massal');
    if (btnDeactivateMassal) {
      btnDeactivateMassal.addEventListener('click', function() {
        Swal.fire({
          title: 'Blokir Semua Akun?',
          text: "Seluruh santri tidak akan dapat login.",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#dc3545',
          cancelButtonColor: '#6c757d',
          confirmButtonText: 'Ya, Blokir',
          cancelButtonText: 'Batal'
        }).then((result) => {
          if (result.isConfirmed) document.getElementById('form-deactivate-massal').submit();
        });
      });
    }

    // 7. Flash Messages
    @if(session('success'))
    Swal.fire({ icon: 'success', title: 'Berhasil', text: "{{ session('success') }}", timer: 3000, showConfirmButton: false });
    @endif
    @if(session('error'))
    Swal.fire({ icon: 'error', title: 'Gagal', text: "{{ session('error') }}" });
    @endif
  });

  // Fungsi Fetch API Anda dibiarkan utuh di bawah ini
  async function startGeneration() {
    Swal.fire({ title: 'Sedang Memproses...', html: 'Mohon tunggu...<br><b>Jangan tutup halaman ini.</b>', allowOutsideClick: false, showConfirmButton: false, didOpen: () => { Swal.showLoading(); } });
    let isDone = false;
    while (!isDone) {
      try {
        const response = await fetch("{{ route('admin.cbt.generate.batch') }}", {
          method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': "{{ csrf_token() }}" }
        });
        const data = await response.json();
        if (data.status === 'done' || data.remaining === 0) {
          isDone = true;
          Swal.fire({ icon: 'success', title: 'Selesai!', text: 'Semua akun berhasil dibuat.', timer: 2000, showConfirmButton: false }).then(() => { window.location.reload(); });
        } else {
          const content = Swal.getHtmlContainer();
          if (content) { const b = content.querySelector('b'); if (b) b.textContent = `Sisa santri: ${data.remaining}`; }
        }
      } catch (error) {
        isDone = true;
        Swal.fire({ icon: 'error', title: 'Terjadi Kesalahan', text: 'Gagal menghubungi server.' });
        break;
      }
    }
  }

  async function startReset() {
    Swal.fire({ title: 'Sedang Memproses...', html: 'Mohon tunggu...<br><b>Jangan tutup halaman ini.</b>', allowOutsideClick: false, showConfirmButton: false, didOpen: () => { Swal.showLoading(); } });
    let isDone = false; let currentLastId = 0;
    while (!isDone) {
      try {
        const response = await fetch("{{ route('admin.cbt.reset.batch') }}", {
          method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': "{{ csrf_token() }}" },
          body: JSON.stringify({ last_id: currentLastId })
        });
        const data = await response.json();
        if (data.status === 'done' || data.remaining === 0) {
          isDone = true;
          Swal.fire({ icon: 'success', title: 'Selesai!', text: 'Seluruh akun telah direset.', timer: 2000, showConfirmButton: false }).then(() => { window.location.reload(); });
        } else {
          const content = Swal.getHtmlContainer();
          if (content) { const b = content.querySelector('b'); if (b) b.textContent = `Sisa antrean: ${data.remaining} akun`; }
          currentLastId = data.last_id;
        }
      } catch (error) {
        isDone = true;
        Swal.fire({ icon: 'error', title: 'Terjadi Kesalahan', text: 'Gagal menghubungi server.' });
        break;
      }
    }
  }
</script>
@endpush
