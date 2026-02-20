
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
                                <label for="bill_prefix">Bill Prefix</label>
                                <input type="text" name="bill_prefix" id="bill_prefix" class="form-control"
                                    placeholder="Enter Bill Prefix"
                                    value="<?= !empty($settings) && !empty($settings->bill_prefix) ? $settings->bill_prefix : 'BILL' ?>">
                            </div>
                            <div class="col-md-3 mt-3 mt-md-0">
                                <label for="bill_suffix">Bill Suffix</label>
                                <input type="number" name="bill_suffix" id="bill_suffix" class="form-control"
                                    placeholder="Enter Bill Suffix"
                                    value="<?= !empty($settings) && !empty($settings->bill_suffix) ? $settings->bill_suffix : '1001' ?>"
                                    min="0">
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


<!-- Save General Settings AJAX -->
<script>
    $('#generalSettingsForm').formValidation({
        framework: 'bootstrap',
        fields: {
            bill_prefix: {
                validators: {
                    notEmpty: {
                        message: 'This field is required'
                    }
                }
            },
            bill_suffix: {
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
                url: '<?= base_url('settings/bills-general-settings') ?>',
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