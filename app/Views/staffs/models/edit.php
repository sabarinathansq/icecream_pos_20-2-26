<style>
    .password-toggle {
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;
        color: #555;
    }

    .password-toggle:hover {
        color: #000;
    }

    #password {
        padding-right: 2rem !important;
    }
</style>
<div class="row">
    <div class="col-12">

        <form id="saveStaffForm">
            <div class="row">
                <div class="col-md-6 mb-2">
                    <label for="staffName" class="form-label"> <span class="text-danger">*</span> Staff Name</label>
                    <input type="text" name="name" id="staffName" class="form-control" placeholder="Enter Staff Name"
                        value="<?= $edit->name ?: '' ?>">
                </div>
                <div class="col-md-6 mb-2">
                    <label for="userName" class="form-label"> <span class="text-danger">*</span> User Name</label>
                    <input type="text" name="username" id="userName" class="form-control" placeholder="Enter User Name"
                        value="<?= $edit->username ?: '' ?>">
                </div>
                <div class="col-md-6 mb-2">
                    <label for="password" class="form-label">Password</label>
                    <div class="position-relative">
                        <input class="form-control" type="password" name="password" id="password"
                            placeholder="Password">
                        <span id="togglePassword" class="password-toggle ps-2">
                            <i class="fas fa-eye-slash" id="toggleIcon"></i>
                        </span>
                    </div>
                </div>
                <div class="col-md-6 mb-2">
                    <label class="form-label" for="status_toggle">Status</label><br>
                    <div class="checkbox">
                        <div class="form-check form-switch mt-1">
                            <input class="form-check-input toggle-switch-cbx" type="checkbox" role="switch"
                                name="status" id="status_toggle" <?= $edit->status == 1 ? 'checked' : '' ?>>
                        </div>
                    </div>
                </div>
                <div class="col-md-12 text-end ">
                    <button class="btn btn-secondary" data-bs-dismiss="modal" type="button">Close</button>
                    <button class="btn  btn-primary" type="submit">Save</button>
                </div>
            </div>
        </form>


    </div>
</div>

<!-- Password toggle -->
<script>
    $(document).ready(function () {
        $('#togglePassword').on('click', function () {
            const passwordField = $('#password');
            const icon = $('#toggleIcon');
            if (passwordField.attr('type') === 'password') {
                passwordField.attr('type', 'text');
                icon.removeClass('fa-eye-slash').addClass('fa-eye');
            } else {
                passwordField.attr('type', 'password');
                icon.removeClass('fa-eye').addClass('fa-eye-slash');
            }
        });
    });
</script>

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
            password: {
                validators: {
                    stringLength: {
                        min: 4,
                        message: "Minimum 4 Characters"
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
                url: '<?= base_url('staffs/save-staff/') . $edit->id ?>',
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
                        fetchStaffs();
                    }
                },
                error: function (error) {
                    console.log('Error', error);
                    toastr.error('Oops! Something went wrong!', 'Error');
                }
            });
        });
</script>