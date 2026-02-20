<style>
    .checkbox-align {
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .item {
        background-color: #f8f9fa;
        padding: 6px !important;
        border-radius: 4px !important;
        margin-bottom: 5px;
    }

    .item-row {
        border: 1px solid #ced4da;
        border-radius: 3px;
        display: flex;
        justify-content: start;
        align-items: center;
        padding: 6px 12px;
        margin-bottom: 2px;

    }
</style>
<div class="row">
    <div class="col-12">
        <form id="updateProductForm">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="productName">Name</label>
                    <input type="text" name="name" id="productName" class="form-control" placeholder="Enter Name"
                        value="<?= $product['name'] ?? '' ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="priceInp">Price</label>
                    <input type="number" min="0" step="0.01" name="selling_price" id="priceInp" class="form-control"
                        placeholder="Enter Price" value="<?= $product['selling_price'] ?? '' ?>">
                </div>
                <div class="col-12 mb-3">
                    <label for="taxDropdown">Tax</label>
                    <select name="tax_id" id="taxDropdown" class="form-select select2 ">
                        <?php if (!empty($taxes)) { ?>
                            <?php foreach ($taxes as $row): ?>
                                <option value="<?= $row['id'] ?>" <?= $product['tax_id'] == $row['id'] ? 'selected' : '' ?>>
                                    <?= ucfirst($row['name']) ?> -
                                    <?= number_format($row['percentage'], 2) ?>%
                                </option>
                            <?php endforeach; ?>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-12 mb-3">
                    <div class="item">
                        <div class="item-row">
                            <input type="checkbox" name="is_tax_inclusive" id="is_tax_inclusive" class="form-check mx-2"
                                <?= $product['is_tax_inclusive'] == 1 ? 'checked' : '' ?>>
                            <label for="is_tax_inclusive" class="mb-0">Is Tax Inclusive?</label>
                        </div>
                        <div class="item-row">
                            <input type="checkbox" name="is_manual_inventory" id="is_manual_inventory"
                                class="form-check mx-2" <?= $product['is_manual_inventory'] == 1 ? 'checked' : '' ?>>
                            <label for="is_manual_inventory" class="mb-0">Is Manual Inventory?</label>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="productImage">Image</label>
                    <input type="file" name="productImage" id="productImage" class="form-control" accept="image/*">

                    <div id="productImagePreview" style="margin-top:10px;">
                        <?php if (!empty($product['image_file'])): ?>
                            <img src="<?= base_url($product['image_file']) ?>" alt="Product Image"
                                style="max-width:100%; height:auto; border:1px solid #ddd; padding:5px;">
                        <?php endif; ?>
                    </div>
                </div>


                <div class="col-md-12 mb-3">
                    <div class="purchasegrp">
                        <label class="purchaseinfo mb-1" for="status_toggle">Status</label><br>
                        <div class="checkbox">
                            <div class="form-check form-switch mt-1">
                                <input class="form-check-input toggle-switch-cbx" type="checkbox" role="switch"
                                    name="status" id="status_toggle" <?= $product['status'] == 1 ? 'checked' : '' ?>>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 text-end ">
                    <button class="btn btn-secondary add-buttons" data-bs-dismiss="modal" type="button">Close</button>
                    <button class="btn  btn-primary add-buttons" type="submit">Save</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    document.getElementById('productImage').addEventListener('change', function (e) {
        const previewDiv = document.getElementById('productImagePreview');
        previewDiv.innerHTML = ''; // clear old preview

        const file = e.target.files[0];
        if (!file) return;

        const img = document.createElement('img');
        img.style.maxWidth = '100%';
        img.style.height = 'auto';
        img.style.border = '1px solid #ddd';
        img.style.padding = '5px';

        const reader = new FileReader();
        reader.onload = function (event) {
            img.src = event.target.result;
        };

        reader.readAsDataURL(file);
        previewDiv.appendChild(img);
    });
</script>

<script>
    $(document).ready(() => {
        $('#taxDropdown').select2({
            placeholder: 'Select Tax',
            allowClear: true,
            dropdownParent: '#modal_md'
        });
        $('#updateProductForm').formValidation({
            framework: 'bootstrap',
            excluded: ':disabled, :hidden, :not(:visible), [type="checkbox"]',
            err: {
                clazz: 'invalid-feedback'
            },
            fields: {
                selling_price: {
                    validators: {
                        notEmpty: {
                            message: 'This Field is required'
                        }
                    }
                },
                name: {
                    validators: {
                        notEmpty: {
                            message: 'This Field is required'
                        }
                    }
                }
            }
        })
            .on('success.form.fv', function (e) {
                // Prevent form submission
                e.preventDefault();
                var form = document.querySelector('#updateProductForm');
                var dataForm = new FormData(form);
                $.ajax({
                    type: 'POST',
                    url: '<?= base_url('admin/products/update-product/') . $product['id'] ?>',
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
    });
</script>