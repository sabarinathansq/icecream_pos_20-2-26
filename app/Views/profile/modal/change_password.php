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

    #password,
    #passwordNew {
        padding-right: 2rem !important;
    }
</style>
<div class="row">
    <div class="col-12">

        <form id="changePassword">
            <div class="row">
                <div class="col-md-12 mb-2">
                    <label for="password" class="form-label"><span class="text-danger">*</span> Old Password</label>
                    <div class="position-relative">
                        <input class="form-control" type="password" name="old_password" id="password"
                            placeholder="Old Password">
                        <span id="togglePassword" class="password-toggle ps-2">
                            <i class="fas fa-eye-slash" id="toggleIcon"></i>
                        </span>
                    </div>
                </div>
                <div class="col-md-12 mb-2">
                    <label for="passwordNew" class="form-label"><span class="text-danger">*</span>New Password</label>
                    <div class="position-relative">
                        <input class="form-control" type="password" name="password" id="passwordNew"
                            placeholder="New Password">
                        <span id="togglePasswordNew" class="password-toggle ps-2">
                            <i class="fas fa-eye-slash" id="toggleIconNew"></i>
                        </span>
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
    $(document).ready(function () {
        $('#togglePasswordNew').on('click', function () {
            const passwordField = $('#passwordNew');
            const icon = $('#toggleIconNew');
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
    $('#changePassword').formValidation({
        framework: 'bootstrap',
        fields: {
            old_password: {
                validators: {
                    notEmpty: {
                        message: 'This Field is required'
                    },
                    stringLength: {
                        min: 4,
                        message: "Minimum 4 Characters"
                    },
                }
            },
            password: {
                validators: {
                    notEmpty: {
                        message: 'This Field is required'
                    },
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
            var form = document.querySelector('#changePassword');
            var dataForm = new FormData(form);
            $.ajax({
                type: 'POST',
                url: '<?= base_url('change-staff-password') ?>',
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
                    }
                },
                error: function (error) {
                    console.log('Error', error);
                    toastr.error('Oops! Something went wrong!', 'Error');
                }
            });
        });
</script>