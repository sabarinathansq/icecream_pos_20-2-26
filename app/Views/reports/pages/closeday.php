<div class="container-fluid p-0">

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="row">
                <div class="col-12">
                    <h5 class="fw-bold mb-0">
                        Close Day -
                        <?= date('d M Y') ?>
                        <span class="float-end">
                            <a href="<?= base_url('reports/day-end-report') ?>" class="btn btn-secondary">
                                Back
                            </a>
                        </span>
                    </h5>
                    <hr>
                </div>
            </div>

            <!-- GENERATE BUTTON -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <button id="generateReportBtn" class="btn btn-info w-100">
                        Generate Today's Report
                    </button>
                </div>
            </div>

            <!-- REPORT SUMMARY -->
            <div id="reportSummary" class="d-none">

                <div class="row text-center mb-3">
                    <div class="col-md-2">
                        <div class="border rounded p-2">
                            <small>Total Bills</small>
                            <h5 id="totalBills">0</h5>
                        </div>
                    </div>

                    <div class="col-md-2">
                        <div class="border rounded p-2">
                            <small>Total Qty</small>
                            <h5 id="totalQty">0</h5>
                        </div>
                    </div>

                    <div class="col-md-2">
                        <div class="border rounded p-2">
                            <small>Sub Total</small>
                            <h5 id="subTotal">0.00</h5>
                        </div>
                    </div>

                    <div class="col-md-2">
                        <div class="border rounded p-2">
                            <small>Tax</small>
                            <h5 id="taxTotal">0.00</h5>
                        </div>
                    </div>

                    <div class="col-md-2">
                        <div class="border rounded p-2 bg-light">
                            <small><b>Grand Total</b></small>
                            <h5 id="grandTotal">0.00</h5>
                        </div>
                    </div>
                </div>

                <!-- PAYMENT SUMMARY -->
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="fw-bold">Payment Summary</h6>
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Mode</th>
                                    <th>Amount</th>
                                </tr>
                            </thead>
                            <tbody id="paymentSummaryBody"></tbody>
                        </table>
                    </div>
                </div>

                <!-- CLOSE BUTTON -->
                <div class="row mt-3">
                    <div class="col-md-3">
                        <button id="closeDayBtn" class="btn btn-danger w-100">
                            Close Day
                        </button>
                    </div>
                </div>

            </div>

        </div>
    </div>

</div>


<!-- CONFIRMATION MODAL -->
<div class="modal fade" id="confirmCloseModal" tabindex="-1">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Confirm Day Close</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <div class="text-center">
                    <p>Are you sure you want to Close today?</p>
                </div>
                <!-- <div id="confirmContent"></div> -->

                <div class="alert alert-warning mt-3 d-none">
                    ⚠ Once closed, billing for today will be locked.
                </div>

            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">
                    Cancel
                </button>
                <button id="confirmSaveBtn" class="btn btn-danger">
                    Confirm & Close
                </button>
            </div>

        </div>
    </div>
</div>


<script>

    let reportData = null;

    $(document).ready(function () {

        $('#generateReportBtn').click(function () {

            $.ajax({
                type: "POST",
                url: "<?= base_url('reports/fetch-reports') ?>",
                data: {
                    dateRange: "<?= date('d M Y') ?> - <?= date('d M Y') ?>"
                },
                dataType: "json",
                success: function (res) {

                    if (res.status === 'success') {

                        reportData = res.data;

                        $('#reportSummary').removeClass('d-none');

                        $('#totalBills').text(reportData.totalBills);
                        $('#totalQty').text(reportData.totalQty);
                        $('#subTotal').text(reportData.subTotal);
                        $('#taxTotal').text(reportData.taxTotal);
                        $('#grandTotal').text(reportData.grandTotal);

                        let html = '';
                        reportData.paymentSummary.forEach(function (p) {
                            html += `<tr>
                                    <td>${p.mode}</td>
                                    <td>${p.total}</td>
                                 </tr>`;
                        });

                        $('#paymentSummaryBody').html(html);

                    } else {
                        alert(res.message);
                    }
                }
            });

        });


        // Open Confirmation Modal
        $('#closeDayBtn').click(function () {

            if (!reportData) {
                alert('Generate report first.');
                return;
            }

            // let confirmHtml = `
            //     <p><b>Total Bills:</b> ${reportData.totalBills}</p>
            //     <p><b>Total Qty:</b> ${reportData.totalQty}</p>
            //     <p><b>Grand Total:</b> ${reportData.grandTotal}</p>
            // `;

            // $('#confirmContent').html(confirmHtml);
            $('#confirmCloseModal').modal('show');
        });


        // Confirm Save
        $('#confirmSaveBtn').click(function () {

            $.ajax({
                type: "POST",
                url: "<?= base_url('reports/close-day') ?>",
                data: {
                    confirm: 1
                },
                dataType: "json",
                success: function (res) {
                    if (res.status === 'success') {
                        toastr.success(res.message, 'Success', {
                            timeOut: 1500,
                            extendedTimeOut: 500
                        });
                        window.history.back();
                    } else {
                        toastr.warning(res.message, 'Warning', {
                            timeOut: 1500,
                            extendedTimeOut: 500
                        });
                    }
                },
                error: function (error) {
                    console.log('Error', error);
                    toastr.error('Oops! Something went wrong!', 'Error', {
                        timeOut: 1500,
                        extendedTimeOut: 500
                    });
                }
            });

        });

    });
</script>