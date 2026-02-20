<div class="container-fluid p-0">

  <div class="row">
    <div class="col-6">


      <div class="card">
        <div class="card-body">
          <div class="card-title fs-4 fw-semibold">
            Profile
          </div>

          <div class="row">
            <div class="col-12">
              <!-- Profile Information Card -->
              <div class="card shadow-sm mb-4">
                <div class="card-header fw-bold border">
                  Profile Information
                </div>
                <div class="card-body p-0">
                  <table class="table table-bordered mb-0">
                    <tbody>
                      <tr>
                        <td class="fw-semibold" style="width: 30%;">Name</td>
                        <td>
                          <?= ($user->name ?: '-') ?>
                        </td>
                      </tr>
                      <tr>
                        <td class="fw-semibold">Phone Number</td>
                        <td>
                          <?= ($user->mobile_number ?: '-') ?>
                        </td>
                      </tr>
                      <tr>
                        <td class="fw-semibold">Email ID</td>
                        <td>
                          <?= ($user->email ?: '-') ?>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>

            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

</div>