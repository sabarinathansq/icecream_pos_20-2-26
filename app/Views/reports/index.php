<style>
    .fs-16 {
        font-size: 16px;
    }
</style>
<div class="container-fluid p-0">

    <!-- FILTER CARD -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-12">
                    <p class="fw-bold mb-0 fs-5">
                        Reports
                        <span class="float-end">
                            <a href="<?= base_url('reports/day-end-report') ?>" class="btn btn-sm btn-info">
                                Day-End Report
                            </a>
                        </span>
                    </p>
                </div>
                <div class="">
                    <hr class="my-1">
                </div>
            </div>


            <div class="row align-items-end">

                <div class="col-md-3 mb-3">
                    <label class="fw-semibold">Date Range</label>
                    <div class="input-group">
                        <input type="text" id="dateRange" class="form-control dateRangeFilterInput"
                            placeholder="Select Range" readonly>
                        <span class="input-group-text bg-primary text-white dateFilterIcon dateRangeFilter"
                            style="cursor:pointer;">
                            <i class="ri-calendar-todo-fill"></i>
                        </span>
                    </div>
                </div>

                <div class="col-md-2 mb-3">
                    <button id="loadReportBtn"
                        class="btn btn-primary w-100 d-flex align-items-center justify-content-center"
                        onclick="loadDayEndReport()">
                        <span id="btnText">Load Report</span>
                        <span id="btnSpinner" class="spinner-border spinner-border-sm ms-2 d-none" role="status"></span>
                    </button>
                </div>

            </div>

        </div>
    </div>

    <!-- REPORT CONTENT -->
    <div id="reportContainer" class="position-relative">

        <div id="reportLoader" class="position-absolute w-100 h-100 d-none align-items-center justify-content-center"
            style="background: rgba(255,255,255,0.6); z-index:10;">

            <div class="text-center">
                <div class="spinner-border text-primary mb-2" role="status"></div>
                <div class="small text-muted">Loading Report...</div>
            </div>
        </div>

        <div class="row g-3 mb-4">

            <!-- Total Bills -->
            <div class="col-6 col-md-6 col-lg">
                <div class="card shadow-sm border-0 h-100 summary-card border-top border-primary border-4">
                    <div class="card-body text-center d-flex flex-column justify-content-center">
                        <span class="text-muted fs-16 mb-1">Total Bills</span>
                        <h2 class="fw-semibold mb-0" id="totalBills">0</h2>
                    </div>
                </div>
            </div>

            <!-- Items Sold -->
            <div class="col-6 col-md-6 col-lg">
                <div class="card shadow-sm border-0 h-100 border-top border-info border-4">
                    <div class="card-body text-center d-flex flex-column justify-content-center">
                        <span class="text-muted fs-16 mb-1">Items Sold</span>
                        <h2 class="fw-semibold mb-0" id="totalQty">0</h2>
                    </div>
                </div>
            </div>

            <!-- Sub Total -->
            <div class="col-6 col-md-6 col-lg">
                <div class="card shadow-sm border-0 h-100 border-top border-warning border-4">
                    <div class="card-body text-center d-flex flex-column justify-content-center">
                        <span class="text-muted fs-16 mb-1">Sub Total</span>
                        <h3 class="fw-semibold mb-0">
                            ₹ <span id="subTotal">0.00</span>
                        </h3>
                    </div>
                </div>
            </div>

            <!-- Tax -->
            <div class="col-6 col-md-6 col-lg">
                <div class="card shadow-sm border-0 h-100 border-top border-secondary border-4">
                    <div class="card-body text-center d-flex flex-column justify-content-center">
                        <span class="text-muted fs-16 mb-1">Tax</span>
                        <h3 class="fw-semibold mb-0">
                            ₹ <span id="taxTotal">0.00</span>
                        </h3>
                    </div>
                </div>
            </div>

            <!-- Grand Total -->
            <div class="col-12 col-md-12 col-lg">
                <div class="card shadow-lg border-0 h-100 border-top border-success border-4">
                    <div class="card-body text-center d-flex flex-column justify-content-center">
                        <span class="fs-16 opacity-75 mb-1">Grand Total</span>
                        <h1 class="fw-bold mb-0 text-success">
                            ₹ <span id="grandTotal">0.00</span>
                        </h1>
                    </div>
                </div>
            </div>

        </div>



        <!-- PAYMENT SUMMARY -->
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="mb-3">Payment Summary</h5>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>Payment Mode</th>
                                <th class="text-end">Amount</th>
                            </tr>
                        </thead>
                        <tbody id="paymentSummaryTable">
                            <tr>
                                <td colspan="2" class="text-center text-muted">
                                    No Data Loaded
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
    $(document).ready(function () {

        var start = moment().startOf('day').format('DD MMM YYYY');
        var end = moment().endOf('day').format('DD MMM YYYY');

        $('#dateRange').daterangepicker({
            autoUpdateInput: true,
            startDate: start,
            endDate: end,
            locale: {
                format: 'DD MMM YYYY'
            },
            ranges: {
                'Today': [moment(), moment()],
                'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                'This Week': [moment().startOf('week'), moment().endOf('week')],
                'Last Week': [moment().subtract(1, 'week').startOf('week'), moment().subtract(1, 'week').endOf('week')],
                'This Month': [moment().startOf('month'), moment().endOf('month')],
                'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')],
            }
        });

        $('.dateRangeFilter').click(function () {
            $('#dateRange').trigger('click');
        });

        // Load default report
        loadDayEndReport();
    });

    function loadDayEndReport() {

        let dateRange = $('#dateRange').val();

        let btn = $('#loadReportBtn');
        let spinner = $('#btnSpinner');
        let btnText = $('#btnText');

        $.ajax({
            type: "POST",
            url: "<?= base_url('reports/fetch-reports') ?>",
            data: { dateRange: dateRange },
            dataType: "json",

            beforeSend: function () {

                // Disable button
                btn.prop('disabled', true);
                spinner.removeClass('d-none');
                btnText.text('Loading...');

                // Show overlay
                $('#reportLoader').removeClass('d-none').addClass('d-flex');
            },

            success: function (res) {

                if (res.status === 'success') {

                    $('#totalBills').text(res.data.totalBills);
                    $('#totalQty').text(res.data.totalQty);
                    $('#subTotal').text(res.data.subTotal);
                    $('#taxTotal').text(res.data.taxTotal);
                    $('#grandTotal').text(res.data.grandTotal);

                    let paymentHTML = '';

                    if (res.data.paymentSummary.length > 0) {

                        let totalAmount = 0;

                        res.data.paymentSummary.forEach(function (pay) {
                            totalAmount += parseFloat(pay.total) || 0;

                            paymentHTML += `
                                <tr>
                                    <td>${pay.mode}</td>
                                    <td class="text-end">₹ ${pay.total}</td>
                                </tr>
                            `;
                        });

                        totalAmount = totalAmount.toFixed(2);

                        paymentHTML += `
                            <tr class="table-light fw-semibold">
                                <th>Total</th>
                                <th class="text-end">₹ ${totalAmount}</th>
                            </tr>
                        `;

                    } else {

                        paymentHTML = `
                            <tr>
                                <td colspan="2" class="text-center text-muted">
                                    No Payments Found
                                </td>
                            </tr>
                        `;
                    }

                    $('#paymentSummaryTable').html(paymentHTML);
                }
            },

            complete: function () {

                // Re-enable button
                btn.prop('disabled', false);
                spinner.addClass('d-none');
                btnText.text('Load Report');

                // Hide overlay
                $('#reportLoader').removeClass('d-flex').addClass('d-none');
            }
        });
    }




</script>