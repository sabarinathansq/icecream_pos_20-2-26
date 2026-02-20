<div class="container-fluid p-0">

    <div class="card">
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-12">
                    <div class="card-title">
                        Staffs
        
                        <button type="button" class="btn btn-primary float-end" onclick="showMdModal('<?= base_url('staffs/save-staff/0') ?>','Add Staff');">
                            Add
                        </button>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <table id="staffTable" class="table table-striped table-bordered table-hover w-100">
                        <thead style="background-color: #f1f5f7;">
                            <tr>
                                <th>S.no</th>
                                <th>Staff Name</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="staffTableData"></tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>

</div>


<script>
    function fetchStaffs() {
        $.ajax({
            type: "GET",
            url: "<?= base_url('staffs/fetch-staffs') ?>",
            dataType: 'json',
            success: function (res) {
                if (res.status === 'success') {
                    $('#staffTable').DataTable().clear().destroy();
                    if ($.fn.DataTable.isDataTable("#staffTable")) {
                        $('#staffTableData').html(res.data);
                    } else {
                        $('#staffTableData').html(res.data);
                    }
                } else {
                    console.log(res.message);
                }
                dataTable2('staffTable', 10);
            },
            error: function (xhr, status, error) {
                console.log("AJAX Error:", status, error);
            }
        });
    }
    $(document).ready(() => {
        fetchStaffs();
    });
</script>