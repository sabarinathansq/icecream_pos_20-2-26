<style>
    .settings-card {
        border: 1px solid #008afc;
        text-align: center;
        border-radius: 8px;
        cursor: pointer;
    }

    .icon-container {
        margin-bottom: 6px;
    }

    .sicon {
        font-size: 26px;
        color: #008afc;
    }
</style>
<div class="container-fluid p-0">
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-12">
                    <p class=" fw-semibold fs-5">All Settings</p>
                </div>

                <div class="col-12">
                    <!-- Cards -->
                    <div class="row justify-content-evenly gap-3">

                        <div class="col-5 col-md-5 col-lg-2">
                            <div class="settings-card p-3" data-url="settings/general">
                                <div class="icon-container">
                                    <span>
                                        <i class="fas fa-house-user sicon"></i>
                                    </span>
                                </div>
                                <div class="settings-text">
                                    <p class="fw-bold fs-5 mb-0">General Settings</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-5 col-md-5 col-lg-2">
                            <div class="settings-card p-3" data-url="settings/products">
                                <div class="icon-container">
                                    <span>
                                        <i class="fas fa-box-open sicon"></i>
                                    </span>
                                </div>
                                <div class="settings-text">
                                    <p class="fw-bold fs-5 mb-0">Product Settings</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-5 col-md-5 col-lg-2">
                            <div class="settings-card p-3" data-url="settings/tax">
                                <div class="icon-container">
                                    <span>
                                        <i class=" fas fa-percentage sicon"></i>
                                    </span>
                                </div>
                                <div class="settings-text">
                                    <p class="fw-bold fs-5 mb-0">Tax Settings</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-5 col-md-5 col-lg-2">
                            <div class="settings-card p-3" data-url="settings/bills">
                                <div class="icon-container">
                                    <span>
                                        <i class="ri-pages-fill sicon"></i>
                                    </span>
                                </div>
                                <div class="settings-text">
                                    <p class="fw-bold fs-5 mb-0">Bill Settings</p>
                                </div>
                            </div>
                        </div>



                    </div>
                </div>
            </div>
        </div>


    </div>

</div>


<script>
    document.addEventListener("DOMContentLoaded", function () {
        document.querySelectorAll(".settings-card").forEach(function (card) {
            card.addEventListener("click", function () {
                let targetUrl = this.getAttribute("data-url");
                if (targetUrl) {
                    // Use base_url if needed
                    window.location.href = "<?= base_url() ?>" + targetUrl;
                }
            });
        });
    });
</script>