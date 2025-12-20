<x-layout.app :user="$user" title="Cari Aturan Klaim">

  <div class="container-fluid">
    <div class="row justify-content-center">
      <div class="col-xl-8 col-lg-10">

        <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
          <div class="card-body p-4 p-md-5 bg-gradient position-relative">

            <div class="position-absolute top-0 end-0 translate-middle-y opacity-25">
              <i class="fa-solid fa-magnifying-glass fa-10x text-primary"></i>
            </div>

            <div class="position-relative">
              <span class="badge bg-primary bg-opacity-10 text-primary mb-3 px-3 py-2 rounded-pill">
                Claim Rules Finder
              </span>

              <h2 class="fw-bold mb-2">Cek Aturan Klaim</h2>
              <p class="text-muted mb-4 col-md-8">
                Temukan aturan klaim berdasarkan kode ICD
              </p>

              <div class="position-relative">
                <i
                  class="fa-solid fa-magnifying-glass position-absolute top-50 start-0 translate-middle-y ms-4 text-muted"></i>

                <input type="text" id="searchIcd" class="form-control form-control rounded-2 ps-5 pe-5 shadow-sm"
                  placeholder="E.g. A01" style="transition: all 0.3s;">

                <div id="loading" class="position-absolute top-50 end-0 translate-middle-y me-4 d-none">
                  <div class="spinner-border spinner-border-sm text-primary"></div>
                </div>
              </div>

            </div>
          </div>
        </div>

        <ul class="list-group" id="result"></ul>

        <nav class="mt-4">
          <ul class="pagination justify-content-center" id="pagination"></ul>
        </nav>


        <template id="icd-item-template">
          <li class="list-group-item border-0 bg-transparent mb-4">

            <div class="card shadow-sm rounded-4 overflow-hidden">

              <div class="card-header border-0 py-4 px-4 icd-header" data-bs-toggle="collapse" style="cursor:pointer">

                <div class="d-flex justify-content-between align-items-start">

                  <div>
                    <span
                      class="badge bg-primary bg-opacity-10 text-primary fw-semibold px-3 py-2 rounded-pill mb-2 icd-kode">
                    </span>

                    <h5 class="fw-bold mb-1 icd-diagnosis"></h5>
                    <p class="text-muted mb-0 small">
                      Klik untuk melihat detail kebijakan & catatan
                    </p>
                  </div>

                  <div class="text-muted">
                    <i class="fa-solid fa-chevron-down"></i>
                  </div>

                </div>
              </div>

              <div class="collapse icd-collapse">
                <div class="card-body px-4 pt-3">

                  <div class="p-3 rounded-3 bg-light border mb-4">
                    <div class="fw-semibold text-primary mb-1">
                      <i class="fa-solid fa-shield-halved me-2"></i>
                      Kebijakan
                    </div>
                    <p class="mb-0 fw-bold icd-kebijakan"></p>
                  </div>

                  <div class="mb-4">
                    <div class="fw-semibold mb-2">
                      <i class="fa-solid fa-list-check text-success me-2"></i>
                      Aspek
                    </div>

                    <ul class="list-group list-group-flush icd-aspek">
                      <!-- diisi JS -->
                    </ul>
                  </div>

                  <!-- CATATAN -->
                  <div>
                    <div class="fw-semibold mb-2">
                      <i class="fa-solid fa-circle-info text-warning me-2"></i>
                      Catatan
                    </div>

                    <ul class="list-group list-group-flush icd-catatan">
                      <!-- diisi JS -->
                    </ul>
                  </div>

                </div>
              </div>

            </div>

          </li>
        </template>



      </div>
    </div>
  </div>

  <script>
    const input      = document.getElementById('searchIcd');
    const result     = document.getElementById('result');
    const pagination = document.getElementById('pagination');
    const loading    = document.getElementById('loading');
    const tpl        = document.getElementById('icd-item-template');

    let timer   = null;
    let keyword = '';

    function fetchData(page = 1) {
      loading.classList.remove('d-none');

      fetch(`{{ route('diagnosis.search') }}?q=${encodeURIComponent(keyword)}&page=${page}`)
        .then(res => res.json())
        .then(res => {
          loading.classList.add('d-none');
          renderResult(res.data || []);
          renderPagination(res);
        })
        .catch(() => loading.classList.add('d-none'));
    }

    function renderResult(data) {
      result.innerHTML = '';

      if (!data.length) {
        const li = document.createElement('li');
        li.className = 'list-group-item text-center text-muted';
        li.textContent = 'Data tidak ditemukan';
        result.appendChild(li);
        return;
      }

      data.forEach((item, i) => {
        const node = tpl.content.cloneNode(true);
        const collapseId = `icd-${item.id}-${i}`;

        node.querySelector('.icd-kode').textContent      = item.kode;
        node.querySelector('.icd-diagnosis').textContent = item.diagnosis;
        node.querySelector('.icd-kebijakan').textContent = item.kebijakan ?? '-';

        fillRawLines(node.querySelector('.icd-aspek'), item.aspek);
        fillRawLines(node.querySelector('.icd-catatan'), item.catatan);

        const header   = node.querySelector('.icd-header');
        const collapse = node.querySelector('.icd-collapse');

        header.setAttribute('data-bs-target', `#${collapseId}`);
        collapse.id = collapseId;

        result.appendChild(node);
      });
    }

    function renderPagination(meta) {
      pagination.innerHTML = '';

      if (!meta || meta.last_page <= 1) return;

      for (let i = 1; i <= meta.last_page; i++) {
        const li = document.createElement('li');
        li.className = `page-item ${i === meta.current_page ? 'active' : ''}`;

        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'page-link';
        btn.textContent = i;
        btn.addEventListener('click', () => fetchData(i));

        li.appendChild(btn);
        pagination.appendChild(li);
      }
    }

    function fillRawLines(container, text) {
      container.innerHTML = '';

      if (!text) {
        const li = document.createElement('li');
        li.textContent = '-';
        container.appendChild(li);
        return;
      }

      text
        .split(/\r?\n/)   
        .map(v => v.trim())
        .filter(Boolean)
        .forEach(line => {
          const li = document.createElement('li');
          li.textContent = line; 
          container.appendChild(li);
        });
    }

    input.addEventListener('keyup', function () {
      clearTimeout(timer);

      timer = setTimeout(() => {
        keyword = this.value.trim();

        if (keyword.length < 2) {
          result.innerHTML = '';
          pagination.innerHTML = '';
          return;
        }

        fetchData(1);
      }, 300);
    });
  </script>



</x-layout.app>