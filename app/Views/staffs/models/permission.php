<div class="row">
    <div class="col-12">
        <form id="saveStaffPermission">

            <div class="row">
                <div class="col-12">
                    <p>
                        User Name: <b><?= $user->name ?: '-' ?></b>
                    </p>
                </div>
                <div class="col-12">
                    <table class="table table-bordered table-striped mb-0">
                        <thead>
                            <tr>
                                <th>Menu</th>
                                <th>
                                    <input class="form-check-input" type="checkbox" id="AllMenus" name="AllMenus"
                                        onchange="checkAll();">
                                    <label class="form-check-label" for="AllMenus">
                                        All Menu
                                    </label>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($permissions)) { ?>
                                <?php foreach ($permissions as $i => $per) { ?>
                                    <tr>
                                        <th><?= ucwords($per->menu) ?></th>
                                        <td>
                                            <div class="form-check mb-1">
                                                <input class="form-check-input menuCheck" type="checkbox"
                                                    id="menuCheck_<?= $i ?>" name="<?= $per->menu_code ?>"
                                                    <?= in_array($user->id, explode(',', $per->users)) ? "checked" : "" ?>>
                                                <label class="form-check-label" for="menuCheck_<?= $i ?>">
                                                    <?= ucwords($per->menu) ?>
                                                </label>
                                            </div>
                                        </td>
                                    </tr>
                                <?php } ?>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
                <div class="col-md-12 text-end ">
                    <button class="btn btn-secondary" data-bs-dismiss="modal" type="button">Close</button>
                    <button class="btn  btn-primary" type="submit">Save</button>
                </div>
            </div>

        </form>
    </div>
</div>


<script>
    function checkAll() {
        checkbox = document.getElementById("AllMenus");
        if (checkbox.checked == true) {
            $(".menuCheck").prop("checked", true);
        } else {
            $(".menuCheck").prop("checked", false);
        }
    }
</script>

<script>
    $('#saveStaffPermission').formValidation({
        framework: 'bootstrap',
        fields: {},
    })
        .on('success.form.fv', function (e) {
            // Prevent form submission
            e.preventDefault();
            var form = document.querySelector('#saveStaffPermission');
            var dataForm = new FormData(form);
            $.ajax({
                type: 'POST',
                url: '<?= base_url('staffs/permission/') . $user->id ?>',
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