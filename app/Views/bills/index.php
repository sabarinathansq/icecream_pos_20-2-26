<div class="container-fluid p-0">

    <div class="card">
        <div class="card-body">
            <div class="card-title">
                Bill Listing
            </div>
            <div class="">
                <hr class="my-1">
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label for="dateRange">Date Range</label>
                            <div class="input-group">
                                <input type="text" id="dateRange" class="form-control dateRangeFilterInput"
                                    placeholder="Select Range" readonly name="newdaterange">
                                <span class="input-group-text text-white dateFilterIcon dateRangeFilter"><i
                                        class="ri-calendar-todo-fill"></i></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <table id="billTable" class="table table-striped table-bordered table-hover w-100">
                        <thead style="background-color: #f1f5f7;">
                            <tr>
                                <th>Bill #</th>
                                <th>Bill Date</th>
                                <th>Customer</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="billTableData">

                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>

</div>

<script>
    $(document).ready(function () {
        // Define default range (This week)
        var start = moment().startOf('week').format('DD MMM YYYY');
        var end = moment().endOf('week').format('DD MMM YYYY');

        $('#dateRange').daterangepicker({
            autoUpdateInput: true,
            startDate: start,
            endDate: end,
            locale: {
                format: 'DD MMM YYYY',
                cancelLabel: 'Clear'
            },
            ranges: {
                'Today': [moment(), moment()],
                'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                'This Week': [moment().startOf('week'), moment().endOf('week')],
                'Last Week': [moment().subtract(1, 'week').startOf('week'), moment().subtract(1, 'week').endOf('week')],
                'This Month': [moment().startOf('month'), moment().endOf('month')],
                'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')],
            }

        }, function (start, end, label) {
            // Update input field with selected range
            $('#dateRange').val(start + ' - ' + end);
        });

        // Set initial value in the input field
        $('#dateRange').val(start + ' - ' + end);

        // Adjust dropdown width dynamically
        $('#dateRange').on('show.daterangepicker', function (ev, picker) {
            picker.container.css("width", $(this).outerWidth() + "px");
        });

        // Trigger date picker when clicking the calendar icon
        $('.dateRangeFilter').click(function () {
            $('#dateRange').trigger('click');
        });

        $('#dateRange').on('change', function () {
            fetchBills();
        });


    });


</script>

<script>
    function fetchBills() {
        let dateRange = $('#dateRange').val();
        $.ajax({
            type: "POST",
            url: "<?= base_url('bills/fetch-bills') ?>",
            data: {
                dateRange: dateRange
            },
            dataType: 'json',
            success: function (res) {
                if (res.status === 'success') {
                    $('#billTable').DataTable().clear().destroy();
                    if ($.fn.DataTable.isDataTable("#billTable")) {
                        $('#billTableData').html(res.data);
                    } else {
                        $('#billTableData').html(res.data);
                    }
                } else {
                    console.log(res.message);
                }
                dataTable2('billTable', 25);
            },
            error: function (xhr, status, error) {
                console.log("AJAX Error:", status, error);
            }
        });
    }
    $(document).ready(() => {
        fetchBills();
    });
</script>