<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>



<!-- FLASH MESSAGE -->
<?php if (session()->getFlashdata('success')) : ?>
    <div class="alert alert-success animate-fadeInUp" role="alert">
        <i class="bi bi-check-circle-fill fs-5"></i>
        <?= session()->getFlashdata('success') ?>
    </div>
<?php endif; ?>
<?php if (session()->getFlashdata('error')) : ?>
    <div class="alert alert-danger animate-fadeInUp" role="alert">
        <i class="bi bi-exclamation-triangle-fill fs-5"></i>
        <?= session()->getFlashdata('error') ?>
    </div>
<?php endif; ?>
<div class="row g-4">
    <!-- LEFT COLUMN (col-lg-8) -->
    <div class="col-lg-8 d-flex flex-column gap-4">
        <!-- 1. GREETING BANNER -->
        <div class="card border-0 text-white animate-fadeInUp animate-delay-1" style="background: var(--primary-gradient); overflow: hidden; position: relative;">
            <div style="position: absolute; right: -20px; top: -20px; width: 180px; height: 180px; background: rgba(255,255,255,0.08); border-radius: 50%;"></div>
            <div style="position: absolute; right: 100px; bottom: -50px; width: 120px; height: 120px; background: rgba(255,255,255,0.05); border-radius: 50%;"></div>
            
            <div class="card-body p-4 d-flex align-items-center justify-content-between">
                <div>
                    <h3 class="fw-extrabold mb-1" style="font-weight: 800; letter-spacing: -0.5px;">Halo, <?= esc(session()->get('user_nama') ?? 'Rekan Kerja') ?>! 👋</h3>
                    <p class="mb-0 text-white-50" style="font-size: 0.9rem; max-width: 500px; opacity: 0.9;">
                        AromaFresh Laundry siap melayani pelanggan hari ini. Selalu berikan pelayanan terbaik untuk kepuasan member kita!
                    </p>
                </div>
                <div class="d-none d-md-block fs-1 opacity-75 animate-bounce" style="padding-right: 15px;">
                    <i class="bi bi-stars text-warning"></i>
                </div>
            </div>
        </div>

        <!-- 2. STATUS PESANAN (3 INDIVIDUAL CARDS) -->
        <div>
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h6 class="mb-0 fw-bold text-secondary text-uppercase tracking-wider" style="font-size: 0.78rem; letter-spacing: 0.5px; padding-left: 2px;">Monitoring Cucian</h6>
            </div>
            <div class="row g-3">
                <!-- Card 1: Antrean -->
                <div class="col-md-4 animate-fadeInUp animate-delay-2" style="opacity:0">
                    <div class="card shadow-sm">
                        <div class="card-body p-3 d-flex align-items-center justify-content-between">
                            <div>
                                <span class="text-secondary fw-semibold" style="font-size: 0.78rem;">Antrean</span>
                                <h3 class="fw-bold mt-1 mb-0 text-warning" style="font-size: 1.6rem;"><?= $statusAntrian ?></h3>
                            </div>
                            <div class="rounded-3 p-2 bg-warning-subtle text-warning" style="background: rgba(245, 158, 11, 0.08) !important; color: #ea580c !important;">
                                <i class="bi bi-hourglass-split fs-4"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Card 2: Proses -->
                <div class="col-md-4 animate-fadeInUp animate-delay-2" style="opacity:0">
                    <div class="card shadow-sm">
                        <div class="card-body p-3 d-flex align-items-center justify-content-between">
                            <div>
                                <span class="text-secondary fw-semibold" style="font-size: 0.78rem;">Sedang Dicuci</span>
                                <h3 class="fw-bold mt-1 mb-0 text-primary" style="font-size: 1.6rem; color: #4f46e5 !important;"><?= $statusProses ?></h3>
                            </div>
                            <div class="rounded-3 p-2 bg-primary-subtle text-primary" style="background: rgba(79, 70, 229, 0.08) !important; color: #4f46e5 !important;">
                                <i class="bi bi-water fs-4"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Card 3: Selesai -->
                <div class="col-md-4 animate-fadeInUp animate-delay-2" style="opacity:0">
                    <div class="card shadow-sm">
                        <div class="card-body p-3 d-flex align-items-center justify-content-between">
                            <div>
                                <span class="text-secondary fw-semibold" style="font-size: 0.78rem;">Siap Diambil</span>
                                <h3 class="fw-bold mt-1 mb-0 text-success" style="font-size: 1.6rem; color: #16a34a !important;"><?= $statusSelesai ?></h3>
                            </div>
                            <div class="rounded-3 p-2 bg-success-subtle text-success" style="background: rgba(22, 163, 74, 0.08) !important; color: #16a34a !important;">
                                <i class="bi bi-check-all fs-4"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. RECENT TRANSACTIONS -->
        <div class="card animate-fadeInUp animate-delay-3" style="opacity:0">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h6 class="mb-0 fw-bold d-flex align-items-center">
                    <i class="bi bi-clock-history me-2 text-primary"></i>
                    Pesanan Terakhir
                </h6>
                <a href="<?= base_url('/pesanan') ?>" class="text-decoration-none text-primary" style="font-size: 0.82rem; font-weight: 600;">
                    Lihat Semua <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="card-body p-0">
                <?php if (empty($pesananTerakhir)) : ?>
                    <div class="empty-state py-4">
                        <i class="bi bi-inbox" style="font-size: 2.5rem;"></i>
                        <h6 class="text-secondary mt-3">Belum ada pesanan masuk sama sekali.</h6>
                    </div>
                <?php else : ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>Nota</th>
                                    <th>Member</th>
                                    <th>Total Tagihan</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($pesananTerakhir as $trx) : ?>
                                    <tr>
                                        <td><span class="fw-semibold text-primary"><?= esc($trx['nomor_invoice']) ?></span></td>
                                        <td><?= esc($trx['nama_member'] ?? '-') ?></td>
                                        <td><span class="price-tag">Rp <?= number_format($trx['total_tagihan'], 0, ',', '.') ?></span></td>
                                        <?php
                                            $statusText = [
                                                'antrian' => 'Antrean',
                                                'proses'  => 'Sedang Dicuci',
                                                'selesai' => 'Siap Diambil',
                                                'diambil' => 'Sudah Diambil'
                                            ];
                                        ?>
                                        <td><span class="badge-status badge-<?= $trx['status_laundry'] ?>"><?= $statusText[$trx['status_laundry']] ?? ucfirst($trx['status_laundry']) ?></span></td>
                                        <td class="text-secondary"><?= date('d M Y', strtotime($trx['tgl_terima'])) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- RIGHT COLUMN (col-lg-4) -->
    <div class="col-lg-4 d-flex flex-column gap-4">
        <!-- 1. QUICK ACTIONS -->
        <div class="card animate-fadeInUp animate-delay-2" style="opacity:0">
            <div class="card-header">
                <h6 class="mb-0 fw-bold"><i class="bi bi-lightning-charge-fill me-2 text-warning"></i>Aksi Cepat</h6>
            </div>
            <div class="card-body d-flex flex-column gap-2" style="padding: 20px 24px;">
                <a href="<?= base_url('/layanan') ?>" class="btn btn-primary-gradient w-100 justify-content-center">
                    <i class="bi bi-cart-plus-fill"></i> Tambah Pesanan Baru
                </a>
                <a href="<?= base_url('/member/create') ?>" class="btn btn-outline-secondary w-100 justify-content-center" style="border-radius: 12px; font-weight: 600; padding: 11px 24px; font-size: 0.88rem;">
                    <i class="bi bi-person-plus-fill me-1"></i> Daftarkan Member Baru
                </a>
            </div>
        </div>

        <!-- 2. STATS OVERVIEW -->
        <div class="d-flex flex-column gap-3">
            <h6 class="mb-0 fw-bold text-secondary text-uppercase tracking-wider" style="font-size: 0.78rem; letter-spacing: 0.5px; padding-left: 4px;">Informasi Ringkas</h6>
            
            <div class="row g-3">
                <?php 
                    $isAdmin = (session()->get('user_role') === 'admin');
                    $colClass = $isAdmin ? 'col-sm-6 col-lg-12' : 'col-12';
                ?>
                <div class="<?= $colClass ?> animate-fadeInUp animate-delay-3" style="opacity:0">
                    <div class="stat-card stat-purple">
                        <div class="stat-icon"><i class="bi bi-people-fill"></i></div>
                        <div class="stat-value"><?= $totalMember ?></div>
                        <div class="stat-label">Member Terdaftar</div>
                    </div>
                </div>
                <div class="<?= $colClass ?> animate-fadeInUp animate-delay-3" style="opacity:0">
                    <div class="stat-card stat-blue">
                        <div class="stat-icon"><i class="bi bi-receipt"></i></div>
                        <div class="stat-value"><?= $pesananHariIni ?></div>
                        <div class="stat-label">Pesanan Hari Ini</div>
                    </div>
                </div>
                <?php if ($isAdmin) : ?>
                    <div class="col-sm-6 col-lg-12 animate-fadeInUp animate-delay-4" style="opacity:0">
                        <div class="stat-card stat-green">
                            <div class="stat-icon"><i class="bi bi-cash-stack"></i></div>
                            <div class="stat-value" style="font-size: 1.6rem;">Rp <?= number_format($pendapatanBulanIni, 0, ',', '.') ?></div>
                            <div class="stat-label">Pemasukan Bulan Ini</div>
                        </div>
                    </div>
                <?php endif; ?>
                <div class="<?= $colClass ?> animate-fadeInUp animate-delay-4" style="opacity:0">
                    <div class="stat-card stat-orange">
                        <div class="stat-icon"><i class="bi bi-tags-fill"></i></div>
                        <div class="stat-value"><?= $totalLayananAktif ?></div>
                        <div class="stat-label">Layanan Aktif</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // Auto-hide flash messages
    setTimeout(function() {
        document.querySelectorAll('.alert').forEach(function(alert) {
            alert.style.transition = 'opacity 0.5s ease';
            alert.style.opacity = '0';
            setTimeout(function() { alert.remove(); }, 500);
        });
    }, 4000);
</script>
<?= $this->endSection() ?>
