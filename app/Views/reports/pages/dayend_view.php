<div class="container-fluid p-0">

    <!-- HEADER CARD -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">

            <div class="row">
                <div class="col-md-6">
                    <h5 class="fw-bold mb-1">Day-End Report</h5>
                    <p class="mb-1">
                        <strong>Date :</strong>
                        <?= date('d-m-Y', strtotime($report->date)) ?>
                    </p>
                    <p class="mb-1">
                        <strong>Time Range :</strong>
                        <?= date('d M Y 12:00 A', strtotime($report->date)) ?>
                        →
                        <?= date('d M Y h:i A', strtotime($report->closed_at)) ?>
                    </p>
                </div>

                <div class="col-md-6 text-end">
                    <a target="_blank" href="<?= base_url('reports/day-end-report-pdf/') . $report->id ?>"
                        class="btn btn-primary">
                        PDF <i class="far fa-file-pdf"></i>
                    </a>
                    <a onclick="window.history.back();" class="btn btn-secondary ">
                        Back
                    </a>
                </div>
            </div>

        </div>
    </div>


    <!-- SALES SUMMARY -->
    <div class="card shadow-sm mb-4 border">
        <div class="card-header bg-light fw-bold">
            Sales Summary
        </div>
        <div class="card-body">

            <div class="row g-3">

                <!-- Total Bills -->
                <div class="col-6 col-md-6 col-lg">
                    <div class="card  border-0 h-100 summary-card border-top border-primary border-4">
                        <div class="card-body text-center d-flex flex-column justify-content-center">
                            <span class="text-muted fs-16 mb-1">Total Bills</span>
                            <h2 class="fw-semibold mb-0" id="totalBills">
                                <?= $totalBills ?>
                            </h2>
                        </div>
                    </div>
                </div>

                <!-- Items Sold -->
                <div class="col-6 col-md-6 col-lg">
                    <div class="card  border-0 h-100 border-top border-info border-4">
                        <div class="card-body text-center d-flex flex-column justify-content-center">
                            <span class="text-muted fs-16 mb-1">Items Sold</span>
                            <h2 class="fw-semibold mb-0" id="totalQty">
                                <?= $totalQty ?>
                            </h2>
                        </div>
                    </div>
                </div>

                <!-- Sub Total -->
                <div class="col-6 col-md-6 col-lg">
                    <div class="card  border-0 h-100 border-top border-warning border-4">
                        <div class="card-body text-center d-flex flex-column justify-content-center">
                            <span class="text-muted fs-16 mb-1">Sub Total</span>
                            <h3 class="fw-semibold mb-0">
                                ₹ <span id="subTotal">
                                    <?= number_format($subTotal, 2) ?>

                                </span>
                            </h3>
                        </div>
                    </div>
                </div>

                <!-- Tax -->
                <div class="col-6 col-md-6 col-lg">
                    <div class="card  border-0 h-100 border-top border-secondary border-4">
                        <div class="card-body text-center d-flex flex-column justify-content-center">
                            <span class="text-muted fs-16 mb-1">Tax</span>
                            <h3 class="fw-semibold mb-0">
                                ₹ <span id="taxTotal">
                                    <?= number_format($taxTotal, 2) ?>

                                </span>
                            </h3>
                        </div>
                    </div>
                </div>

                <!-- Grand Total -->
                <div class="col-12 col-md-12 col-lg">
                    <div class="card  border-0 h-100 border-top border-success border-4">
                        <div class="card-body text-center d-flex flex-column justify-content-center">
                            <span class="fs-16 opacity-75 mb-1">Grand Total</span>
                            <h1 class="fw-bold mb-0 text-success">
                                ₹ <span id="grandTotal">
                                    <?= number_format($grandTotal, 2) ?>
                                </span>
                            </h1>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>


    <!-- PAYMENT SUMMARY -->
    <div class="card shadow-sm mb-4 border">
        <div class="card-header bg-light fw-bold">
            Payment Summary
        </div>
        <div class="card-body">

            <div class="row text-center">

                <?php if (!empty($paymentSummary)): ?>
                    <?php foreach ($paymentSummary as $pay): ?>
                        <div class="col-md-3 mb-3">
                            <div class="border rounded p-3">
                                <small>
                                    <?= esc($pay['mode']) ?>
                                </small>
                                <h5 class="fw-bold">
                                    ₹
                                    <?= number_format($pay['total'], 2) ?>
                                </h5>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12 text-center">
                        <p class="mb-0 text-muted">No Payments Found</p>
                    </div>
                <?php endif; ?>

            </div>

        </div>
    </div>


    <!-- CASH SUMMARY (Optional if you store it) -->
    <?php if (isset($report->opening_cash)): ?>
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-light fw-bold">
                Cash Summary
            </div>
            <div class="card-body">

                <div class="row text-center">

                    <div class="col-md-6 mb-3">
                        <div class="border rounded p-3">
                            <small>Opening Cash</small>
                            <h5 class="fw-bold">
                                ₹
                                <?= number_format($report->opening_cash, 2) ?>
                            </h5>
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <div class="border rounded p-3">
                            <small>Closing Cash</small>
                            <h5 class="fw-bold">
                                ₹
                                <?= number_format($report->closing_cash, 2) ?>
                            </h5>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    <?php endif; ?>

    <?= $productHtml ?? '' ?>

</div>