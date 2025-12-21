<x-layout.app :user="$user" title="aturan klaim">

    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12 col-xl-10">

                @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
                    <i class="fa-solid fa-circle-check fs-5 me-2"></i>
                    <span class="fw-semibold">{{ session('success') }}</span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center" role="alert">
                    <i class="fa-solid fa-circle-exclamation fs-5 me-2"></i>
                    <span class="fw-semibold">{{ session('error') }}</span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                <div class="card border-0 shadow rounded-4">

                    <div class="card-header bg-primary py-4">
                        <h4 class="mb-0 fw-bolder d-flex align-items-center gap-2 text-white">
                            <i class="fa-solid fa-book-medical fs-5 text-uppercase"></i>
                            Data aturan klaim
                        </h4>
                    </div>

                    <div class="card-body p-4">

                        <div class="mb-3 text-start">
                            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalAdd">
                                <i class="fa-solid fa-plus"></i> Tambah
                            </button>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover align-middle">
                                <thead class="table-light text-center">
                                    <tr>
                                        <th>No</th>
                                        <th>Kode ICD</th>
                                        <th>Diagnosis</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($icd as $item)
                                    <tr>
                                        <td class="text-center">
                                            {{ $icd->firstItem() + $loop->index }}
                                        </td>
                                        <td class="text-center">{{ $item->kode }}</td>
                                        <td class="text-center">{{ $item->diagnosis }}</td>
                                        <td class="text-center">
                                            <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                                data-bs-target="#modalEdit{{ $item->id }}">
                                                <i class="fa-solid fa-pen"></i>
                                            </button>
                                            <button class="btn btn-danger btn-sm" data-bs-toggle="modal"
                                                data-bs-target="#modalDelete{{ $item->id }}">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td class="text-center" colspan="6">Empty Data</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>

                            @if ($icd->hasPages())
                            <div class="mt-4 d-flex justify-content-end">
                                {{ $icd->links('pagination::bootstrap-5') }}
                            </div>
                            @endif
                        </div>

                        @foreach ($icd as $item)
                        <div class="modal fade" id="modalEdit{{ $item->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-xl">
                                <div class="modal-content">
                                    <div class="modal-header bg-secondary">
                                        <h5 class="modal-title text-white">Update ICD Data</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form action="{{ route('icd-update') }}" method="POST">
                                        @csrf
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label">Kode ICD</label>
                                                <input type="text" class="form-control" required placeholder="Kode ICD"
                                                    name="kode" value="{{ $item->kode }}">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Diagnosis</label>
                                                <input type="text" class="form-control" name="diagnosis" required
                                                    placeholder="Diagnosis" value="{{ $item->diagnosis }}">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Kebijakan</label>
                                                <textarea name="kebijakan" class="form-control" cols="30" rows="3"
                                                    required
                                                    placeholder="Kebijakan Terkait">{{ $item->kebijakan }}</textarea>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Aspek Koding</label>
                                                <textarea name="aspek" class="form-control" cols="30" rows="3" required
                                                    placeholder="Aspek Koding">{{ $item->aspek }}</textarea>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Catatan</label>
                                                <textarea name="catatan" class="form-control" cols="30" rows="3"
                                                    required placeholder="Catatan">{{ $item->catatan }}</textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <input type="number" name="id" value="{{ $item->id }}" hidden>
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-warning">Update</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <div class="modal fade" id="modalDelete{{ $item->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title text-danger">Delete ICD Data</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <p>Are you sure to delete this data?</p>
                                    </div>
                                    <div class="modal-footer">
                                        <form action="{{ route('icd-delete') }}" method="POST">
                                            @csrf
                                            <input type="number" name="id" value="{{ $item->id }}" hidden>
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-danger">Delete</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach

                        <div class="modal fade" id="modalAdd" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-xl">
                                <div class="modal-content">
                                    <div class="modal-header bg-secondary">
                                        <i class="fa-solid fa-plus me-2 text-white"></i>
                                        <h5 class="modal-title text-white">Tambah Aturan Klaim</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form action="{{ route('icd-create') }}" method="POST">
                                        @csrf
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label">Kode ICD</label>
                                                <input type="text" class="form-control" required placeholder="Kode ICD"
                                                    name="kode">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Diagnosis</label>
                                                <input type="text" class="form-control" name="diagnosis" required
                                                    placeholder="Diagnosis">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Kebijakan</label>
                                                <textarea name="kebijakan" class="form-control" cols="30" rows="3"
                                                    required placeholder="Kebijakan Terkait"></textarea>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Aspek Koding</label>
                                                <textarea name="aspek" class="form-control" cols="30" rows="3" required
                                                    placeholder="Aspek Koding"></textarea>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Catatan</label>
                                                <textarea name="catatan" class="form-control" cols="30" rows="3"
                                                    required placeholder="Catatan"></textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-success">Save</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

</x-layout.app>