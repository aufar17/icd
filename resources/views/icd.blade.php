<x-layout.app :user="$user" title="ICD">

    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12 col-xl-10">

                {{-- Alert Success --}}
                @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
                    <i class="fa-solid fa-circle-check fs-5 me-2"></i>
                    <span class="fw-semibold">{{ session('success') }}</span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                {{-- Alert Error --}}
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
                            <i class="fa-solid fa-book-medical fs-5"></i>
                            Data ICD
                        </h4>
                    </div>

                    <div class="card-body p-4">

                        <div class="mb-3 text-start">
                            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalAdd">
                                <i class="fa-solid fa-plus"></i> Tambah ICD
                            </button>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover align-middle">
                                <thead class="table-light text-center">
                                    <tr>
                                        <th>No</th>
                                        <th>Kode ICD</th>
                                        <th>Diagnosis</th>
                                        <th>Type</th>
                                        <th>Description</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($icd as $item)
                                    <tr>
                                        <td class="text-center">{{ $loop->iteration }}</td>
                                        <td class="text-center">{{ $item->code }}</td>
                                        <td class="text-center">{{ $item->name }}</td>
                                        <td class="text-center">{{ $item->type == 1 ? 'Primer' : 'Sekunder' }}</td>
                                        <td class="text-center">{{ $item->description }}</td>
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
                        </div>

                        @foreach ($icd as $item)
                        <div class="modal fade" id="modalEdit{{ $item->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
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
                                                <input type="text" class="form-control" placeholder="Kode ICD"
                                                    name="code" value="{{ $item->code }}">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Diagnosis</label>
                                                <input type="text" class="form-control" name="name"
                                                    placeholder="Diagnosis" value="{{ $item->name }}">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Tipe Diagnosis</label>
                                                <select name="type" class="form-select" required>
                                                    <option value="" disabled selected>-- Pilih Tipe --</option>
                                                    <option value="1" {{ $item->type == 1 ? 'selected' : '' }}>Primer
                                                    </option>
                                                    <option value="2" {{ $item->type == 2 ? 'selected' : '' }}>Sekunder
                                                    </option>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Deskripsi</label>
                                                <textarea name="description" class="form-control" cols="30" rows="3"
                                                    placeholder="Deskripsi ICD">{{$item->description}}</textarea>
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
                            <div class="modal-dialog modal-dialog-centered ">
                                <div class="modal-content">
                                    <div class="modal-header bg-secondary">
                                        <h5 class="modal-title text-white">New ICD Data</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form action="{{ route('icd-create') }}" method="POST">
                                        @csrf
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label">Kode ICD</label>
                                                <input type="text" class="form-control" placeholder="Kode ICD"
                                                    name="code">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Diagnosis</label>
                                                <input type="text" class="form-control" name="name"
                                                    placeholder="Diagnosis">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Tipe Diagnosis</label>
                                                <select name="type" class="form-select">
                                                    <option value="1">-- Pilih Tipe --</option>
                                                    <option value="1">Primer</option>
                                                    <option value="2">Sekunder</option>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Deskripsi</label>
                                                <textarea name="description" class="form-control" cols="30" rows="3"
                                                    placeholder="Deskripsi ICD"></textarea>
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