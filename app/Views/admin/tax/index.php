<div class="container-fluid">
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-12">
                    <p class="fw-bold fs-5 mb-1">
                        Tax
                        <button type="button" class="btn btn-primary add-buttons float-end"
                            onclick="showMdModal('<?= base_url('admin/tax/save-tax/0') ?>','ADD TAX')">
                            Add Tax
                        </button>
                    </p>
                </div>

                <div class="col-12 mt-3">
                    <table id="taxTable"
                        class="display dataTable display responsive nowrap tblalign table table-bordered table-striped"
                        aria-describedby="example_info" style="width: 100%;">
                        <thead class="theadrow">
                            <tr class="bg-grey">
                                <th>S.No</th>
                                <th>Tax</th>
                                <th>Sub Divisions</th>
                                <th>Status</th>
                                <th>Created By</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="taxTableData"></tbody>
                    </table>
                </div>


            </div>
        </div>
    </div>
</div>


<!-- Taxes -->
<script>
    $(document).ready(() => {
        fetchTaxes();
    });

    function fetchTaxes() {
        $('#taxTable').DataTable().clear().destroy();
        $.ajax({
            type: "GET",
            url: "<?= base_url('admin/tax/fetch-taxes') ?>",
            dataType: 'json',
            success: function (result) {
                if (result.status === 'success') {
                    if ($.fn.DataTable.isDataTable("#taxTable")) {
                        $('#taxTable').DataTable().clear().destroy();
                        $('#taxTableData').html(result.data);
                    } else {
                        $('#taxTableData').html(result.data);
                    }
                } else {
                    console.log(result.message);
                }
                dataTable2('taxTable');
            }, error: function (error) {
                console.log('Error ', error);
            }
        });
    }
</script>