
<div class="container-fluid p-0">

    <div class="card">
        <div class="card-body">
            <div class="card-title fs-4">
                Inventory Logs

                <span class="float-end">
                    <button type="button" class="btn btn-secondary " onclick="window.history.back();">
                        Back
                    </button>
                </span>
            </div>

            <form id="formFilter"></form>
            <div class="row mt-3">
                <div class="col-12">
                    <table class="table table-bordered " id="inventoryTable">
                        <thead>
                            <tr>
                                <td>Date</td>
                                <td>Product</td>
                                <td>Type</td>
                                <td>Before</td>
                                <td>Current Stock</td>
                                <td>After</td>
                            </tr>
                        </thead>
                        <tbody id="inventoryTableData">

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>



<script>
    function fetchInventory() {
        var form = document.querySelector('#formFilter');
        var formData = new FormData(form);
        $.ajax({
            type: "POST",
            url: "<?= base_url('inventory/fetch-logs/') . $id ?>",
            data: formData,
            cache: false,
            contentType: false,
            processData: false,
            dataType: 'json',
            success: function (res) {
                if (res.status === 'success') {
                    $('#inventoryTable').DataTable().clear().destroy();
                    if ($.fn.DataTable.isDataTable("#inventoryTable")) {
                        $('#inventoryTableData').html(res.data);
                    } else {
                        $('#inventoryTableData').html(res.data);
                    }
                } else {
                    console.log(res.message);
                }
                dataTable2('inventoryTable', 10);
            },
            error: function (xhr, status, error) {
                console.log("AJAX Error:", status, error);
            }
        });
    }
    $(document).ready(() => {
        $('.select2').select2({
            placeholder: 'None Selected',
        })
        fetchInventory();
    });
</script>