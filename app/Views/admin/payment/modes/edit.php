<div class="row">
    <div class="col-12">

        <form id="addModeForm">
            <div class="row">
                <div class="col-md-12 mb-3">
                    <label for="modeName" class="form-label">Payment Mode Name</label>
                    <input type="text" class="form-control" name="name" id="modeName" placeholder="Enter Mode Name"
                        value="<?= $edit->name ?? '' ?>">
                </div>
                <div class="col-md-2 mb-2">
                    <div class="purchasegrp">
                        <label class="purchaseinfo mb-1" for="statusToggle">Status</label><br>
                        <div class="checkbox">
                            <div class="form-check form-switch mt-1">
                                <input class="form-check-input toggle-switch-cbx px-3" type="checkbox" role="switch"
                                    name="status" id="statusToggle" <?= $edit->status == 1 ? 'checked' : '' ?>>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-md-12 text-end ">
                    <button class="btn btn-secondary" data-bs-dismiss="modal" type="button">Close</button>
                    <button class="btn  btn-primary" type="submit">Save</button>
                </div>
            </div>
        </form>


    </div>
</div>
<!-- Save AJAX -->
<script>
    $('#addModeForm').formValidation({
        framework: 'bootstrap',
        fields: {
            name: {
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
            var form = document.querySelector('#addModeForm');
            var dataForm = new FormData(form);

            $.ajax({
                type: 'POST',
                url: '<?= base_url('admin/payments/modes/save-mode/') . $edit->id ?>',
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
                        fetchPaymentModes();
                    }
                },
                error: function (error) {
                    console.log('Error', error);
                    toastr.error('Oops! Something went wrong!', 'Error');
                }
            });
        });
</script>