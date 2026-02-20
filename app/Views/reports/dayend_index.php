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
                        Day-End Reports
                        <span class="float-end">
                            <a href="<?= base_url('reports') ?>" class="btn  btn-secondary">
                                Back
                            </a>
                        </span>
                    </p>
                </div>
                <div class="">
                    <hr class="my-1">
                </div>
            </div>


            <div class="row">
                <div class="col-12">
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
                                class="btn btn-info w-100 d-flex align-items-center justify-content-center"
                                onclick="fetchDayEndReports()">
                                <span id="btnText">Search</span>
                                <span id="btnSpinner" class="spinner-border spinner-border-sm ms-2 d-none"
                                    role="status"></span>
                            </button>
                        </div>

                        <div class="col-md-7 mb-3 ">
                            <a href="<?= base_url('reports/close-day') ?>" class="btn btn-primary float-end">
                                Close Day
                            </a>
                        </div>

                    </div>
                </div>
                <div class="col-12">
                    <table id="dayEndReportTable" class="table table-striped table-bordered table-hover w-100">
                        <thead style="background-color: #f1f5f7;">
                            <tr>
                                <th>Date</th>
                                <th>Total Bills</th>
                                <th>Total Qty</th>
                                <th>Sub Total</th>
                                <th>Tax</th>
                                <th>Grand Total</th>
                                <th>Closed By</th>
                                <th>Closed At</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="dayEndReportTableData">

                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>


</div>


<script>

    $(document).ready(function () {

        var start = moment().startOf('week').format('DD MMM YYYY');
        var end = moment().endOf('week').format('DD MMM YYYY');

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
        fetchDayEndReports();
    });

    function fetchDayEndReports() {
        let dateRange = $('#dateRange').val();

        let btn = $('#loadReportBtn');
        let spinner = $('#btnSpinner');
        let btnText = $('#btnText');

        $.ajax({
            type: "POST",
            url: "<?= base_url('reports/fetch-day-end-reports') ?>",
            data: {
                dateRange: dateRange
            },
            dataType: 'json',
            beforeSend: function () {
                // Disable button
                btn.prop('disabled', true);
                spinner.removeClass('d-none');
                btnText.text('Loading...');
            },
            success: function (res) {
                if (res.status === 'success') {
                    $('#dayEndReportTable').DataTable().clear().destroy();
                    if ($.fn.DataTable.isDataTable("#dayEndReportTable")) {
                        loadResponce(res.data);
                    } else {
                        loadResponce(res.data);
                    }
                } else {
                    console.log(res.message);
                }
                dataTable2('dayEndReportTable', 25);
            },
            error: function (xhr, status, error) {
                console.log("AJAX Error:", status, error);
            },
            complete: function () {
                // Re-enable button
                btn.prop('disabled', false);
                spinner.addClass('d-none');
                btnText.text('Search');
            }
        });
    }

    function loadResponce(data) {
        let rows = '';
        data.forEach(function (item) {
            rows += `
                <tr>
                    <td>${item.date}</td>
                    <td>${item.total_bills}</td>
                    <td>${item.total_qty}</td>
                    <td>${item.sub_total}</td>
                    <td>${item.tax_total}</td>
                    <td><strong>${item.grand_total}</strong></td>
                    <td>${item.closed_by}</td>
                    <td>${item.closed_at}</td>
                    <td>
                        <a href="<?= base_url('reports/day-end-report/') ?>${item.id}" 
                            class="btn btn-sm btn-info">
                            <i class="far fa-eye"></i>
                        </a>
                        <a target="_blank" href="<?= base_url('reports/day-end-report-pdf/') ?>${item.id}" 
                            class="btn btn-sm btn-primary">
                            <i class="far fa-file-pdf"></i>
                        </a>
                    </td>
                </tr>
            `;
        });
        $('#dayEndReportTableData').html(rows);
    }
    $(document).ready(() => {
        fetchDayEndReports();
    });
</script>