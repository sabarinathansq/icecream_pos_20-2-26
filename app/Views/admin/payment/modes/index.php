<div class="container-fluid p-0">

    <div class="card">
        <div class="card-body">
            <div class="card-title">
                Payment Modes

                <span>
                    <button type="button" class="btn btn-sm float-end btn-primary"
                        onclick="showMdModal('<?= base_url('admin/payments/modes/save-mode/0') ?>','ADD PAYMENT MODE');">
                        Add Payment Mode
                    </button>
                </span>
            </div>

            <div class="row mt-3">
                <div class="col-12">
                    <table id="paymentModeTable" class="table table-striped table-bordered table-hover w-100">
                        <thead style="background-color: #f1f5f7;">
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Added By</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="paymentModeTableData">

                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>

</div>

<script>
    function fetchPaymentModes() {
        $.ajax({
            type: "GET",
            url: "<?= base_url('admin/payments/modes/fetch-modes') ?>",
            dataType: 'json',
            success: function (res) {
                if (res.status === 'success') {
                    $('#paymentModeTable').DataTable().clear().destroy();
                    if ($.fn.DataTable.isDataTable("#paymentModeTable")) {
                        $('#paymentModeTableData').html(res.data);
                    } else {
                        $('#paymentModeTableData').html(res.data);
                    }
                } else {
                    console.log(res.message);
                }
                dataTable2('paymentModeTable', 10);
            },
            error: function (xhr, status, error) {
                console.log("AJAX Error:", status, error);
            }
        });
    }
    $(document).ready(() => {
        fetchPaymentModes();
    });
</script>