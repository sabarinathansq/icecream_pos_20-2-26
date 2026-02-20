<div class="container-fluid p-0">

    <div class="card">
        <div class="card-body">
            <div class="card-title">
                Products

                <?php if ($productAdd) { ?>
                    <button type="button" class="btn btn-sm btn-primary float-end"
                        onclick="showMdModal('<?= base_url('products/add-product') ?>','ADD PRODUCT');">
                        Add Product
                    </button>
                <?php } ?>

            </div>

            <div class="row mt-3">
                <div class="col-12">
                    <table class="table table-bordered table-striped" id="productTable">
                        <thead>
                            <tr>
                                <td>S.No</td>
                                <td>Product Name</td>
                                <td>Price</td>
                                <td>Status</td>
                                <td>Action</td>
                            </tr>
                        </thead>
                        <tbody id="productTableData">

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
    function fetchProductsData() {
        $.ajax({
            type: "POST",
            url: "<?= base_url('products/fetch-products') ?>",
            dataType: 'json',
            success: function (res) {
                if (res.status === 'success') {
                    $('#productTable').DataTable().clear().destroy();
                    if ($.fn.DataTable.isDataTable("#productTable")) {
                        $('#productTableData').html(res.data);
                    } else {
                        $('#productTableData').html(res.data);
                    }
                } else {
                    console.log(res.message);
                }
                dataTable2('productTable', 10);
            },
            error: function (xhr, status, error) {
                console.log("AJAX Error:", status, error);
            }
        });
    }
    $(document).ready(() => {
        fetchProductsData();
    });
</script>