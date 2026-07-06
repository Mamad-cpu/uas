<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Bootstrap CSS for preview page layout -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f1f5f9;
            margin: 0;
            padding: 0;
            color: #1e293b;
        }
        /* Sticky Top Control Bar */
        .control-bar {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(0, 0, 0, 0.08);
            padding: 12px 24px;
        }
        .paper-container {
            display: flex;
            justify-content: center;
            padding: 40px 20px;
        }
        /* Paper A4 Simulation Page */
        .paper {
            background: #ffffff;
            width: 210mm;
            min-height: 297mm;
            padding: 20mm;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.05), 0 0 0 1px rgba(0, 0, 0, 0.02);
            border-radius: 8px;
            position: relative;
            box-sizing: border-box;
        }
        
        .preview-header {
            background: linear-gradient(135deg, #4f46e5, #8b5cf6);
            color: #ffffff !important;
            padding: 24px 30px;
            border-radius: 8px;
            margin-bottom: 24px;
        }
        .preview-header td, .preview-header div, .preview-header span {
            color: #ffffff !important;
        }
        .brand-name {
            font-size: 22px;
            font-weight: bold;
            letter-spacing: -0.5px;
        }
        .brand-sub {
            font-size: 11px;
            opacity: 0.85;
            margin-top: 4px;
        }
        .divider {
            border: none;
            border-top: 2px solid #e2e8f0;
            margin-bottom: 20px;
        }
        .section-label {
            font-size: 11px;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 700;
            margin-bottom: 10px;
        }
        .summary-box {
            background: #f8fafc;
            border-radius: 8px;
            padding: 12px;
            text-align: center;
            border: 1px solid #e2e8f0;
        }
        .summary-title {
            font-size: 10px;
            color: #64748b;
            font-weight: 600;
            text-transform: uppercase;
        }
        .summary-value {
            font-size: 18px;
            font-weight: 800;
            margin-top: 2px;
        }
        .table-document {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
            margin-top: 10px;
            margin-bottom: 24px;
        }
        .table-document th {
            background-color: #4f46e5;
            color: white;
            padding: 10px 12px;
            font-weight: 600;
            text-align: left;
            font-size: 11px;
            text-transform: uppercase;
        }
        .table-document td {
            padding: 10px 12px;
            border-bottom: 1px solid #e2e8f0;
        }
        .table-document tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .badge-aktif {
            background: #dcfce7;
            color: #15803d;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
        }
        .badge-nonaktif {
            background: #fee2e2;
            color: #b91c1c;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
        }

        /* PRINT STYLING */
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                background-color: #ffffff !important;
            }
            .paper-container {
                padding: 0 !important;
            }
            .paper {
                box-shadow: none !important;
                border: none !important;
                padding: 0 !important;
                width: 100% !important;
                margin: 0 !important;
            }
            @page {
                size: A4 portrait;
                margin: 15mm;
            }
        }
    </style>
</head>
<body>

    <!-- STICKY CONTROL BAR (NO PRINT) -->
    <div class="control-bar no-print">
        <div class="container-fluid d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <button onclick="window.close()" class="btn btn-outline-secondary px-3" style="border-radius: 10px;">
                    <i class="bi bi-x-lg me-1"></i> Tutup
                </button>
            </div>
            <h6 class="mb-0 fw-bold d-none d-md-block text-secondary">
                <i class="bi bi-eye-fill text-primary me-2"></i> Pratinjau Cetak Daftar Layanan
            </h6>
            <div class="d-flex gap-2">
                <button onclick="window.print()" class="btn btn-primary px-3" style="border-radius: 10px; background: linear-gradient(135deg, #4f46e5, #6366f1); border: none;">
                    <i class="bi bi-printer-fill me-1"></i> Cetak
                </button>
                <a href="<?= base_url('/layanan/pdf?download=true') ?>" class="btn btn-danger px-3" style="border-radius: 10px;">
                    <i class="bi bi-file-earmark-pdf-fill me-1"></i> Download PDF
                </a>
            </div>
        </div>
    </div>

    <!-- DOCUMENT CONTAINER -->
    <div class="paper-container">
        <div class="paper">
            <?php
                $totalLayanan  = count($layanan);
                $totalAktif    = count(array_filter($layanan, fn($l) => $l['status_layanan'] === 'aktif'));
                $totalNonaktif = $totalLayanan - $totalAktif;
                $avgHarga      = $totalLayanan > 0 ? array_sum(array_column($layanan, 'tarif')) / $totalLayanan : 0;
            ?>

            <!-- HEADER -->
            <div class="preview-header">
                <table style="width:100%; border:none; background:transparent;">
                    <tr>
                        <td style="color:white; padding:0; border:none; vertical-align: middle;">
                            <div class="brand-name">&#9901; AromaFresh Laundry</div>
                            <div class="brand-sub">Sistem Manajemen Laundry Profesional</div>
                        </td>
                        <td style="text-align:right; color:white; padding:0; font-size:11px; opacity:0.95; border:none; vertical-align: middle;">
                            <div style="font-size:14px; font-weight:bold; margin-bottom:4px;">DAFTAR PRODUK JASA LAUNDRY</div>
                            <div>Tanggal Cetak: <?= date('d F Y, H:i') ?> WIB</div>
                            <div>Dicetak oleh: <?= esc(session()->get('user_nama') ?? 'Admin') ?></div>
                        </td>
                    </tr>
                </table>
            </div>

            <!-- SUMMARY BOXES -->
            <div class="section-label">Ringkasan Data</div>
            <div class="row g-3 mb-4">
                <div class="col-3">
                    <div class="summary-box" style="border-left: 4px solid #4f46e5;">
                        <div class="summary-title" style="color: #4f46e5;">Total Layanan</div>
                        <div class="summary-value" style="color: #4f46e5;"><?= $totalLayanan ?></div>
                    </div>
                </div>
                <div class="col-3">
                    <div class="summary-box" style="border-left: 4px solid #15803d;">
                        <div class="summary-title" style="color: #15803d;">Layanan Aktif</div>
                        <div class="summary-value" style="color: #15803d;"><?= $totalAktif ?></div>
                    </div>
                </div>
                <div class="col-3">
                    <div class="summary-box" style="border-left: 4px solid #b91c1c;">
                        <div class="summary-title" style="color: #b91c1c;">Layanan Nonaktif</div>
                        <div class="summary-value" style="color: #b91c1c;"><?= $totalNonaktif ?></div>
                    </div>
                </div>
                <div class="col-3">
                    <div class="summary-box" style="border-left: 4px solid #0284c7;">
                        <div class="summary-title" style="color: #0284c7;">Rata-rata Harga</div>
                        <div class="summary-value" style="color: #0284c7; font-size: 12px; padding-top: 4px;">Rp <?= number_format($avgHarga, 0, ',', '.') ?></div>
                    </div>
                </div>
            </div>

            <hr class="divider">

            <!-- MAIN TABLE -->
            <div class="section-label">Detail Layanan</div>
            <table class="table-document">
                <thead>
                    <tr>
                        <th style="width: 5%;">No</th>
                        <th style="width: 25%;">Nama Layanan</th>
                        <th style="width: 35%;">Deskripsi</th>
                        <th style="width: 15%;">Harga</th>
                        <th style="width: 10%;">Satuan</th>
                        <th style="width: 10%;">Estimasi</th>
                        <th style="width: 10%; text-align: center;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($layanan as $item) : ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td style="font-weight: 600;"><?= esc($item['nama_paket']) ?></td>
                            <td><?= esc($item['keterangan'] ?? '-') ?></td>
                            <td style="font-weight: 700; color: #4f46e5;">Rp <?= number_format($item['tarif'], 0, ',', '.') ?></td>
                            <td><?= esc($item['satuan_hitung']) ?></td>
                            <td><?= $item['durasi_jam'] ?> jam</td>
                            <td style="text-align: center;">
                                <span class="badge-<?= $item['status_layanan'] ?>">
                                    <?= ucfirst($item['status_layanan']) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <!-- FOOTER -->
            <div class="d-flex align-items-center justify-content-between mt-5 pt-3" style="border-top: 1px solid #e2e8f0; font-size: 11px; color: #94a3b8;">
                <div>Dokumen ini digenerate otomatis oleh sistem AromaFresh Laundry</div>
                <div class="fw-bold" style="color: #4f46e5;">AromaFresh &copy; <?= date('Y') ?></div>
            </div>
        </div>
    </div>

</body>
</html>
