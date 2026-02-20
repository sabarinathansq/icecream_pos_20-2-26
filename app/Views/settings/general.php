<div class="container-fluid p-0">

    <div class="card">
        <div class="card-body">

            <div class="card-title fw-bold fs-5">
                <span>General Settings</span>
            </div>
            <div class="">
                <hr class="my-1">
            </div>

            <div class="row mt-3">
                <div class="col-12">


                    <form id="generalSettingsForm">

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="shopName"> <span class="text-danger">* </span> Shop Name</label>
                                <input type="text" name="shop_name" id="shopName" placeholder="Enter Shop Name"
                                    class="form-control" value="<?= $settings->shop_name ?? '' ?>">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="gstNumber">GST Number</label>
                                <input type="text" name="gst_number" id="gstNumber" placeholder="Enter GST Number"
                                    class="form-control" value="<?= $settings->gst_number ?? '' ?>">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="fssaiNumber">FSSAI Number</label>
                                <input type="text" name="fssai_number" id="fssaiNumber" placeholder="Enter FSSAI Number"
                                    class="form-control" value="<?= $settings->fssai_number ?? '' ?>">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Shop Logo</label>

                                <div class="border rounded p-2 text-center">
                                    <img id="imagePreview" src="<?= !empty($settings->shop_logo)
                                        ? base_url($settings->shop_logo)
                                        : '' ?>" class="img-fluid mb-2"
                                        style="max-height:150px;">

                                    <input type="file" name="shop_logo" id="shop_logo" class="form-control"
                                        accept="image/*">

                                    <?php if (!empty($settings->shop_logo)): ?>
                                        <button type="button" class="btn btn-sm btn-danger mt-2" id="deleteImageBtn">
                                            Delete Image
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <button type="submit" class="btn btn-success">
                                    Save Settings
                                </button>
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
    $('#shop_logo').on('change', function () {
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
        if (!confirm('Delete Shop Logo?')) return;

        $.post('<?= base_url('settings/delete-shop-image') ?>', function (res) {
            if (res.status === 'success') {
                toastr.success(res.message);
                $('#imagePreview').attr('src', '');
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
        fields: {
            shop_name: {
                validators: {
                    notEmpty: {
                        message: 'This field is required'
                    }
                }
            },
        },
    })
        .on('success.form.fv', function (e) {
            // Prevent form submission
            e.preventDefault();
            var form = document.querySelector('#generalSettingsForm');
            var dataForm = new FormData(form);

            $.ajax({
                type: 'POST',
                url: '<?= base_url('settings/save-general-settings') ?>',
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