<x-layout.app :user="$user" title="Home">

  <div class="container-fluid">
    <div class="row justify-content-center">
      <div class="col-12 col-xl-10">

        @if (session('success'))
        <div class="alert alert-success d-flex align-items-center shadow-sm rounded-4">
          <i class="fa-solid fa-circle-check me-3 fs-4"></i>
          <div class="fw-semibold">
            {{ session('success') }}
          </div>
        </div>
        @endif


        @if (session('error'))
        <div class="alert alert-success d-flex align-items-center shadow-sm rounded-4">
          <i class="fa-solid fa-circle-check me-3 fs-4"></i>
          <div class="fw-semibold">
            {{ session('error') }}
          </div>
        </div>
        @endif

        <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalTambah">
          <i class="fa-solid fa-plus me-1"></i>
          Tambah
        </button>

        <ul class="list-group list-group-flush">
          @forelse ($notes as $note)
          <li class="list-group-item border-0 bg-transparent px-0 mb-2">
            <div class="card shadow-sm rounded-4 overflow-hidden">

              <div class="card-header bg-white py-4 px-4 border-0 icd-header" data-bs-toggle="collapse"
                data-bs-target="#collapse-{{ $note->id }}" style="cursor:pointer">

                <div class="d-flex justify-content-between align-items-start">

                  <div>
                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fs-5 mb-2 me-2">
                      {{ $note->kode }}
                    </span>

                    <button class="badge bg-warning border-0 rounded-pill" data-bs-toggle="modal"
                      data-bs-target="#modalEdit{{ $note->id }}">

                      <i class="fa-solid fa-pen"></i>
                    </button>
                    <button class="badge bg-danger border-0 rounded-pill" data-bs-toggle="modal"
                      data-bs-target="#modalHapus{{ $note->id }}">

                      <i class="fa-solid fa-trash"></i>
                    </button>
                  </div>

                  <div class="ms-3">
                    <i class="fa-solid fa-chevron-down transition"></i>
                  </div>

                </div>
              </div>

              <div class="collapse" id="collapse-{{ $note->id }}">
                <div class="card-body px-4 pt-0">

                  <div class="p-3 rounded-3 bg-light border mb-3">
                    <div class="fw-semibold text-primary mb-1">
                      <i class="fa-solid fa-shield-halved me-2"></i>
                      Kebijakan
                    </div>
                    <p class="mb-0 fw-semibold">
                      {{ $note->kebijakan }}
                    </p>
                  </div>

                  <div class="mb-3">
                    <div class="fw-semibold mb-2">
                      <i class="fa-solid fa-circle-info text-warning me-2"></i>
                      Catatan
                    </div>

                    <p class="mb-0 fw-semibold">
                      {{ $note->catatan }}
                    </p>
                  </div>

                </div>
              </div>

            </div>
          </li>

          <div class="modal fade" id="modalEdit{{ $note->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-xl">
              <div class="modal-content rounded-4 shadow">

                <div class="modal-header border-0 pb-0">
                  <h5 class="modal-title fw-bold">
                    <i class="fa-solid fa-pen text-warning me-2"></i>
                    Edit Catatan Khusus
                  </h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body pt-3">

                  <form method="POST" action="{{ route('catatan-update') }}">
                    @csrf

                    <input type="hidden" value="{{ $note->id }}" name="id">
                    <div class="mb-3">
                      <label class="form-label fw-semibold">Kode</label>
                      <input type="text" name="kode" class="form-control" placeholder="Contoh: A01"
                        value="{{ $note->kode }}" required>
                    </div>

                    <div class="mb-3">
                      <label class="form-label fw-semibold">Kebijakan</label>
                      <textarea name="kebijakan" class="form-control" rows="10" placeholder="Masukkan kebijakan"
                        required>{{ $note->kebijakan }}</textarea>
                    </div>

                    <div class="mb-3">
                      <label class="form-label fw-semibold">Catatan</label>
                      <textarea name="catatan" class="form-control" rows="10" placeholder="Masukkan catatan tambahan"
                        required>{{ $note->kebijakan }}</textarea>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                      <button type="button" class="btn btn-danger" data-bs-dismiss="modal">
                        Cancel
                      </button>
                      <button type="submit" class="btn btn-success px-4">
                        Save
                      </button>
                    </div>

                  </form>

                </div>

              </div>
            </div>
          </div>
          <div class="modal fade" id="modalHapus{{ $note->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
              <div class="modal-content rounded-4 shadow">

                <div class="modal-header border-0 pb-0">
                  <h5 class="modal-title fw-bold">
                    <i class="fa-solid fa-trash text-danger me-2"></i>
                    Delete Confirmation
                  </h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body pt-3">

                  <span>Are you sure to delete this data?</span>
                  <form method="POST" action="{{ route('catatan-delete') }}">
                    @csrf
                    <input type="hidden" value="{{ $note->id }}" name="id">
                    <div class="d-flex justify-content-end gap-2 mt-4">
                      <button type="button" class="btn btn-danger" data-bs-dismiss="modal">
                        Cancel
                      </button>
                      <button type="submit" class="btn btn-success px-4">
                        Save
                      </button>
                    </div>

                  </form>

                </div>

              </div>
            </div>
          </div>
          @empty
          <span class="text-center">No Data</span>
          @endforelse
        </ul>

        @if ($notes->hasPages())
        <div class="mt-4 d-flex justify-content-center">
          {{ $notes->links('pagination::bootstrap-5') }}
        </div>
        @endif

      </div>
    </div>
  </div>


  <div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content rounded-4 shadow">

        <div class="modal-header border-0 pb-0">
          <h5 class="modal-title fw-bold">
            <i class="fa-solid fa-circle-plus text-primary me-2"></i>
            Tambah Catatan
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body pt-3">

          <form method="POST" action="catatan-create">
            @csrf

            <div class="mb-3">
              <label class="form-label fw-semibold">Kode</label>
              <input type="text" name="kode" class="form-control" placeholder="Contoh: A01" required>
            </div>

            <div class="mb-3">
              <label class="form-label fw-semibold">Kebijakan</label>
              <textarea name="kebijakan" class="form-control" rows="3" placeholder="Masukkan kebijakan"
                required></textarea>
            </div>

            <div class="mb-3">
              <label class="form-label fw-semibold">Catatan</label>
              <textarea name="catatan" class="form-control" rows="3" placeholder="Masukkan catatan tambahan"
                required></textarea>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
              <button type="button" class="btn btn-danger" data-bs-dismiss="modal">
                Cancel
              </button>
              <button type="submit" class="btn btn-success px-4">
                Save
              </button>
            </div>

          </form>

        </div>

      </div>
    </div>
  </div>


</x-layout.app>