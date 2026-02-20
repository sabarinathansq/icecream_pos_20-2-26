<div class="container-fluid p-0">

    <div class="row">
        <div class="col-12 col-md-12 col-lg-6">


            <div class="card">
                <div class="card-body">
                    <div class="card-title fs-4 fw-semibold">
                        Profile

                        <button type="button" class="btn btn-sm btn-primary float-end"
                            onclick="showMdModal('<?= base_url('change-staff-password') ?>','CHANGE PASSWORD');">
                            Change Password
                        </button>
                    </div>
                    <div class="">
                        <hr class="my-1">
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <form id="saveStaffForm">
                                <div class="row">
                                    <div class="col-md-12 mb-2">
                                        <label for="staffName" class="form-label"> <span class="text-danger">*</span>
                                            Staff Name</label>
                                        <input type="text" name="name" id="staffName" class="form-control"
                                            placeholder="Enter Staff Name" value="<?= ($user->name ?: '') ?>">
                                    </div>
                                    <div class="col-md-12 mb-2">
                                        <label for="userName" class="form-label"> <span class="text-danger">*</span>
                                            User Name</label>
                                        <input type="text" name="username" id="userName" class="form-control"
                                            placeholder="Enter User Name" value="<?= (trim($user->username) ?: '') ?>">
                                    </div>

                                    <div class="col-md-12 text-end mt-2">
                                        <button class="btn  btn-primary" type="submit">update</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>


<script>
    $('#saveStaffForm').formValidation({
        framework: 'bootstrap',
        fields: {
            name: {
                validators: {
                    notEmpty: {
                        message: 'This Field is required'
                    }
                }
            },
            userName: {
                validators: {
                    notEmpty: {
                        message: 'This Field is required'
                    },
                    stringLength: {
                        min: 8,
                        message: "Minimum 8 Characters"
                    },
                }
            },
        },
    })
        .on('success.form.fv', function (e) {
            // Prevent form submission
            e.preventDefault();
            var form = document.querySelector('#saveStaffForm');
            var dataForm = new FormData(form);
            $.ajax({
                type: 'POST',
                url: '<?= base_url('save-profile') ?>',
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