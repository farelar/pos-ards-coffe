<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Struk Transaksi - ARD\'S Coffee') ?></title>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600;700&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #EFEBE9;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }
        .struk-wrapper {
            width: 100%;
            max-width: 400px;
            background: #fff;
            border: 2px solid #2C1A12;
            border-radius: 16px;
            box-shadow: 6px 6px 0px #2C1A12;
            padding: 1.5rem;
        }
        .thermal-paper {
            font-family: 'JetBrains Mono', monospace;
            background-color: #FAFAFA;
            border: 2px dashed #94A3B8;
            padding: 1rem;
            font-size: 0.78rem;
            color: #1e293b;
        }
        .dashed-divider {
            border-top: 1.5px dashed #94A3B8;
            margin: 0.65rem 0;
        }
        @media print {
            body {
                background: #fff !important;
                padding: 0 !important;
                display: block !important;
            }
            .struk-wrapper {
                border: none !important;
                box-shadow: none !important;
                max-width: 80mm !important;
                padding: 0 !important;
            }
            .no-print {
                display: none !important;
            }
            .thermal-paper {
                border: none !important;
                background: #fff !important;
            }
        }
    </style>
</head>
<body>
    <div class="struk-wrapper">
        <div class="d-flex justify-content-between align-items-center pb-2 mb-3 border-bottom no-print">
            <span class="fw-bold small">Preview Struk Thermal</span>
            <span class="badge bg-success-subtle text-success border border-success-subtle">TERSIMPAN</span>
        </div>

        <!-- KERTAS STRUK THERMAL 80MM (WF-07) -->
        <div class="thermal-paper">
            <div class="text-center">
                <div class="fw-bold fs-6">ARD'S COFFEE</div>
                <div class="text-muted" style="font-size: 0.7rem;">Kedai Kopi &amp; Makanan Ringan</div>
                <div class="text-muted" style="font-size: 0.7rem;">Struk Pembayaran Pelanggan</div>
            </div>

            <div class="dashed-divider"></div>

            <div style="font-size: 0.73rem;">
                <div class="d-flex justify-content-between"><span>No. Nota :</span><strong><?= esc($transaksi['no_nota']) ?></strong></div>
                <div class="d-flex justify-content-between"><span>Tanggal  :</span><span><?= date('d/m/Y H:i', strtotime($transaksi['created_at'])) ?></span></div>
                <div class="d-flex justify-content-between"><span>Kasir    :</span><span><?= esc($transaksi['nama_kasir']) ?></span></div>
            </div>

            <div class="dashed-divider"></div>

            <div>
                <?php foreach ($details as $d): ?>
                    <div class="mb-1.5">
                        <div class="fw-bold"><?= esc($d['nama_produk']) ?></div>
                        <div class="d-flex justify-content-between text-muted">
                            <span><?= (int) $d['qty'] ?> x <?= number_format((int) $d['harga_satuan'], 0, ',', '.') ?></span>
                            <strong class="text-dark"><?= number_format((int) $d['subtotal'], 0, ',', '.') ?></strong>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="dashed-divider"></div>

            <div>
                <div class="d-flex justify-content-between fw-bold">
                    <span>TOTAL</span>
                    <span>Rp <?= number_format((int) $transaksi['total_bayar'], 0, ',', '.') ?></span>
                </div>
                <div class="d-flex justify-content-between text-muted">
                    <span>TUNAI</span>
                    <span>Rp <?= number_format((int) $transaksi['uang_tunai'], 0, ',', '.') ?></span>
                </div>
                <div class="dashed-divider"></div>
                <div class="d-flex justify-content-between fw-bold">
                    <span>KEMBALIAN</span>
                    <span>Rp <?= number_format((int) $transaksi['kembalian'], 0, ',', '.') ?></span>
                </div>
            </div>

            <div class="dashed-divider"></div>
            <div class="text-center text-muted" style="font-size: 0.7rem;">
                Terima Kasih Atas Kunjungan Anda
            </div>
        </div>

        <div class="row g-2 mt-3 no-print">
            <div class="col-6">
                <button type="button" onclick="window.print()" class="btn w-100 fw-semibold text-white" style="background-color: #2C1A12;">
                    <i class="bi bi-printer-fill me-1"></i> Cetak Struk
                </button>
            </div>
            <div class="col-6">
                <a href="<?= base_url('kasir') ?>" class="btn btn-outline-dark w-100 fw-semibold">
                    Transaksi Baru
                </a>
            </div>
        </div>
    </div>
</body>
</html>