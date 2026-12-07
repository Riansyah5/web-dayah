@extends('layouts.app')
@section('title', 'Live Monitoring Ujian')

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<style>
    .monitor-page .live-indicator { display: inline-block; flex-shrink: 0; width: 9px; height: 9px; background: #dc3545; border-radius: 50%; box-shadow: 0 0 0 4px rgba(220, 53, 69, .12); animation: monitor-live-pulse 2s ease-out infinite; }
    @keyframes monitor-live-pulse {
        0% { box-shadow: 0 0 0 0 rgba(220, 53, 69, .4); }
        70% { box-shadow: 0 0 0 8px rgba(220, 53, 69, 0); }
        100% { box-shadow: 0 0 0 0 rgba(220, 53, 69, 0); }
    }
    .monitor-page .progress-slim { height: 7px; border-radius: 10px; background: #edf1f6; overflow: hidden; }
    .monitor-page .table-responsive { scrollbar-width: thin; }
    .monitor-page .stat-card { border-radius: 16px; }
    .monitor-page .search-input:focus { box-shadow: none; }
    @media (min-width: 768px) and (max-width: 1199.98px) {
        .monitor-page .table-custom th:first-child, .monitor-page .table-custom td:first-child { position: sticky; left: 0; z-index: 2; background: #f8fafc; box-shadow: 3px 0 8px rgba(30, 51, 84, .05); }
    }
    /* Page-scoped dashboard layout. */
    .monitor-page { max-width: 1800px; padding-inline: clamp(0px, 2vw, 24px); color: #233047; }
    .monitor-page .glass-panel { background: #fff !important; backdrop-filter: none !important; border: 1px solid #e5eaf2 !important; box-shadow: 0 4px 20px rgba(30, 51, 84, .04) !important; }
    .monitor-header { display: grid; grid-template-columns: minmax(0, 1fr) auto; align-items: center; gap: 24px; padding: clamp(20px, 3vw, 32px); border-radius: 20px; border-top: 4px solid #0d6efd !important; }
    .monitor-heading { min-width: 0; }
    .monitor-heading h1 { font-size: clamp(1.25rem, 2vw, 1.65rem); letter-spacing: -.035em; }
    .monitor-exam-name { overflow-wrap: anywhere; }
    .monitor-eyebrow { color: #63728a; font-size: .7rem; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
    .monitor-header-actions { display: flex; align-items: center; gap: 16px; }
    .monitor-page .server-status-pill { display: grid; grid-template-columns: auto auto 100px; gap: 18px; align-items: center; padding: 16px 20px; border-radius: 14px; background: #f8faff !important; }
    .server-metric small { display: block; font-size: .65rem; letter-spacing: .06em; color: #64748b; margin-bottom: 4px; }
    .server-chart { position: relative; width: 100px; height: 38px; min-width: 0; }
    .monitor-back { white-space: nowrap; min-height: 42px; display: inline-flex; align-items: center; }
    .monitor-token { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; margin-top: 18px; }
    .monitor-page .token-box { font-size: 1.1rem; overflow-wrap: anywhere; background: #eff6ff; border: 1px dashed #9bc2fc; }
    .monitor-stats { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 16px; }
    .monitor-stats > div { min-width: 0; }
    .monitor-page .stat-card { padding: 20px !important; gap: 14px; }
    .monitor-page .stat-card:hover { transform: none; }
    .monitor-page .icon-box { display: flex; align-items: center; justify-content: center; flex-shrink: 0; width: 44px; height: 44px; border-radius: 12px; font-size: 1.4rem; background: #f3f6fb; margin-right: 0 !important; }
    .monitor-page .monitor-stats .monitor-stat-glyph { display: inline-flex; align-items: center; justify-content: center; flex: 0 0 28px; width: 28px; height: 28px; font-size: 24px; background: none; border: 0; box-shadow: none; }
    .monitor-page .stat-card h3 { font-size: 1.8rem; font-variant-numeric: tabular-nums; margin-top: 4px; }
    .monitor-toolbar { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 20px; padding: 22px; border-bottom: 1px solid #e5eaf2; }
    .monitor-toolbar-title { display: flex; flex-wrap: wrap; align-items: center; gap: 12px; }
    .monitor-controls { display: flex; flex-wrap: wrap; align-items: center; gap: 12px; }
    .monitor-search { display: flex; align-items: center; gap: 8px; border: 1px solid #dce3ee; border-radius: 10px; padding: 7px 12px; background: #f8fafc; flex: 1 1 200px; }
    .monitor-search:focus-within { outline: 2px solid #0d6efd; outline-offset: 2px; }
    .monitor-page .filter-btn-group { display: flex; background: #f1f5f9; border-radius: 10px; padding: 4px; gap: 3px; }
    .monitor-page .filter-btn-group .btn { font-size: .8rem; padding: 8px 12px !important; border-radius: 7px !important; white-space: nowrap; }
    .monitor-page .filter-btn-group .btn-check:checked + .btn { color: #0759c5 !important; background: #fff; }
    .monitor-page .btn:focus-visible, .monitor-page .btn-check:focus-visible + .btn { outline: 2px solid #0d6efd; outline-offset: 3px; }
    .monitor-table-wrap { max-height: 650px; overflow: auto; }
    .monitor-page .table-custom { min-width: 800px; }
    .participant-menu { position: fixed; margin: 0; inset: auto; width: 280px; max-width: calc(100vw - 24px); max-height: calc(100dvh - 24px); overflow-y: auto; padding: 16px; border: 1px solid #e5eaf2; border-radius: 16px; box-shadow: 0 16px 48px rgba(30, 51, 84, .18); color: #233047; background: #fff; }
    .participant-menu::backdrop { background: transparent; }
    .participant-menu-name { overflow-wrap: anywhere; font-weight: 700; }
    .participant-menu-action { display: flex; align-items: center; gap: 10px; width: 100%; min-height: 44px; padding: 10px 12px; border: 0; border-radius: 8px; background: transparent; color: #233047; text-align: left; }
    .participant-menu-action:hover, .participant-menu-action:focus-visible { background: #eff6ff; }
    .participant-menu-action[hidden] { display: none; }
    .participant-menu-action.text-danger:hover { background: #fff1f2; }
    @media (max-width: 767.98px) {
        .participant-menu { top: auto !important; left: 0 !important; bottom: 0; width: 100%; max-width: 100%; max-height: 85dvh; border-radius: 20px 20px 0 0; padding: 20px 20px calc(20px + env(safe-area-inset-bottom)); }
        .participant-menu::backdrop { background: rgba(15, 23, 42, .4); }
        .participant-menu-action { min-height: 50px; }
    }
    .monitor-page .table-custom thead th { background: #f8fafc; color: #64748b; font-size: .68rem; padding: 16px 20px; white-space: nowrap; border-bottom: 1px solid #e5eaf2; }
    .monitor-page .table-custom tbody td { padding: 20px; background: #fff; border-bottom: 1px solid #edf1f6; }
    .monitor-page .table-custom tbody tr:hover td { background: #fafcff; }
    .monitor-page .table-custom td:first-child { overflow-wrap: anywhere; }
    .participant-actions { display: flex; flex-wrap: wrap; justify-content: flex-end; gap: 6px; }
    .participant-actions .btn { min-height: 36px; margin: 0 !important; font-size: .75rem; }
    .monitor-footer { display: flex; flex-wrap: wrap; justify-content: space-between; gap: 8px; padding: 14px 22px; color: #64748b; font-size: .75rem; border-top: 1px solid #e5eaf2; }
    @media (max-width: 1199.98px) {
        .monitor-header { grid-template-columns: minmax(0, 1fr); }
        .monitor-header-actions { justify-content: space-between; }
        .monitor-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .monitor-controls { flex: 1 1 100%; }
    }
    @media (max-width: 767.98px) {
        .monitor-page .table-custom { min-width: 0; display: block; }
        .monitor-page .table-custom thead { position: absolute !important; width: 1px; height: 1px; overflow: hidden; clip-path: inset(50%); }
        .monitor-page .table-custom tbody { display: grid; gap: 14px; padding: 16px; }
        .monitor-page .table-custom tbody tr { display: grid; grid-template-columns: minmax(0, 1fr); border: 1px solid #e5eaf2; border-radius: 14px; overflow: hidden; }
        .monitor-page .table-custom tbody td { display: block; padding: 12px 16px !important; border: 0; min-width: 0; text-align: left !important; }
        .monitor-page .table-custom td:first-child { position: static; background: #f8fafc !important; backdrop-filter: none !important; }
        .monitor-page .table-custom td:first-child::after { display: none; }
        .monitor-page .table-custom td[data-label]::before { content: attr(data-label); display: block; font-size: .65rem; font-weight: 600; color: #64748b; letter-spacing: .04em; text-transform: uppercase; margin-bottom: 7px; }
        .monitor-table-wrap { max-height: none; overflow: visible; }
        .participant-actions { justify-content: flex-start; }
        .participant-actions > * { flex: 1 1 auto; }
        .participant-actions .btn { min-height: 42px; }
        .participant-actions form .btn { width: 100%; }
        .monitor-toolbar { padding: 16px; }
    }
    @media (max-width: 575.98px) {
        .monitor-header-actions { flex-wrap: wrap; }
        .monitor-page .server-status-pill { width: 100%; grid-template-columns: 1fr 1fr 80px; gap: 10px; }
        .server-chart { width: 80px; }
        .monitor-back { width: 100%; justify-content: center; }
        .monitor-stats { gap: 10px; }
        .monitor-page .stat-card { flex-direction: column; align-items: flex-start !important; padding: 14px !important; gap: 10px; }
        .monitor-page .stat-card .small { font-size: .75rem; }
        .monitor-controls, .monitor-search, .monitor-page .filter-btn-group { width: 100%; }
        .monitor-page .filter-btn-group .btn { flex: 1; padding-inline: 6px !important; }
    }
    @media (prefers-reduced-motion: reduce) {
        .monitor-page *, .monitor-page *::before, .monitor-page *::after { animation: none !important; transition: none !important; }
    }
</style>
@endpush

@section('content')

<div class="container-fluid monitor-page py-4 position-relative" style="z-index: 1;">
    
    <header class="monitor-header glass-panel mb-4">
        <div class="monitor-heading">
            <div class="monitor-eyebrow mb-2">Pusat kendali ujian</div>
            <div class="d-flex align-items-center gap-2">
                <span class="live-indicator" aria-hidden="true"></span>
                <h1 class="fw-bold mb-0 text-dark">Live Monitoring</h1>
            </div>
            <p class="monitor-exam-name text-muted mt-2 mb-0">{{ $exam->name }}</p>
            <div class="monitor-token">
                <span class="text-muted small">Token ujian</span>
                <strong class="font-monospace text-primary token-box px-3 py-1 rounded-3">{{ $exam->token }}</strong>
            </div>
        </div>
        <div class="monitor-header-actions">
            <div class="server-status-pill">
                <div class="server-metric">
                    <small>LATENSI</small>
                    <span id="serverLatency" class="fw-bold font-monospace">-- ms</span>
                    <span id="pingDot" class="spinner-grow spinner-grow-sm text-secondary ms-1" style="width: 8px; height: 8px;" aria-hidden="true"></span>
                </div>
                <div class="server-metric">
                    <small>MEMORI</small>
                    <span id="serverMemory" class="fw-bold font-monospace">-- MB</span>
                </div>
                <div class="server-chart"><canvas id="latencyChart" role="img" aria-label="Grafik latensi server"></canvas></div>
            </div>
            <a href="{{ route('admin.cbt.exams.index') }}" class="btn btn-outline-secondary monitor-back rounded-3 px-3"><i class="bi bi-arrow-left me-2"></i>Kembali</a>
        </div>
    </header>

    {{-- Font Awesome Free 5.9.0 icons, CC BY 4.0: https://fontawesome.com/license/free --}}
    <div class="monitor-stats mb-4">
        <div class="monitor-stat">
            <div class="glass-panel stat-card p-3 h-100 d-flex align-items-center border-start border-primary border-4">
                <i class="fas fa-users monitor-stat-glyph text-primary" aria-hidden="true"></i>
                <div>
                    <div class="text-muted small fw-bold">Total Login</div>
                    <h3 class="fw-bold mb-0 text-dark" id="statTotal">0</h3>
                </div>
            </div>
        </div>
        <div class="monitor-stat">
            <div class="glass-panel stat-card p-3 h-100 d-flex align-items-center border-start border-info border-4">
                <i class="fas fa-edit monitor-stat-glyph text-info" aria-hidden="true"></i>
                <div>
                    <div class="text-muted small fw-bold">Mengerjakan</div>
                    <h3 class="fw-bold mb-0 text-dark" id="statOnline">0</h3>
                </div>
            </div>
        </div>
        <div class="monitor-stat">
            <div class="glass-panel stat-card p-3 h-100 d-flex align-items-center border-start border-danger border-4">
                <i class="fas fa-solid fa-wifi monitor-stat-glyph text-danger" aria-hidden="true"></i>
                <div>
                    <div class="text-muted small fw-bold">Koneksi Putus/Idle</div>
                    <h3 class="fw-bold mb-0 text-dark" id="statOffline">0</h3>
                </div>
            </div>
        </div>
        <div class="monitor-stat">
            <div class="glass-panel stat-card p-3 h-100 d-flex align-items-center border-start border-success border-4">
                <i class="fas fa-check-circle monitor-stat-glyph text-success" aria-hidden="true"></i>
                <div>
                    <div class="text-muted small fw-bold">Selesai Ujian</div>
                    <h3 class="fw-bold mb-0 text-dark" id="statFinished">0</h3>
                </div>
            </div>
        </div>
    </div>

    <section class="card glass-panel border-0 rounded-4 overflow-hidden shadow-sm" aria-label="Radar peserta">
    <div class="monitor-toolbar">
        <div class="monitor-toolbar-title">
            <h5 class="mb-0 fw-bold text-dark"><i class="bi bi-radar me-2 text-primary"></i>Radar Peserta</h5>
            <button type="button" class="btn btn-sm btn-warning shadow-sm rounded-pill px-3 fw-bold text-dark" onclick="openBroadcastModal()" title="Kirim pesan ke seluruh peserta yang sedang aktif">
                <i class="bi bi-megaphone-fill me-1"></i> Tegur Semua
            </button>
        </div>
        
        <div class="monitor-controls">
            <div class="monitor-search">
                <i class="bi bi-search text-muted me-2"></i>
                <input type="text" id="searchInput" class="form-control search-input border-0 bg-transparent shadow-none p-1" aria-label="Cari nama atau username peserta" placeholder="Cari nama..." autocomplete="off">
            </div>

            <div class="filter-btn-group" role="group" aria-label="Filter status peserta">
                <input type="radio" class="btn-check" name="filterBtn" id="btnAll" checked onchange="setFilter('all')">
                <label class="btn btn-outline-secondary border-0 text-muted rounded-pill px-3 px-md-4 flex-fill" for="btnAll">Semua</label>

                <input type="radio" class="btn-check" name="filterBtn" id="btnOnline" onchange="setFilter('online')">
                <label class="btn btn-outline-secondary border-0 text-muted rounded-pill px-3 px-md-4 flex-fill" for="btnOnline">Mengerjakan</label>

                <input type="radio" class="btn-check" name="filterBtn" id="btnFinished" onchange="setFilter('finished')">
                <label class="btn btn-outline-secondary border-0 text-muted rounded-pill px-3 px-md-4 flex-fill" for="btnFinished">Selesai</label>
            </div>
        </div>
    </div>


        <div class="card-body p-0">
            <div class="table-responsive monitor-table-wrap">
                <table class="table table-custom mb-0" aria-label="Status dan progres peserta ujian">
                    <thead class="position-sticky top-0" style="z-index: 10;">
                        <tr>
                            <th class="ps-4" style="min-width: 200px;">Nama Santri</th>
                            <th>Status Terkini</th>
                            <th width="30%" style="min-width: 200px;">Progress Pengerjaan</th>
                            <th>Aktivitas Terakhir</th>
                            <th class="text-end pe-4" style="min-width: 130px;">Aksi Peserta</th>
                        </tr>
                    </thead>
                    <tbody id="studentGrid">
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <span class="spinner-border spinner-border-sm me-2 text-primary"></span> 
                                Memuat data radar...
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="monitor-footer"><span id="resultCount">Memuat peserta...</span><span id="syncStatus" role="status" aria-live="polite">Menghubungkan ke server...</span></div>
    </section>
</div>

<dialog id="participantMenu" class="participant-menu" aria-labelledby="participantMenuName">
    <div class="d-flex align-items-start justify-content-between gap-3 mb-2">
        <div><div class="small text-muted mb-1">Kelola peserta</div><div id="participantMenuName" class="participant-menu-name"></div></div>
        <button type="button" class="btn-close" aria-label="Tutup menu peserta" onclick="closeParticipantMenu()"></button>
    </div>
    <button type="button" class="participant-menu-action" data-participant-action="message"><i class="bi bi-chat-dots" aria-hidden="true"></i>Kirim teguran</button>
    <button type="button" class="participant-menu-action" data-participant-action="time"><i class="bi bi-clock-history" aria-hidden="true"></i>Tambah waktu</button>
    <button type="button" class="participant-menu-action" data-participant-action="reopen"><i class="bi bi-unlock" aria-hidden="true"></i>Buka kembali</button>
    <hr class="my-2">
    <button type="button" class="participant-menu-action text-danger" data-participant-action="finish"><i class="bi bi-stop-circle" aria-hidden="true"></i>Paksa selesai</button>
    <button type="button" class="participant-menu-action text-danger" data-participant-action="reset"><i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i>Reset ujian</button>
</dialog>
<form id="participantForceFinishForm" method="POST" hidden>@csrf</form>
<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1100" id="toastContainer"></div>

<div class="modal fade" id="messageModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-white rounded-4 border-0 shadow-lg">
            <div class="modal-header border-bottom-0 pb-0 pt-4 px-4">
                <h5 class="modal-title fw-bold text-dark">
                    <div class="icon-box text-warning d-inline-flex me-2" style="width: 40px; height: 40px; font-size: 1.2rem;">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                    </div>
                    Kirim Teguran
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body px-4 pt-3 pb-4">
                <p class="mb-3 text-dark">Pesan pop-up akan dikirim ke layar ujian santri: <strong id="msgStudentName" class="text-primary">...</strong></p>
                <input type="hidden" id="msgStudentExamId">
                <textarea id="msgContent" class="form-control form-control-lg border shadow-sm bg-light" rows="3" placeholder="Contoh: Harap fokus ke layar dan jangan menoleh ke belakang!" style="resize: none;" required></textarea>
                <div class="mt-3 text-muted d-flex align-items-center" style="font-size: 0.75rem;">
                    <i class="bi bi-info-circle me-1 text-primary"></i> *Pesan terkirim maks. dalam 15 detik sesuai siklus koneksi santri.
                </div>
            </div>
            <div class="modal-footer border-top-0 pt-0 px-4 pb-4">
                <button type="button" class="btn btn-light rounded-pill px-4 shadow-sm border" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-warning rounded-pill fw-bold px-4 shadow-sm text-dark" onclick="submitMessage(this)">
                    Kirim Pesan <i class="bi bi-send ms-1"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="broadcastModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-white rounded-4 border-0 shadow-lg">
            <div class="modal-header border-bottom-0 pb-0 pt-4 px-4">
                <h5 class="modal-title fw-bold text-dark">
                    <div class="icon-box text-warning d-inline-flex me-2" style="width: 40px; height: 40px; font-size: 1.2rem;">
                        <i class="bi bi-megaphone-fill"></i>
                    </div>
                    Tegur Semua Peserta
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body px-4 pt-3 pb-4">
                <p class="mb-3 text-dark">Pesan pop-up akan dikirim ke layar <strong>SEMUA</strong> santri yang belum selesai ujian.</p>
                <textarea id="broadcastContent" class="form-control form-control-lg border shadow-sm bg-light" rows="3" placeholder="Contoh: Waktu ujian tersisa 15 menit, silakan periksa kembali jawaban kalian!" style="resize: none;" required></textarea>
                <div class="mt-3 text-muted d-flex align-items-center" style="font-size: 0.75rem;">
                    <i class="bi bi-info-circle me-1 text-primary"></i> *Pesan terkirim maks. dalam 15 detik sesuai siklus koneksi santri.
                </div>
            </div>
            <div class="modal-footer border-top-0 pt-0 px-4 pb-4">
                <button type="button" class="btn btn-light rounded-pill px-4 shadow-sm border" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-warning rounded-pill fw-bold px-4 shadow-sm text-dark" onclick="submitBroadcast(this)">
                    Kirim ke Semua <i class="bi bi-send ms-1"></i>
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    let previousStates = {};
    let allStudentsData = []; // Menyimpan data master dari API
    let currentFilter = 'all'; // State untuk Filter Status
    let currentSearchQuery = ''; // State untuk Filter Pencarian
    let managedStudentId = null;
    const participantMenu = document.getElementById('participantMenu');

    function escapeMonitorHtml(value) {
        return String(value).replace(/[&<>"']/g, character => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[character]));
    }

    function managedStudent() {
        return allStudentsData.find(student => String(student.id) === managedStudentId);
    }

    function managedTrigger() {
        return Array.from(document.querySelectorAll('[data-manage-id]')).find(button => button.dataset.manageId === managedStudentId);
    }

    function positionParticipantMenu() {
        if (!participantMenu.open || window.innerWidth < 768) return;
        const trigger = managedTrigger();
        if (!trigger) return;
        const rect = trigger.getBoundingClientRect();
        const width = participantMenu.offsetWidth;
        const height = participantMenu.offsetHeight;
        const top = rect.bottom + 8 + height <= window.innerHeight - 12 ? rect.bottom + 8 : rect.top - height - 8;
        participantMenu.style.left = Math.max(12, Math.min(rect.right - width, window.innerWidth - width - 12)) + 'px';
        participantMenu.style.top = Math.max(12, Math.min(top, window.innerHeight - height - 12)) + 'px';
    }

    function syncParticipantMenu() {
        if (!participantMenu.open) return;
        const student = managedStudent();
        const trigger = managedTrigger();
        if (!student || !trigger) {
            closeParticipantMenu();
            return;
        }
        document.getElementById('participantMenuName').textContent = student.name;
        trigger.setAttribute('aria-expanded', 'true');
        participantMenu.querySelectorAll('[data-participant-action]').forEach(button => {
            const action = button.dataset.participantAction;
            button.hidden = action === 'reopen' ? student.status !== 'finished' : ['message', 'time', 'finish'].includes(action) && student.status === 'finished';
        });
        if (document.activeElement.hidden) participantMenu.querySelector('.btn-close').focus();
        positionParticipantMenu();
    }

    function closeParticipantMenu() {
        const trigger = managedTrigger();
        participantMenu.close();
        if (trigger) {
            trigger.setAttribute('aria-expanded', 'false');
            trigger.focus({ preventScroll: true });
        }
        managedStudentId = null;
    }

    document.getElementById('studentGrid').addEventListener('click', event => {
        const trigger = event.target.closest('[data-manage-id]');
        if (!trigger) return;
        managedStudentId = trigger.dataset.manageId;
        participantMenu.showModal();
        syncParticipantMenu();
        participantMenu.querySelector('.btn-close').focus();
    });

    participantMenu.addEventListener('cancel', event => {
        event.preventDefault();
        closeParticipantMenu();
    });
    participantMenu.addEventListener('click', event => {
        if (event.target === participantMenu) {
            const rect = participantMenu.getBoundingClientRect();
            if (event.clientX < rect.left || event.clientX > rect.right || event.clientY < rect.top || event.clientY > rect.bottom) closeParticipantMenu();
            return;
        }
        const button = event.target.closest('[data-participant-action]');
        if (!button) return;
        const student = managedStudent();
        if (!student) { closeParticipantMenu(); return; }
        const action = button.dataset.participantAction;
        const finished = student.status === 'finished';
        if ((finished && ['message', 'time', 'finish'].includes(action)) || (!finished && action === 'reopen')) { syncParticipantMenu(); return; }
        closeParticipantMenu();
        if (action === 'message') openMessageModal(student.id, student.name);
        if (action === 'time' || action === 'reopen') openReopenModal(student.id, escapeMonitorHtml(student.name), finished);
        if (action === 'reset') confirmResetAttempt(student.id, escapeMonitorHtml(student.name));
        if (action === 'finish') {
            const form = document.getElementById('participantForceFinishForm');
            form.action = `/admin/cbt/exams/{{ $exam->id }}/force-finish/${encodeURIComponent(student.id)}`;
            confirmForceFinish(form, escapeMonitorHtml(student.name));
        }
    });
    window.addEventListener('resize', positionParticipantMenu);
    window.addEventListener('scroll', positionParticipantMenu, true);

    // --- Inisialisasi Chart.js Server Realtime ---
    let latencyData = Array(15).fill(0);
    let latencyLabels = Array(15).fill('');
    let serverChart;

    function initChart() {
        if (typeof Chart === 'undefined') return;
        const ctx = document.getElementById('latencyChart').getContext('2d');
        serverChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: latencyLabels,
                datasets: [{
                    data: latencyData,
                    borderColor: '#0d6efd',
                    backgroundColor: 'rgba(13, 110, 253, 0.2)',
                    borderWidth: 2,
                    tension: 0.4,
                    pointRadius: 0,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false }, tooltip: { enabled: false } },
                scales: {
                    x: { display: false },
                    y: { display: false, min: 0 }
                },
                animation: { duration: 400 }
            }
        });
    }

    function updateChartData(latency) {
        latencyData.push(latency);
        latencyLabels.push('');
        if (latencyData.length > 15) {
            latencyData.shift();
            latencyLabels.shift();
        }
        if (serverChart) serverChart.update();
    }

    // --- Event Listener untuk Input Pencarian ---
    document.getElementById('searchInput').addEventListener('input', function(e) {
        currentSearchQuery = e.target.value.toLowerCase().trim();
        renderTable(); // Render ulang tabel saat pengguna mengetik
    });

    // --- Fungsi Update State Filter Status ---
    function setFilter(filterType) {
        currentFilter = filterType;
        renderTable(); // Render ulang tabel saat tombol filter diklik
    }

    function confirmForceFinish(form, studentName) {
        Swal.fire({
            title: 'Paksa Selesai?',
            html: `Sesi ujian <b>${studentName}</b> akan dihentikan paksa dan jawaban akan dikunci.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Paksa Selesai',
            cancelButtonText: 'Batal',
            customClass: { confirmButton: 'rounded-pill px-4', cancelButton: 'rounded-pill px-4' }
        }).then((result) => {
            if (result.isConfirmed) form.submit();
        });
    }

    function showToast(message, type = 'success') {
        const audio = new Audio('https://assets.mixkit.co/active_storage/sfx/2869/2869-preview.mp3');
        audio.play().catch(e => console.log('Autoplay dicegah:', e));

        const bgClass = type === 'success' ? 'bg-success' : (type === 'danger' ? 'bg-danger' : 'bg-info');
        const icon = type === 'success' ? 'bi-check-circle' : (type === 'danger' ? 'bi-exclamation-octagon' : 'bi-info-circle');
        const toastId = 'toast-' + Math.random().toString(36).substr(2, 9);
        
        const toastHTML = `
            <div id="${toastId}" class="toast align-items-center text-white ${bgClass} border-0 shadow-lg rounded-4 mb-2" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="d-flex p-1">
                    <div class="toast-body fw-medium d-flex align-items-center">
                        <i class="bi ${icon} me-2 fs-5"></i> <span>${message}</span>
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            </div>
        `;
        document.getElementById('toastContainer').insertAdjacentHTML('beforeend', toastHTML);
        const toastElement = document.getElementById(toastId);
        new bootstrap.Toast(toastElement, { delay: 6000 }).show();
        toastElement.addEventListener('hidden.bs.toast', () => toastElement.remove());
    }

    // --- Render Tabel Berdasarkan Data, Status, dan Pencarian ---
    function renderTable() {
        let html = '';
        
        let filteredStudents = allStudentsData.filter(student => {
            // 1. Filter by Status
            let matchStatus = true;
            if (currentFilter === 'online') matchStatus = student.status !== 'finished';
            if (currentFilter === 'finished') matchStatus = student.status === 'finished';
            
            // 2. Filter by Search Query (Mencari di Nama atau Username)
            let matchSearch = true;
            if (currentSearchQuery !== '') {
                matchSearch = student.name.toLowerCase().includes(currentSearchQuery) || 
                              student.username.toLowerCase().includes(currentSearchQuery);
            }

            return matchStatus && matchSearch;
        });

        if(filteredStudents.length === 0) {
            html = `<tr><td colspan="5" class="text-center py-5 text-muted"><i class="bi bi-people d-block fs-1 mb-3" aria-hidden="true"></i><strong class="d-block text-dark mb-1">${allStudentsData.length ? 'Peserta tidak ditemukan' : 'Belum ada peserta'}</strong>${allStudentsData.length ? 'Coba nama lain atau ubah filter status.' : 'Peserta akan muncul setelah login ke ujian.'}</td></tr>`;
        } else {
            filteredStudents.forEach(student => {
                let badgeClass = `bg-${student.status_color} bg-opacity-10 text-${student.status_color} border border-${student.status_color}`;

                html += `
                    <tr>
                        <td class="ps-4">
                            <div class="fw-bold text-dark">${student.name}</div>
                            <div class="small font-monospace text-muted mt-1"><i class="bi bi-person-badge"></i> ${student.username}</div>
                        </td>
                        <td data-label="Status terkini">
                            <span class="badge ${badgeClass} rounded-pill px-3 py-2 fw-medium shadow-sm" style="backdrop-filter: blur(5px);">
                                ${student.is_offline && student.status !== 'finished' ? '<i class="bi bi-wifi-off me-1"></i>' : '<i class="bi bi-circle-fill small me-1" style="font-size:8px;"></i>'} 
                                ${student.status_text}
                            </span>
                        </td>
                        <td data-label="Progres pengerjaan">
                            <div class="d-flex justify-content-between small mb-2 fw-medium text-muted">
                                <span>${student.answered} dijawab</span>
                                <span>${student.total_q} soal</span>
                            </div>
                            <div class="progress progress-slim" role="progressbar" aria-label="Progres pengerjaan" aria-valuenow="${student.progress}" aria-valuemin="0" aria-valuemax="100">
                                <div class="progress-bar bg-${student.status_color}" style="width: ${student.progress}%"></div>
                            </div>
                        </td>
                        <td data-label="Aktivitas terakhir">
                            <div class="small text-muted"><i class="bi bi-clock-history me-1"></i> ${student.last_active}</div>
                        </td>
                        <td class="text-end pe-4" data-label="Aksi peserta">
                            <div class="participant-actions">
                                <button type="button" class="btn btn-sm btn-outline-primary rounded-3 px-3" data-manage-id="${student.id}" aria-haspopup="dialog" aria-controls="participantMenu" aria-expanded="false" aria-label="Kelola ${escapeMonitorHtml(student.name)}">
                                    Kelola <i class="bi bi-chevron-down ms-2" aria-hidden="true"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                `;
            });
        }

        document.getElementById('studentGrid').innerHTML = html;
        document.getElementById('resultCount').textContent = `${filteredStudents.length} dari ${allStudentsData.length} peserta ditampilkan`;
        syncParticipantMenu();
    }

    // --- Fetch Data dari API ---
    function fetchMonitorData() {
        const dot = document.getElementById('pingDot');
        dot.classList.add('text-warning');

        fetch('{{ route('admin.cbt.exams.monitor.api', $exam->id) }}')
            .then(response => {
                if (!response.ok) throw new Error('Gagal mengambil data monitor');
                return response.json();
            })
            .then(data => {
                // UPDATE SERVER
                const latencyEl = document.getElementById('serverLatency');
                latencyEl.innerText = data.server.latency + ' ms';
                
                dot.className = 'spinner-grow spinner-grow-sm ms-1 ms-sm-2 ';
                if(data.server.latency < 500) dot.className += 'text-success';
                else if(data.server.latency < 1000) dot.className += 'text-warning';
                else dot.className += 'text-danger';

                document.getElementById('serverMemory').innerText = data.server.memory + ' MB';
                
                // Update realtime graphic
                updateChartData(data.server.latency);

                // UPDATE STATS
                document.getElementById('statTotal').innerText = data.stats.total;
                document.getElementById('statOnline').innerText = data.stats.online;
                document.getElementById('statOffline').innerText = data.stats.offline;
                document.getElementById('statFinished').innerText = data.stats.finished;

                // Simpan Data Ke Global Variable
                allStudentsData = data.students;

                // Check Notifikasi Toast Tanpa Pengaruh Filter
                allStudentsData.forEach(student => {
                    let oldState = previousStates[student.id];
                    if (oldState) {
                        if (oldState.status !== 'finished' && student.status === 'finished') showToast(`${student.name} telah MENYELESAIKAN ujian.`, 'success');
                        if (!oldState.is_offline && student.is_offline && student.status !== 'finished') showToast(`Peringatan: Koneksi ${student.name} TERPUTUS!`, 'danger');
                        if (oldState.is_offline && !student.is_offline && student.status !== 'finished') showToast(`${student.name} kembali ONLINE.`, 'info');
                    }
                    previousStates[student.id] = student;
                });

                // Eksekusi fungsi Render Tabel
                renderTable();
                document.getElementById('syncStatus').textContent = 'Diperbarui ' + new Date().toLocaleTimeString('id-ID') + ' · Otomatis setiap 10 detik';
                document.getElementById('syncStatus').classList.remove('text-danger');
            })
            .catch(error => {
                dot.className = 'spinner-grow spinner-grow-sm ms-1 ms-sm-2 text-danger';
                document.getElementById('syncStatus').textContent = 'Pembaruan gagal. Mencoba lagi dalam 10 detik.';
                document.getElementById('syncStatus').classList.add('text-danger');
            });
    }

    document.addEventListener("DOMContentLoaded", function() {
        initChart(); 
        fetchMonitorData();
        setInterval(fetchMonitorData, 10000);
    });

    function openMessageModal(studentExamId, studentName) {
        document.getElementById('msgStudentExamId').value = studentExamId;
        document.getElementById('msgStudentName').innerText = studentName;
        document.getElementById('msgContent').value = '';
        new bootstrap.Modal(document.getElementById('messageModal')).show();
    }

    function submitMessage(btn) {
        const studentExamId = document.getElementById('msgStudentExamId').value;
        const message = document.getElementById('msgContent').value;


        if(message.trim() === '') {
            Swal.fire({ icon: 'warning', title: 'Oops...', text: 'Pesan tidak boleh kosong!', timer: 2000, showConfirmButton: false });
            return; 
        }

        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Mengirim...';

        fetch(`/admin/cbt/exams/{{ $exam->id }}/send-message/${studentExamId}`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: JSON.stringify({ message: message })
        })
        .then(res => res.json())
        .then(data => {
            bootstrap.Modal.getInstance(document.getElementById('messageModal')).hide();
            showToast(data.msg, 'success');
            btn.disabled = false;
            btn.innerHTML = 'Kirim Pesan <i class="bi bi-send ms-1"></i>';
        }).catch(err => {
            btn.disabled = false;
            btn.innerHTML = 'Kirim Pesan <i class="bi bi-send ms-1"></i>';
            showToast('Gagal mengirim pesan.', 'danger');
        });
    }

    function openBroadcastModal() {
        document.getElementById('broadcastContent').value = '';
        new bootstrap.Modal(document.getElementById('broadcastModal')).show();
    }

    function submitBroadcast(btn) {
        const message = document.getElementById('broadcastContent').value;


        if(message.trim() === '') {
            Swal.fire({ icon: 'warning', title: 'Oops...', text: 'Pesan tidak boleh kosong!', timer: 2000, showConfirmButton: false });
            return; 
        }

        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Mengirim...';

        fetch(`/admin/cbt/exams/{{ $exam->id }}/send-message-all`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: JSON.stringify({ message: message })
        })
        .then(res => res.json())
        .then(data => {
            bootstrap.Modal.getInstance(document.getElementById('broadcastModal')).hide();
            showToast(data.msg, 'success');
            btn.disabled = false;
            btn.innerHTML = 'Kirim ke Semua <i class="bi bi-send ms-1"></i>';
        }).catch(err => {
            btn.disabled = false;
            btn.innerHTML = 'Kirim ke Semua <i class="bi bi-send ms-1"></i>';
            showToast('Gagal mengirim pesan.', 'danger');
        });
    }

    function openReopenModal(studentExamId, studentName, isFinished) {
        Swal.fire({
            title: isFinished ? 'Buka Kembali Ujian?' : 'Tambah Waktu Ujian?',
            html: `
                <p class="small text-muted mb-3">
                    ${isFinished
                        ? `Sesi ujian <b>${studentName}</b> akan dibuka kembali (jawaban sebelumnya tetap tersimpan).`
                        : `Tambahkan waktu pengerjaan untuk <b>${studentName}</b>.`}
                </p>
                <label class="form-label small fw-bold">Tambahan Waktu (Menit)</label>
            `,
            input: 'number',
            inputValue: 15,
            inputAttributes: { min: 1, max: 240, step: 1 },
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#0d6efd',
            confirmButtonText: isFinished ? 'Ya, Buka Kembali' : 'Ya, Tambah Waktu',
            cancelButtonText: 'Batal',
            customClass: { confirmButton: 'rounded-pill px-4', cancelButton: 'rounded-pill px-4' },
            inputValidator: (value) => {
                if (!value || value < 1 || value > 240) {
                    return 'Masukkan tambahan waktu antara 1 hingga 240 menit!';
                }
            }
        }).then((result) => {
            if (!result.isConfirmed) return;

            fetch(`/admin/cbt/exams/{{ $exam->id }}/reopen/${studentExamId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ extra_minutes: parseInt(result.value, 10) })
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    showToast(data.msg, 'success');
                    fetchMonitorData();
                } else {
                    showToast(data.message || 'Gagal membuka kembali ujian.', 'danger');
                }
            })
            .catch(() => showToast('Terjadi kesalahan jaringan.', 'danger'));
        });
    }

    function confirmResetAttempt(studentExamId, studentName) {
        Swal.fire({
            title: 'Reset Ulang Ujian?',
            html: `Seluruh jawaban dan riwayat sesi <b>${studentName}</b> pada ujian ini akan <b>DIHAPUS PERMANEN</b> agar santri dapat mengulang dari awal.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Reset Ulang',
            cancelButtonText: 'Batal',
            customClass: { confirmButton: 'rounded-pill px-4', cancelButton: 'rounded-pill px-4' }
        }).then((result) => {
            if (!result.isConfirmed) return;

            fetch(`/admin/cbt/exams/{{ $exam->id }}/reset-attempt/${studentExamId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    showToast(data.msg, 'info');
                    fetchMonitorData();
                } else {
                    showToast(data.message || 'Gagal mereset sesi ujian.', 'danger');
                }
            })
            .catch(() => showToast('Terjadi kesalahan jaringan.', 'danger'));
        });
    }
</script>
@endpush
