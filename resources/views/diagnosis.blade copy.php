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

          <!-- Body -->
          <div class="card-body p-4">

            <form method="POST">
              @csrf

              <div class="row">
                <div class="col-md-6 mb-4">
                  <label class="form-label fw-semibold">Nama</label>
                  <input type="text" class="form-control input-focus" name="name" placeholder="Masukkan nama" required>
                </div>

                <div class="col-md-6 mb-4">
                  <label class="form-label fw-semibold">Email</label>
                  <input type="email" class="form-control input-focus" name="email" placeholder="Masukkan email"
                    required>
                </div>

                <div class="col-12 mb-4">
                  <label class="form-label fw-semibold">Role</label>
                  <select class="form-select input-focus" name="role" required>
                    <option disabled selected>Pilih role</option>
                    <option value="admin">Admin</option>
                    <option value="user">User</option>
                    <option value="guest">Guest</option>
                  </select>
                </div>
              </div>

              <div class="text-end">
                <button type="submit" class="btn btn-primary btn-lg btn-zoom d-inline-flex align-items-center gap-2">
                  <i class="fa-solid fa-paper-plane"></i>
                  Simpan
                </button>
              </div>

            </form>

          </div>
        </div>

      </div>
    </div>
  </div>

</x-layout.app>