<div class="p-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="mb-1">Bill #<?= esc($bill_id) ?></h4>
            <small class="text-muted">
                <?= date('d M Y, h:i A', strtotime($bill->created_at)) ?>
            </small>
        </div>

        <div class="text-end">
            <a target="_blank" href="<?= base_url('bills/print-bill/') . $bill->id ?>" class="btn btn-info btn-sm me-2">
                <i class="far fa-file-pdf"></i> Bill PDF
            </a>

            <a target="_blank" href="<?= base_url('bills/print-bill-kot/') . $bill->id ?>"
                class="btn btn-warning btn-sm">
                <i class="far fa-file-pdf"></i> KOT PDF
            </a>
        </div>
    </div>

    <hr>

    <!-- CUSTOMER INFO -->
    <div class="row mb-3">
        <div class="col-md-6">
            <strong>Customer:</strong>
            <?= !empty($customer) ? esc($customer->name) : 'Walk-in Customer' ?>
        </div>

        <!-- <div class="col-md-6 text-md-end">
            <strong>Status:</strong>
            <span class="badge bg-success">Paid</span>
        </div> -->
    </div>

    <!-- ITEMS TABLE (FROM EXISTING FUNCTION) -->
    <?= $itemsHtml ?>

</div>