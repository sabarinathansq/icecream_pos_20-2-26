<div class="container-fluid p-0">
    <div class="card">
        <div class="card-body">
            <div class="card-title fw-semibold fs-5">
                GENERAL SETTINGS
            </div>

            <div class="row">
                <div class="col-12">
                    <form id="generalSettingsForm">
                        <div class="row">
                            <div class="col-md-3 mt-3 mt-md-0">
                                <label class="form-label">Default Product Image</label>

                                <div class="border rounded p-2 text-center">
                                    <img id="imagePreview" src="<?= !empty($settings->default_product_image)
                                        ? base_url($settings->default_product_image)
                                        : base_url('assets/images/no-image.png') ?>" class="img-fluid mb-2"
                                        style="max-height:150px;">

                                    <input type="file" name="default_product_image" id="default_product_image"
                                        class="form-control" accept="image/*">

                                    <?php if (!empty($settings->default_product_image)): ?>
                                        <button type="button" class="btn btn-sm btn-danger mt-2" id="deleteImageBtn">
                                            Delete Image
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>


                            <div class="col-12 mt-3 ">
                                <button class="btn btn-primary text-uppercase" type="submit">Save</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

</div>


<script>
    // Image preview
    $('#default_product_image').on('change', function () {
        const file = this.files[0];
        if (!file) return;

        const reader = new FileReader();
        reader.onload = function (e) {
            $('#imagePreview').attr('src', e.target.result);
        };
        reader.readAsDataURL(file);
    });

    // Delete image
    $('#deleteImageBtn').on('click', function () {
        if (!confirm('Delete default product image?')) return;

        $.post('<?= base_url('settings/delete-default-product-image') ?>', function (res) {
            if (res.status === 'success') {
                toastr.success(res.message);
                $('#imagePreview').attr('src', '<?= base_url('assets/images/no-image.png') ?>');
                $('#deleteImageBtn').remove();
            } else {
                toastr.error(res.message);
            }
        }, 'json');
    });
</script>


<!-- Save General Settings AJAX -->
<script>
    $('#generalSettingsForm').formValidation({
        framework: 'bootstrap',
        fields: {},
    })
        .on('success.form.fv', function (e) {
            // Prevent form submission
            e.preventDefault();
            var form = document.querySelector('#generalSettingsForm');
            var dataForm = new FormData(form);

            $.ajax({
                type: 'POST',
                url: '<?= base_url('settings/products-general-settings') ?>',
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
                        window.location.reload();
                    }
                },
                error: function (error) {
                    console.log('Error', error);
                    toastr.error('Oops! Something went wrong!', 'Error');
                }
            });
        });
</script>