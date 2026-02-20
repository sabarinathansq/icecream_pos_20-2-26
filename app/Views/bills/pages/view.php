<style>
    .product-card {
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        background: white;
        padding: 8px;
        transition: 0.2s;
        height: 100%;
        position: relative;
        display: flex;
    }

    .product-price {
        font-size: 13px;
        font-weight: 700;
        color: #ef4444;
    }

    .product-image img {
        width: 100%;
        height: 45px;
        object-fit: cover;
        border-radius: 6px;
    }
</style>
<div class="container-fluid p-0">
    <div class="card">
        <div class="card-body">
            <div class="card-title">
                <span class="fw-bold fs-5 text-uppercase">
                    View Bill
                </span>
                <span class="float-end">
                    <button type="button" class="btn btn-sm btn-secondary "
                        onclick="window.history.back();">Back</button>
                </span>
            </div>
                <div class="">
                    <hr>
                </div>
            <div class="row justify-content-center">
                <div class="col-md-4 mb-3">
                    <div class="billDetails">
                        <?= $billDetails ?? '' ?>
                    </div>
                    <div class="paymentDetails">
                        <?= $paymentDetails ?? '' ?>
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="row">
                        <?= $itemsDetails ?? '' ?>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>