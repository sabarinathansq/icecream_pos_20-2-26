<div class="container-fluid">
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-12">
                    <p class="fw-bold fs-5 mb-1">Products</p>
                </div>

                <div class="col-12">
                    <form id="filterForm">
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <select name="menu" id="menuFilter" class="form-control select2"
                                    onchange="fetchCategory();">
                                    <option value=""></option>
                                    <?php if (!empty($menus)) { ?>
                                        <?php foreach ($menus as $row) { ?>
                                            <option value="<?= $row['id'] ?>">
                                                <?= ucfirst($row['name'] ?: '-') ?>
                                            </option>
                                        <?php } ?>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="col-md-3 mb-3">
                                <select name="category" id="categoryFilter" class="form-control select2">
                                    <option value=""></option>

                                </select>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="col-12">
                    <table class="table table-bordered table-striped" id="productTable">
                        <thead>
                            <tr>
                                <td>#</td>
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

    $(document).ready(function () {
        $('#menuFilter').select2({
            placeholder: "Select Menu",
            allowClear: true
        });
        $('#categoryFilter').select2({
            placeholder: "Select Category",
            allowClear: true
        });
    });


    $(document).on('change', '#menuFilter, #categoryFilter', function () {
        fetchProductsData();
    });


    function fetchCategory() {
        let menu = $('#menuFilter').val() || 0;

        if (!menu) {
            toastr.warning('Invalid Menu ID!', 'Warning');
            return;
        }

        let categoryFilter = $('#categoryFilter');
        $.ajax({
            type: "GET",
            url: "<?= base_url('admin/products/fetch-menu-categories') ?>",
            data: {
                menu
            },
            dataType: 'json',
            success: function (res) {
                categoryFilter.empty();
                categoryFilter.append('<option value="">Select Category</option>');

                if (res.status === 'success' && res.data.length > 0) {

                    $.each(res.data, function (index, category) {
                        categoryFilter.append(
                            `<option value="${category.id}">${category.name}</option>`
                        );
                    });

                } else {
                    toastr.info('No categories found', 'Info');
                }

                categoryFilter.trigger('change');
            },
            error: function (xhr, status, error) {
                console.log("AJAX Error:", status, error);
            }
        });
    }
</script>

<script>
    function fetchProductsData() {
        var form = document.querySelector('#filterForm');
        var formData = new FormData(form);
        $.ajax({
            type: "POST",
            url: "<?= base_url('admin/products/fetch-products') ?>",
            data: formData,
            cache: false,
            contentType: false,
            processData: false,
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