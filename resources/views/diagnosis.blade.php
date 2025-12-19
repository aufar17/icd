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

                <div class="col-12 mb-4 position-relative">
                  <label class="form-label fw-semibold">
                    Kode ICD - Diagnosis Utama <strong class="text-danger">*</strong>
                  </label>

                  <input type="text" id="icd-search" class="form-control input-focus"
                    placeholder="Cari kode ICD atau diagnosis..." autocomplete="off">

                  <input type="hidden" name="icd_code" id="icd_code">

                  <!-- Result -->
                  <div id="icd-result" class="list-group position-absolute w-100 shadow-sm d-none"
                    style="z-index: 1050; max-height: 260px; overflow-y: auto;">
                  </div>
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
        const input = document.getElementById('icd-search');
        const resultBox = document.getElementById('icd-result');
        const hiddenCode = document.getElementById('icd_code');

        let controller;

        input.addEventListener('input', function () {
            const keyword = this.value.trim();

            if (keyword.length < 2) {
                resultBox.classList.add('d-none');
                resultBox.innerHTML = '';
                return;
            }

            // Cancel request sebelumnya
            if (controller) controller.abort();
            controller = new AbortController();

            fetch(`/api/icd/search?q=${encodeURIComponent(keyword)}`, {
                signal: controller.signal
            })
            .then(res => res.json())
            .then(data => {
                resultBox.innerHTML = '';
                if (!data.length) {
                    resultBox.innerHTML = `
                        <div class="list-group-item text-muted small">
                            Data tidak ditemukan
                        </div>`;
                } else {
                    data.forEach(item => {
                        resultBox.innerHTML += `
                            <button type="button"
                                class="list-group-item list-group-item-action">
                                <strong>${item.code}</strong> - ${item.name}
                            </button>`;
                    });
                }
                resultBox.classList.remove('d-none');
            });
        });

        resultBox.addEventListener('click', function (e) {
            if (!e.target.closest('.list-group-item')) return;

            const text = e.target.closest('.list-group-item').innerText;
            const code = text.split(' - ')[0];

            input.value = text;
            hiddenCode.value = code;
            resultBox.classList.add('d-none');
        });

        document.addEventListener('click', function (e) {
            if (!e.target.closest('#icd-search')) {
                resultBox.classList.add('d-none');
            }
        });
    });
  </script>


</x-layout.app>