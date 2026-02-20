<div class="row">
    <div class="col-12">
        <?php if ($status === 'success') { ?>
            <form id="updateProductForm">
                <div class="row">
                    <div class="col-md-12 mb-2">
                        <label for="productName">Product Name</label>
                        <input type="text" name="name" id="productName" class="form-control"
                            placeholder="Enter Product Name" value="<?= $name ?? '' ?>">
                    </div>
                    <div class="col-md-12 mb-2">
                        <label for="productPrice">Price</label>
                        <input type="number" min="0" step="0.01" name="price" id="productPrice" class="form-control"
                            placeholder="Enter Price" value="<?= $price ?? '' ?>">
                    </div>

                    <div class="col-md-6 mb-2">
                        <div class="purchasegrp">
                            <label class="purchaseinfo mb-1" for="statusToggle">Status</label><br>
                            <div class="checkbox">
                                <div class="form-check form-switch mt-1">
                                    <input class="form-check-input toggle-switch-cbx px-3" type="checkbox" role="switch"
                                        name="status" id="statusToggle" <?= $pstatus ? 'checked' : '' ?>>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-12 text-end ">
                        <button class="btn btn-secondary" data-bs-dismiss="modal" type="button">Close</button>
                        <button class="btn  btn-primary" type="submit">Update</button>
                    </div>
                </div>
            </form>
        <?php } else { ?>
            <?= $message ?? 'PRODUCT NOT FOUND!' ?>
        <?php } ?>

    </div>
</div>

<!-- Save AJAX -->
<script>
    $('#updateProductForm').formValidation({
        framework: 'bootstrap',
        fields: {
            name: {
                validators: {
                    notEmpty: {
                        message: 'This Field is required'
                    }
                }
            },
            price: {
                validators: {
                    notEmpty: {
                        message: 'This Field is required'
                    }
                }
            },
        },
    })
        .on('success.form.fv', function (e) {
            // Prevent form submission
            e.preventDefault();
            var form = document.querySelector('#updateProductForm');
            var dataForm = new FormData(form);

            $.ajax({
                type: 'POST',
                url: '<?= base_url('products/update-product/') . $id ?>',
                data: dataForm,
                cache: false,
                contentType: false,
                processData: false,
                dataType: 'json',
                success: function (result) {
                    if (result.status === 'error') {
                        toastr.warning(result.message, 'Warning');
                    } else {
                        toastr.success(result.message, 'Success');
                        $('#modal_md').modal('hide');
                        fetchProductsData();
                    }
                },
                error: function (error) {
                    console.log('Error', error);
                    toastr.error('Oops! Something went wrong!', 'Error');
                }
            });
        });
</script>