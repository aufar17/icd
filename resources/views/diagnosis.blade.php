<x-layout.app :user="$user" title="Home">

  <div class="container-fluid">
    <div class="row justify-content-center">
      <div class="col-12 col-xl-10">

        <div class="card border-0 shadow rounded-4">

          <div class="card-header bg-primary py-4">
            <h4 class="mb-0 fw-bolder d-flex align-items-center gap-2 text-white">
              <i class="fa-solid fa-person-dots-from-line fs-5"></i>
              Validasi Diagnosis
            </h4>
          </div>

          <div class="card-body p-4">

            <form method="POST">
              @csrf

              <div class="row">
                <div class="col-md-6 mb-4">
                  <label class="form-label fw-semibold">Nama Pasien <strong class="text-danger">*</strong></label>
                  <input type="text" class="form-control input-focus" name="name" placeholder="Nama Pasien" required>
                </div>

                <div class="col-md-6 mb-4">
                  <label class="form-label fw-semibold">No. RM <strong class="text-danger">*</strong> </label>
                  <input type="number" class="form-control input-focus" name="text" placeholder="Nomor RM" required>
                </div>

                <div class="col-12 mb-4">
                  <label class="form-label fw-semibold">Kode ICD - Diagnosis Utama <strong
                      class="text-danger">*</strong></label>
                  <select class="form-select input-focus" name="role" required>
                    <option disabled selected>-- Pilih Kode --</option>
                    <option value="admin">Admin</option>
                    <option value="user">User</option>
                    <option value="guest">Guest</option>
                  </select>
                </div>
                <div class="col-12 mb-4">
                  <label class="form-label fw-semibold">
                    Kode ICD - Diagnosis Sekunder
                    <i class="fa-solid fa-circle-info text-info" data-bs-toggle="tooltip" data-bs-placement="right"
                      title="Optional"></i> </label>
                  <select class="form-select input-focus" name="role" required>
                    <option disabled selected>-- Pilih Kode --</option>
                    <option value="admin">Admin</option>
                    <option value="user">User</option>
                    <option value="guest">Guest</option>
                  </select>
                </div>
              </div>

              <div class="text-start">
                <button type="submit" class="btn btn-primary d-inline-flex align-items-center gap-2">
                  Save
                </button>
                <button type="reset" class="btn btn-danger d-inline-flex align-items-center gap-2">
                  Reset
                </button>
              </div>

            </form>

          </div>
        </div>

      </div>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
      return new bootstrap.Tooltip(tooltipTriggerEl)
    })
  });
  </script>

</x-layout.app>