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
    <!-- Bootstrap CSS for layout -->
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
        
        .brand-name {
            color: #0d9488;
            font-size: 24px;
            font-weight: 800;
            margin: 0;
            letter-spacing: -0.5px;
        }
        .brand-sub {
            color: #64748b;
            font-size: 11px;
            margin-top: 4px;
            font-weight: 500;
        }
        .invoice-label {
            font-size: 20px;
            font-weight: 800;
            color: #1e293b;
        }
        .invoice-num {
            color: #0d9488;
            font-weight: 700;
            font-size: 16px;
        }
        .divider {
            border: none;
            border-top: 2px solid #0d9488;
            margin: 20px 0;
        }
        
        .info-table {
            width: 100%;
            margin-bottom: 30px;
        }
        .info-table td {
            padding: 4px 0;
            vertical-align: top;
            font-size: 13px;
        }
        .info-table .label {
            color: #64748b;
            width: 120px;
        }
        .info-table .value {
            font-weight: 600;
            color: #1e293b;
        }
        
        table.items {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 24px;
            font-size: 13px;
        }
        table.items th {
            background-color: #0d9488;
            color: #fff;
            padding: 12px;
            text-align: left;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 11px;
            letter-spacing: 0.5px;
        }
        table.items td {
            padding: 12px;
            border-bottom: 1px solid #e2e8f0;
            color: #334155;
        }
        table.items tr:nth-child(even) td {
            background-color: #f8fafc;
        }
        .total-row {
            background-color: #f0fdfa !important;
        }
        .total-row td {
            font-size: 15px;
            font-weight: 800;
            color: #0d9488;
            border-top: 2px solid #0d9488 !important;
            border-bottom: 2px solid #0d9488 !important;
        }
        
        .status-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
        }
        .status-antrian { background: #fef3c7; color: #b45309; }
        .status-proses  { background: #dbeafe; color: #1d4ed8; }
        .status-selesai { background: #dcfce7; color: #15803d; }
        .status-diambil { background: #f1f5f9; color: #475569; }
        
        .footer-note {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
            text-align: center;
            font-size: 11px;
            color: #94a3b8;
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
                <i class="bi bi-eye-fill text-primary me-2"></i> Pratinjau Cetak Nota
            </h6>
            <div class="d-flex gap-2">
                <button onclick="window.print()" class="btn btn-primary px-3" style="border-radius: 10px; background: linear-gradient(135deg, #0d9488, #0db8a6); border: none;">
                    <i class="bi bi-printer-fill me-1"></i> Cetak
                </button>
                <a href="<?= base_url('/pesanan/pdf/' . $pesanan['id'] . '?download=true') ?>" class="btn btn-danger px-3" style="border-radius: 10px;">
                    <i class="bi bi-file-earmark-pdf-fill me-1"></i> Download PDF
                </a>
            </div>
        </div>
    </div>

    <!-- DOCUMENT CONTAINER -->
    <div class="paper-container">
        <div class="paper">
            <!-- HEADER -->
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <h1 class="brand-name">AROMAFRESH LAUNDRY</h1>
                    <p class="brand-sub">Layanan Laundry Profesional dengan Keharuman Tahan Lama</p>
                </div>
                <div class="text-end">
                    <div class="invoice-label">NOTA PESANAN</div>
                    <div class="invoice-num"><?= esc($pesanan['nomor_invoice']) ?></div>
                </div>
            </div>

            <hr class="divider">

            <!-- INFO TABLE -->
            <div class="row mb-4">
                <div class="col-6">
                    <table class="info-table">
                        <tr>
                            <td class="label">Nama Member</td>
                            <td>: <span class="value"><?= esc($pesanan['nama_member'] ?? '-') ?></span></td>
                        </tr>
                        <tr>
                            <td class="label">Kasir</td>
                            <td>: <span class="value"><?= esc($pesanan['nama_kasir'] ?? '-') ?></span></td>
                        </tr>
                    </table>
                </div>
                <div class="col-6 text-end">
                    <table class="info-table" style="margin-left: auto;">
                        <tr>
                            <td class="label" style="text-align: right; padding-right: 8px;">Tgl. Terima</td>
                            <td style="text-align: left; width: 120px;">: <span class="value"><?= date('d M Y', strtotime($pesanan['tgl_terima'])) ?></span></td>
                        </tr>
                        <tr>
                            <td class="label" style="text-align: right; padding-right: 8px;">Tgl. Selesai</td>
                            <td style="text-align: left;">: <span class="value"><?= $pesanan['tgl_selesai'] ? date('d M Y', strtotime($pesanan['tgl_selesai'])) : '-' ?></span></td>
                        </tr>
                        <tr>
                            <td class="label" style="text-align: right; padding-right: 8px; vertical-align: middle;">Status</td>
                            <td style="text-align: left; vertical-align: middle;">: 
                                <span class="status-badge status-<?= $pesanan['status_laundry'] ?>">
                                    <?php
                                    $statusLabels = [
                                        'antrian' => 'Antrean',
                                        'proses'  => 'Sedang Dicuci',
                                        'selesai' => 'Siap Diambil',
                                        'diambil' => 'Sudah Diambil',
                                    ];
                                    echo $statusLabels[$pesanan['status_laundry']] ?? ucfirst($pesanan['status_laundry']);
                                    ?>
                                </span>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- ITEMS TABLE -->
            <table class="items">
                <thead>
                    <tr>
                        <th style="width: 5%; text-align: center;">No</th>
                        <th style="width: 40%;">Paket Layanan</th>
                        <th style="width: 20%;">Tarif Satuan</th>
                        <th style="width: 15%;">Jumlah</th>
                        <th style="width: 20%; text-align: right;">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($detail as $item) : ?>
                        <tr>
                            <td style="text-align: center;"><?= $no++ ?></td>
                            <td><strong><?= esc($item['nama_paket'] ?? '-') ?></strong></td>
                            <td>Rp <?= number_format($item['tarif'] ?? 0, 0, ',', '.') ?>/<?= esc($item['satuan'] ?? '') ?></td>
                            <td><?= $item['qty'] ?> <?= esc($item['satuan'] ?? '') ?></td>
                            <td class="text-end"><strong>Rp <?= number_format($item['subtotal_tagihan'], 0, ',', '.') ?></strong></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr class="total-row">
                        <td colspan="4" class="text-end fw-bold">TOTAL TAGIHAN</td>
                        <td class="text-end fw-bold">Rp <?= number_format($pesanan['total_tagihan'], 0, ',', '.') ?></td>
                    </tr>
                </tfoot>
            </table>

            <!-- NOTES -->
            <?php if ($pesanan['catatan_khusus']) : ?>
                <div class="p-3 mb-4" style="background-color: #f8fafc; border-radius: 8px; border-left: 4px solid #0d9488; font-size: 13px;">
                    <strong>Catatan Khusus:</strong> <?= esc($pesanan['catatan_khusus']) ?>
                </div>
            <?php endif; ?>

            <!-- FOOTER -->
            <div class="footer-note">
                Terima kasih telah mempercayakan cucian Anda kepada AromaFresh Laundry. &mdash; Dicetak pada <?= date('d M Y H:i') ?>
            </div>
        </div>
    </div>

</body>
</html>
