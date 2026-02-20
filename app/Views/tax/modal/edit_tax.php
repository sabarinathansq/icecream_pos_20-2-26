<div class="row">
    <div class="col-md-12">

        <form id="addTaxForm">

            <div class="row">
                <div class="col-md-6 mt-3 mt-md-0">
                    <label for="name"><span class="text-danger">* </span>Tax Name </label>
                    <input type="text" name="name" id="name" placeholder="Enter Tax Name" class="form-control"
                        value="<?= $edit['name'] ?? '' ?>">
                </div>
                <div class="col-md-6 mt-3 mt-md-0">
                    <label for="percentage"><span class="text-danger">* </span>Tax Percentage </label>
                    <input type="number" name="percentage" id="percentage" placeholder="Enter Tax Percentage"
                        class="form-control" step="0.01" value="<?= $edit['percentage'] ?? '' ?>">
                </div>
            </div>

            <div class="row mt-2">
                <div class="col-md-12">
                    <button type="button" class="btn btn-sm btn-outline-primary" id="addSubdivisionBtn">
                        <i class="fas fa-plus"></i> Add Tax Subdivision
                    </button>
                </div>
            </div>

            <!-- Subdivision Container -->
            <div id="subdivisionWrapper" class="mt-3" style="display:none;">
                <div class="card p-2 shadow-none border">
                    <h6 class="mb-3">Tax Subdivisions</h6>

                    <div id="subdivisionRows"></div>

                    <button type="button" class="btn btn-sm btn-outline-secondary mt-2 " id="addMoreSubdivision">
                        <i class="fas fa-plus"></i> Add More
                    </button>
                </div>
            </div>

            <div class="row mt-0 mt-md-2">
                <div class="col-md-3 mt-2 mt-md-0">
                    <div class="purchasegrp">
                        <label class="purchaseinfo mb-1" for="status_toggle">Status</label><br>
                        <div class="checkbox">
                            <div class="form-check form-switch mt-1">
                                <input class="form-check-input toggle-switch-cbx" type="checkbox" role="switch"
                                    name="status" id="status_toggle" <?= $edit['status'] == 1 ? 'checked' : '' ?>>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <div class="row mt-3">
                <div class="col-md-12 text-end ">
                    <button class="btn btn-secondary add-buttons" data-bs-dismiss="modal" type="button">Close</button>
                    <button class="btn  btn-primary add-buttons" type="submit">Save</button>
                </div>
            </div>

        </form>


    </div>
</div>

<script type="text/template" id="subdivisionTemplate">
    <div class="row subdivision-row mb-2">
        <div class="col-md-5 mb-2 mb-md-0">
            <input type="text" name="sub_tax_name[]" class="form-control sub-name"
                   placeholder="Subdivision Name (e.g. CGST)">
        </div>
        <div class="col-md-5 mb-2 mb-md-0">
            <input type="number" step="0.01" name="sub_tax_percentage[]" class="form-control sub-percentage"
                   placeholder="Percentage (e.g. 2.5)">
        </div>
        <div class="col-md-2 mb-2 mb-md-0">
            <button type="button" class="btn btn-danger removeSubdivision">
                <i class="fas fa-trash"></i>
            </button>
        </div>
    </div>
</script>


<script>
    const EDIT_SUB_DIVISIONS = <?= !empty($edit['sub_divisions'])
        ? $edit['sub_divisions']
        : '[]'
        ?>;
</script>

<script>
    // Add row (optionally with data)
    function addSubdivisionRow(data = null) {
        let template = $('#subdivisionTemplate').html();
        let $row = $(template);

        if (data) {
            $row.find('.sub-name').val(data.name || '');
            $row.find('.sub-percentage').val(data.percentage || '');
        }

        $('#subdivisionRows').append($row);
    }

    // Show subdivision section
    $('#addSubdivisionBtn').on('click', function () {
        $('#subdivisionWrapper').slideDown();
        addSubdivisionRow();
    });

    // Add more subdivisions
    $('#addMoreSubdivision').on('click', function () {
        addSubdivisionRow();
    });

    // Remove subdivision row
    $(document).on('click', '.removeSubdivision', function () {
        $(this).closest('.subdivision-row').remove();

        if ($('#subdivisionRows .subdivision-row').length === 0) {
            $('#subdivisionWrapper').slideUp();
        }
    });

    $(document).on('input', '.sub-percentage', function () {
        let total = 0;
        $('.sub-percentage').each(function () {
            total += parseFloat($(this).val()) || 0;
        });
        $('#percentage').val(total.toFixed(2));
    });


    // EDIT MODE: Load Existing Data
    $(document).ready(function () {

        if (Array.isArray(EDIT_SUB_DIVISIONS) && EDIT_SUB_DIVISIONS.length > 0) {

            $('#subdivisionWrapper').show();

            EDIT_SUB_DIVISIONS.forEach(function (sub) {
                addSubdivisionRow(sub);
            });
        }
    });
</script>



<script>
    $('#addTaxForm').formValidation({
        framework: 'bootstrap',
        fields: {
            name: {
                validators: {
                    notEmpty: {
                        message: 'This Field is required'
                    }
                }
            },
            percentage: {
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
            var form = document.querySelector('#addTaxForm');
            var dataForm = new FormData(form);
            $.ajax({
                type: 'POST',
                url: '<?= base_url('settings/tax/save-tax/') . $edit['id'] ?>',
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
                        fetchTaxes();
                    }
                },
                error: function (error) {
                    console.log('Error', error);
                    toastr.error('Oops! Something went wrong!', 'Error');
                }
            });
        });
</script>