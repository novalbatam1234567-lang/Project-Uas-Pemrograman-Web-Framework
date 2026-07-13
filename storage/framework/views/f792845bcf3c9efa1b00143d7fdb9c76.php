<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt - <?php echo e($sale->invoice_number); ?></title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #f0f0f0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            min-height: 100vh;
            padding: 20px;
            font-family: 'Courier New', Courier, monospace;
        }

        /* ===== Receipt Paper ===== */
        .receipt-paper {
            background: #fff;
            width: 320px;
            padding: 20px 18px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
            position: relative;
        }

        /* Jagged top and bottom edge effect */
        .receipt-paper::before,
        .receipt-paper::after {
            content: '';
            display: block;
            height: 12px;
            background:
                radial-gradient(circle at 6px 0%, #f0f0f0 6px, #fff 6px) repeat-x 0 0 / 12px 12px;
        }
        .receipt-paper::after {
            background:
                radial-gradient(circle at 6px 100%, #f0f0f0 6px, #fff 6px) repeat-x 0 100% / 12px 12px;
            margin-top: 0;
        }

        /* ===== Typography ===== */
        .text-center { text-align: center; }
        .text-right  { text-align: right; }
        .text-left   { text-align: left; }
        .bold        { font-weight: bold; }
        .small       { font-size: 11px; }
        .normal      { font-size: 12px; }
        .large       { font-size: 15px; }
        .xlarge      { font-size: 18px; }

        /* ===== Dividers ===== */
        .divider-dash {
            border: none;
            border-top: 1px dashed #555;
            margin: 8px 0;
        }
        .divider-solid {
            border: none;
            border-top: 1px solid #555;
            margin: 8px 0;
        }
        .divider-double {
            border: none;
            border-top: 2px solid #000;
            margin: 8px 0;
        }

        /* ===== Store Header ===== */
        .store-header {
            text-align: center;
            margin-bottom: 6px;
        }
        .store-header .logo-wrap {
            display: flex;
            justify-content: center;
            margin: 8px 0;
        }
        .store-header img.logo {
            width: 120px;
            height: 120px;
            object-fit: contain;
            border-radius: 50%;
        }
        .store-name {
            font-size: 20px;
            font-weight: bold;
            letter-spacing: 2px;
            text-transform: uppercase;
        }
        .store-tagline {
            font-size: 11px;
            margin: 2px 0;
        }
        .store-address {
            font-size: 11px;
            line-height: 1.5;
        }

        /* ===== Order Info ===== */
        .order-info-row {
            display: flex;
            justify-content: space-between;
            font-size: 11px;
            line-height: 1.6;
        }
        .order-info-row .label { color: #333; }
        .order-info-row .value { font-weight: bold; }

        /* ===== Check info bar ===== */
        .chk-bar {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            font-size: 11px;
            margin: 4px 0;
        }
        .chk-bar .chk-left { line-height: 1.5; }
        .chk-bar .chk-right { text-align: right; }

        /* ===== Items Table ===== */
        .items-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }
        .items-table thead tr th {
            font-size: 11px;
            font-weight: bold;
            padding: 3px 0;
            border-bottom: 1px dashed #555;
        }
        .items-table thead tr th:nth-child(1) { text-align: left; width: 50%; }
        .items-table thead tr th:nth-child(2) { text-align: center; width: 10%; }
        .items-table thead tr th:nth-child(3) { text-align: right; width: 18%; }
        .items-table thead tr th:nth-child(4) { text-align: right; width: 22%; }

        .items-table tbody tr td {
            padding: 3px 0;
            vertical-align: top;
        }
        .items-table tbody tr td:nth-child(1) { text-align: left; }
        .items-table tbody tr td:nth-child(2) { text-align: center; }
        .items-table tbody tr td:nth-child(3) { text-align: right; }
        .items-table tbody tr td:nth-child(4) { text-align: right; font-weight: bold; }

        .item-note {
            font-size: 10px;
            color: #555;
            padding-left: 4px;
        }

        /* ===== Summary ===== */
        .summary-row {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            padding: 2px 0;
        }
        .summary-row.grand-total {
            font-size: 14px;
            font-weight: bold;
            padding: 4px 0;
        }
        .summary-row.payment-row {
            font-size: 12px;
        }
        .summary-row.change-row {
            font-size: 12px;
        }

        /* ===== Footer ===== */
        .receipt-footer {
            text-align: center;
            font-size: 11px;
            line-height: 1.7;
            margin-top: 4px;
        }
        .receipt-footer .closed-bar {
            font-size: 11px;
            font-weight: bold;
            margin: 4px 0;
        }

        /* ===== Action Buttons (no-print) ===== */
        .actions {
            margin-top: 16px;
            width: 320px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .actions button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.2s;
        }
        .btn-print {
            background: linear-gradient(135deg, #1a1a2e, #16213e);
            color: #fff;
        }
        .btn-pdf {
            background: linear-gradient(135deg, #e63946, #c1121f);
            color: #fff;
        }
        .btn-close {
            background: #e0e0e0;
            color: #333;
        }
        .actions button:hover { opacity: 0.88; transform: translateY(-1px); }
        .actions button:active { transform: translateY(0); }

        /* ===== Print styles ===== */
        @media print {
            body {
                background: none;
                padding: 0;
            }
            .receipt-paper {
                box-shadow: none;
                margin: 0 auto;
                padding: 0;
                width: 320px;
                max-width: 100%;
            }
            .actions {
                display: none !important;
            }
        }
    </style>
</head>
<body>

<div class="receipt-paper">

    <!-- ========= STORE HEADER ========= -->
    <div class="store-header">
        <div class="logo-wrap">
            <img class="logo" src="<?php echo e(asset('images/Logo1.png?v=3')); ?>" alt="Logo" onerror="this.style.display='none'">
        </div>
        <div class="store-name">Caffe O</div>
        <div class="store-tagline">Nikmati Setiap Sajian</div>
        <div class="store-address">
            Jl. Raya Batam Center No. 88, Batam<br>
            Ph 089623289477
        </div>
    </div>

    <hr class="divider-dash">

    <!-- ========= POS / ORDER ID ========= -->
    <div class="text-center small" style="margin-bottom: 4px;">
        POS A &nbsp;|&nbsp; Store ID: 01
    </div>

    <hr class="divider-dash">

    <!-- ========= CHECK INFO ========= -->
    <div class="chk-bar">
        <div class="chk-left">
            <div class="bold">Chk <?php echo e(substr($sale->invoice_number, -4)); ?></div>
            <div><?php echo e($sale->created_at->format("d M'y g:iA")); ?></div>
        </div>
        <div class="chk-right">
            <div class="bold"><?php echo e($sale->order_type === 'dine_in' ? 'Dine In' : 'Take Away'); ?></div>
            <?php if($sale->customer_name): ?>
            <div><?php echo e($sale->customer_name); ?></div>
            <?php else: ?>
            <div><?php echo e($sale->user->name ?? 'Cashier'); ?></div>
            <?php endif; ?>
        </div>
    </div>

    <hr class="divider-dash">

    <!-- ========= ITEMS ========= -->
    <table class="items-table">
        <thead>
            <tr>
                <th>Item</th>
                <th>Qty</th>
                <th>Price</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $sale->saleItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td>
                    <?php echo e($item->product_name); ?>

                    <?php if($item->notes): ?>
                    <div class="item-note"><?php echo e($item->notes); ?></div>
                    <?php endif; ?>
                </td>
                <td><?php echo e($item->quantity); ?></td>
                <td><?php echo e(number_format($item->price ?? ($item->subtotal / $item->quantity), 0, ',', '.')); ?></td>
                <td><?php echo e(number_format($item->subtotal, 0, ',', '.')); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>

    <hr class="divider-dash">

    <!-- ========= SUMMARY ========= -->
    <div class="summary-row">
        <span>Subtotal</span>
        <span>Rp <?php echo e(number_format($sale->subtotal, 0, ',', '.')); ?></span>
    </div>
    <?php if($sale->discount > 0): ?>
    <div class="summary-row">
        <span>Discount</span>
        <span>-Rp <?php echo e(number_format($sale->discount, 0, ',', '.')); ?></span>
    </div>
    <?php endif; ?>
    <?php if($sale->tax > 0): ?>
    <div class="summary-row">
        <span>Tax (10%)</span>
        <span>Rp <?php echo e(number_format($sale->tax, 0, ',', '.')); ?></span>
    </div>
    <?php endif; ?>
    <?php if($sale->service_charge > 0): ?>
    <div class="summary-row">
        <span>Service (5%)</span>
        <span>Rp <?php echo e(number_format($sale->service_charge, 0, ',', '.')); ?></span>
    </div>
    <?php endif; ?>
    <?php if($sale->take_away_fee > 0): ?>
    <div class="summary-row">
        <span>Take Away Fee</span>
        <span>Rp <?php echo e(number_format($sale->take_away_fee, 0, ',', '.')); ?></span>
    </div>
    <?php endif; ?>

    <hr class="divider-double">

    <div class="summary-row grand-total">
        <span>Grand Total</span>
        <span>Rp <?php echo e(number_format($sale->total, 0, ',', '.')); ?></span>
    </div>

    <div class="summary-row payment-row">
        <?php
            $paymentLabels = [
                'cash'     => 'Cash',
                'debit'    => 'Debit',
                'credit'   => 'Credit',
                'transfer' => 'Transfer',
            ];
        ?>
        <span><?php echo e($paymentLabels[$sale->payment_method] ?? ucfirst($sale->payment_method)); ?></span>
        <span>Rp <?php echo e(number_format($sale->paid_amount, 0, ',', '.')); ?></span>
    </div>

    <?php if($sale->change_amount > 0): ?>
    <div class="summary-row change-row">
        <span>Change</span>
        <span>Rp <?php echo e(number_format($sale->change_amount, 0, ',', '.')); ?></span>
    </div>
    <?php endif; ?>

    <hr class="divider-dash">

    <!-- ========= FOOTER / CHECK CLOSED ========= -->
    <div class="receipt-footer">
        <div class="closed-bar">
            -------- Check Closed --------
        </div>
        <div><?php echo e($sale->created_at->format("d M'y g:iA")); ?></div>

        <hr class="divider-dash">

        <div>Terima kasih telah berkunjung!</div>
        <div>Please come again 😊</div>
        <div style="margin-top: 6px;">Invoice: <strong><?php echo e($sale->invoice_number); ?></strong></div>
        <div>Powered by Caffe O POS</div>
    </div>

</div>

<!-- ========= ACTION BUTTONS (hidden on print) ========= -->
<div class="actions">
    <button class="btn-print" onclick="window.print()">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
        </svg>
        Print Struk
    </button>
    <button class="btn-pdf" onclick="downloadPDF()">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
        </svg>
        Download PDF
    </button>
    <button class="btn-close" onclick="window.close()">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
        </svg>
        Tutup
    </button>
</div>

<script>
    function downloadPDF() {
        const element = document.querySelector('.receipt-paper');
        const invoiceNo = '<?php echo e($sale->invoice_number); ?>';
        const opt = {
            margin: 0,
            filename: `struk_${invoiceNo}.pdf`,
            image: { type: 'jpeg', quality: 0.98 },
            html2canvas: { scale: 3, useCORS: true },
            jsPDF: { unit: 'mm', format: [80, 220], orientation: 'portrait' }
        };
        html2pdf().set(opt).from(element).save();
    }
</script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\Kasir\resources\views/cashier/receipt.blade.php ENDPATH**/ ?>