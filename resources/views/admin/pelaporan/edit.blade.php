{{-- @extends('admin.layout.main')

@section('content')
<main>
    <div class="container-fluid px-4">
        <h3 class="mt-4"><b>TAMBAH LAPORAN</b></h3>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active"><a href="#">Dashboard</a></li>
            <li class="breadcrumb-item active">Tambah Laporan</li>
        </ol>

        <div class="card mb-4">
            <div class="card-header">
                <b>FORM LAPORAN</b>
            </div>
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('Pelaporan.store') }}" method="POST">
                    @csrf
                    <div class="form-group row mb-3">
                        <label for="kejadian" class="col-sm-2 col-form-label">Kejadian</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" id="kejadian" name="kejadian" required>
                        </div>
                    </div>

                    <div class="form-group row mb-3">
                        <label for="jenis_kejadian" class="col-sm-2 col-form-label">Jenis Kejadian</label>
                        <div class="col-sm-10">
                            <select class="form-select" id="jenis_kejadian" name="jenis_kejadian" required>
                                <option value="kebakaran">Kebakaran</option>
                                <option value="penyelamatan">Penyelamatan</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row mb-3">
                        <label for="hari_kejadian" class="col-sm-2 col-form-label">Hari Kejadian</label>
                        <div class="col-sm-10">
                            <input type="date" class="form-control" id="hari_kejadian" name="hari_kejadian" required>
                            <small class="form-text text-muted">Format: Tanggal-Bulan-Tahun</small>
                        </div>
                    </div>

                    <div class="form-group row mb-3">
                        <label class="col-sm-2 col-form-label">Waktu Laporan</label>
                        <div class="col-sm-10 row">
                            <div class="col-md-3">
                                <label for="laporan_masuk" class="form-label">Laporan Masuk</label>
                                <input type="time" class="form-control" id="laporan_masuk" name="laporan_masuk" required>
                                <small class="form-text text-muted">Format: HH:MM AM/PM</small>
                            </div>
                            <div class="col-md-3">
                                <label for="berangkat" class="form-label">Berangkat</label>
                                <input type="time" class="form-control" id="berangkat" name="berangkat" required>
                                <small class="form-text text-muted">Format: HH:MM AM/PM</small>
                            </div>
                            <div class="col-md-3">
                                <label for="tiba" class="form-label">Tiba</label>
                                <input type="time" class="form-control" id="tiba" name="tiba" required>
                                <small class="form-text text-muted">Format: HH:MM AM/PM</small>
                            </div>
                            <div class="col-md-3">
                                <label for="selesai" class="form-label">Selesai</label>
                                <input type="time" class="form-control" id="selesai" name="selesai" required>
                                <small class="form-text text-muted">Format: HH:MM AM/PM</small>
                            </div>
                        </div>
                    </div>

                    <div class="form-group row mb-3">
                        <label for="lokasi" class="col-sm-2 col-form-label">Lokasi</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" id="lokasi" name="lokasi">
                        </div>
                    </div>

                    <div class="form-group row mb-3">
                        <label for="pelapor" class="col-sm-2 col-form-label">Pelapor</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" id="pelapor" name="pelapor">
                        </div>
                    </div>

                    <div class="form-group row mb-3">
                        <label for="pemilik" class="col-sm-2 col-form-label">Pemilik</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" id="pemilik" name="pemilik">
                        </div>
                    </div>

                    <div class="form-group row mb-3">
                        <label for="penyebab" class="col-sm-2 col-form-label">Penyebab</label>
                        <div class="col-sm-10">
                            <textarea class="form-control" id="penyebab" name="penyebab"></textarea>
                        </div>
                    </div>

                    <div class="form-group row mb-3">
                        <label for="kerugian" class="col-sm-2 col-form-label">Kerugian</label>
                        <div class="col-sm-10">
                            <textarea class="form-control" id="kerugian" name="kerugian"></textarea>
                        </div>
                    </div>

                    <div class="form-group row mb-3">
                        <label for="korban" class="col-sm-2 col-form-label">Korban</label>
                        <div class="col-sm-10">
                            <textarea class="form-control" id="korban" name="korban"></textarea>
                        </div>
                    </div>

                    <div class="form-group row mb-3">
                        <label for="kendala" class="col-sm-2 col-form-label">Kendala</label>
                        <div class="col-sm-10">
                            <textarea class="form-control" id="kendala" name="kendala"></textarea>
                        </div>
                    </div>

                    <div class="form-group row mb-3">
                        <label for="mobil_dinas" class="col-sm-2 col-form-label">Mobil Dinas</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" id="mobil_dinas" name="mobil_dinas">
                        </div>
                    </div>

                    <div class="form-group row mb-3">
                        <label class="col-sm-2 col-form-label">Personil</label>
                        <div class="col-sm-10">
                            @foreach ($personnels as $personnel)
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="personil{{ $personnel->id }}" name="personil[]" value="{{ $personnel->personil }}">
                                    <label class="form-check-label" for="personil{{ $personnel->id }}">{{ $personnel->personil }}</label>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan</button>
                </form>
            </div>
        </div>
    </div>
</main>
@endsection --}}

{{-- sebelum revisian --}}
{{-- @extends('admin.layout.main')

@section('content')
<main>
    <div class="container-fluid px-4">
        <h3 class="mt-4"><b>EDIT LAPORAN</b></h3>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active"><a href="{{ route('DashboardAdmin') }}">Dashboard</a></li>
            <li class="breadcrumb-item active"><a href="{{ route('Pelaporan.button_perkejadian') }}">Penanganan Pelaporan</a></li>
            <li class="breadcrumb-item active">Edit Laporan</li>
        </ol>

        <div class="card mb-4">
            <div class="card-header">
                <b>FORM LAPORAN</b>
            </div>
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('Pelaporan.update', $laporan->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-group row mb-3">
                        <label for="kejadian" class="col-sm-2 col-form-label">Kejadian</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" id="kejadian" name="kejadian" value="{{ old('kejadian', $laporan->kejadian) }}" required>
                        </div>
                    </div>

                    <div class="form-group row mb-3">
                        <label for="jenis_kejadian" class="col-sm-2 col-form-label">Jenis Kejadian</label>
                        <div class="col-sm-10">
                            <select class="form-select" id="jenis_kejadian" name="jenis_kejadian" required>
                                <option value="kebakaran" {{ $laporan->jenis_kejadian == 'kebakaran' ? 'selected' : '' }}>Kebakaran</option>
                                <option value="penyelamatan" {{ $laporan->jenis_kejadian == 'penyelamatan' ? 'selected' : '' }}>Penyelamatan</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row mb-3">
                        <label for="hari_kejadian" class="col-sm-2 col-form-label">Hari Kejadian</label>
                        <div class="col-sm-10">
                            <input type="date" class="form-control" id="hari_kejadian" name="hari_kejadian" value="{{ old('hari_kejadian', $laporan->hari_kejadian) }}" required>
                            <small class="form-text text-muted">Format: Tanggal-Bulan-Tahun</small>
                        </div>
                    </div>

                    <div class="form-group row mb-3">
                        <label class="col-sm-2 col-form-label">Waktu Laporan</label>
                        <div class="col-sm-10 row">
                            <div class="col-md-3">
                                <label for="laporan_masuk" class="form-label">Laporan Masuk</label>
                                <input type="time" class="form-control" id="laporan_masuk" name="laporan_masuk" value="{{ old('laporan_masuk', $laporan->laporan_masuk) }}" required>
                                <small class="form-text text-muted">Format: HH:MM AM/PM</small>
                            </div>
                            <div class="col-md-3">
                                <label for="berangkat" class="form-label">Berangkat</label>
                                <input type="time" class="form-control" id="berangkat" name="berangkat" value="{{ old('berangkat', $laporan->berangkat) }}" required>
                                <small class="form-text text-muted">Format: HH:MM AM/PM</small>
                            </div>
                            <div class="col-md-3">
                                <label for="tiba" class="form-label">Tiba</label>
                                <input type="time" class="form-control" id="tiba" name="tiba" value="{{ old('tiba', $laporan->tiba) }}" required>
                                <small class="form-text text-muted">Format: HH:MM AM/PM</small>
                            </div>
                            <div class="col-md-3">
                                <label for="selesai" class="form-label">Selesai</label>
                                <input type="time" class="form-control" id="selesai" name="selesai" value="{{ old('selesai', $laporan->selesai) }}" required>
                                <small class="form-text text-muted">Format: HH:MM AM/PM</small>
                            </div>
                        </div>
                    </div>

                    <div class="form-group row mb-3">
                        <label for="lokasi" class="col-sm-2 col-form-label">Lokasi</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" id="lokasi" name="lokasi" value="{{ old('lokasi', $laporan->lokasi) }}">
                        </div>
                    </div>

                    <div class="form-group row mb-3">
                        <label for="pelapor" class="col-sm-2 col-form-label">Pelapor</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" id="pelapor" name="pelapor" value="{{ old('pelapor', $laporan->pelapor) }}">
                        </div>
                    </div>

                    <div class="form-group row mb-3">
                    <label for="data_diri" class="col-sm-2 col-form-label">Data Diri (NIK) </label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" id="data_diri" name="data_diri" value="{{ old('data_diri', $laporan->data_diri) }}">
                        </div>
                    </div>

                    <div class="form-group row mb-3">
                        <label for="pemilik" class="col-sm-2 col-form-label">Pemilik</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" id="pemilik" name="pemilik" value="{{ old('pemilik', $laporan->pemilik) }}">
                        </div>
                    </div>

                    <div class="form-group row mb-3">
                        <label for="penyebab" class="col-sm-2 col-form-label">Penyebab</label>
                        <div class="col-sm-10">
                            <textarea class="form-control" id="penyebab" name="penyebab">{{ old('penyebab', $laporan->penyebab) }}</textarea>
                        </div>
                    </div>

                    <div class="form-group row mb-3">
                        <label for="kerugian" class="col-sm-2 col-form-label">Kerugian</label>
                        <div class="col-sm-10">
                            <textarea class="form-control" id="kerugian" name="kerugian">{{ old('kerugian', $laporan->kerugian) }}</textarea>
                        </div>
                    </div>

                    <div class="form-group row mb-3">
                        <label for="korban" class="col-sm-2 col-form-label">Korban</label>
                        <div class="col-sm-10">
                            <textarea class="form-control" id="korban" name="korban">{{ old('korban', $laporan->korban) }}</textarea>
                        </div>
                    </div>

                    <div class="form-group row mb-3">
                        <label for="kendala" class="col-sm-2 col-form-label">Kendala</label>
                        <div class="col-sm-10">
                            <textarea class="form-control" id="kendala" name="kendala">{{ old('kendala', $laporan->kendala) }}</textarea>
                        </div>
                    </div>

                    <div class="form-group row mb-3">
                        <label for="mobil_dinas" class="col-sm-2 col-form-label">Mobil Dinas</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" id="mobil_dinas" name="mobil_dinas" value="{{ old('mobil_dinas', $laporan->mobil_dinas) }}">
                        </div>
                    </div>

                    <div class="form-group row mb-3">
                        <label class="col-sm-2 col-form-label">Personil</label>
                        <div class="col-sm-10">
                            @foreach ($personnels as $personnel)
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="personil{{ $personnel->id }}" name="personil[]" value="{{ $personnel->personil }}"
                                    {{ in_array($personnel->personil, $selectedPersonil) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="personil{{ $personnel->id }}">{{ $personnel->personil }}</label>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="form-group row mb-3">
                        <div class="text-center">
                            <button type="submit" class="btn btn-primary">Update</button>
                            <a href="{{ route('Pelaporan.button_perkejadian') }}" class="btn btn-secondary">Batal</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>
@endsection --}}

@extends('admin.layout.main')

@section('content')
    <main>
        <div class="container-fluid px-4">
            <h3 class="mt-4"><b>EDIT LAPORAN</b></h3>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active"><a href="{{ route('DashboardAdmin') }}">Dashboard</a></li>
                <li class="breadcrumb-item active"><a href="{{ route('Pelaporan.index') }}">Laporan</a></li>
                <li class="breadcrumb-item active">Edit Laporan</li>
            </ol>

            <div class="card mb-4">
                <div class="card-header"><b>FORM EDIT LAPORAN</b></div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('Pelaporan.update', $laporan->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- Form Input Objek Kejadian -->
                        <div class="form-group row mb-3">
                            <label for="objek_kejadian" class="col-sm-2 col-form-label">Objek Kejadian</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" id="objek_kejadian" name="objek_kejadian"
                                    value="{{ old('objek_kejadian', $laporan->objek_kejadian) }}" required>
                            </div>
                        </div>

                        <!-- Form Input Jenis Kejadian -->
                        <div class="form-group row mb-3">
                            <label for="jenis_kejadian" class="col-sm-2 col-form-label">Jenis Kejadian</label>
                            <div class="col-sm-10">
                                <select class="form-select" id="jenis_kejadian" name="jenis_kejadian" required>
                                    <option value="kebakaran"
                                        {{ old('jenis_kejadian', $laporan->jenis_kejadian) == 'kebakaran' ? 'selected' : '' }}>
                                        Kebakaran</option>
                                    <option value="non-kebakaran"
                                        {{ old('jenis_kejadian', $laporan->jenis_kejadian) == 'non-kebakaran' ? 'selected' : '' }}>
                                        Non-kebakaran</option>
                                </select>
                            </div>
                        </div>

                        <!-- Form Input Hari Kejadian -->
                        <div class="form-group row mb-3">
                            <label for="hari_kejadian" class="col-sm-2 col-form-label">Hari Kejadian</label>
                            <div class="col-sm-10">
                                <input type="date" class="form-control" id="hari_kejadian" name="hari_kejadian"
                                    value="{{ old('hari_kejadian', $laporan->hari_kejadian) }}" required>
                                <small class="form-text text-muted">Format: Tanggal-Bulan-Tahun</small>
                            </div>
                        </div>

                        <!-- Form Input Waktu -->
                        {{-- <div class="form-group row mb-3">
                            <label class="col-sm-2 col-form-label">Waktu Laporan</label>
                            <div class="col-sm-10 row">
                                <div class="col-md-3">
                                    <label for="laporan_masuk" class="form-label">Laporan Masuk</label>
                                    <input type="time" class="form-control" id="laporan_masuk" name="laporan_masuk"
                                        value="{{ old('laporan_masuk', $laporan->laporan_masuk) }}" required>
                                </div>
                                <div class="col-md-3">
                                    <label for="berangkat" class="form-label">Berangkat</label>
                                    <input type="time" class="form-control" id="berangkat" name="berangkat"
                                        value="{{ old('berangkat', $laporan->berangkat) }}" required>
                                </div>
                                <div class="col-md-3">
                                    <label for="tiba" class="form-label">Tiba</label>
                                    <input type="time" class="form-control" id="tiba" name="tiba"
                                        value="{{ old('tiba', $laporan->tiba) }}" required>
                                </div>
                                <div class="col-md-3">
                                    <label for="penanganan" class="form-label">Penanganan</label>
                                    <input type="time" class="form-control" id="penanganan" name="penanganan"
                                        value="{{ old('penanganan', $laporan->penanganan) }}" required>
                                </div>
                            </div>
                        </div> --}}
                        <div class="form-group row mb-3">
                            <label class="col-sm-2 col-form-label">Waktu Laporan</label>
                            <div class="col-sm-10 row">
                                <div class="col-md-3">
                                    <label for="laporan_masuk" class="form-label">Laporan Masuk</label>
                                    <input type="text" class="form-control" id="laporan_masuk" name="laporan_masuk"
                                        value="{{ old('laporan_masuk', $laporan->laporan_masuk) }}"
                                        placeholder="hh:mm:ss" pattern="([0-1]?[0-9]|2[0-3]):([0-5]?[0-9]):([0-5]?[0-9])"
                                        title="Format waktu yang benar adalah hh:mm:ss" required>
                                </div>
                                <div class="col-md-3">
                                    <label for="berangkat" class="form-label">Berangkat</label>
                                    <input type="text" class="form-control" id="berangkat" name="berangkat"
                                        value="{{ old('berangkat', $laporan->berangkat) }}"
                                        placeholder="hh:mm:ss" pattern="([0-1]?[0-9]|2[0-3]):([0-5]?[0-9]):([0-5]?[0-9])"
                                        title="Format waktu yang benar adalah hh:mm:ss" required>
                                </div>
                                <div class="col-md-3">
                                    <label for="tiba" class="form-label">Tiba</label>
                                    <input type="text" class="form-control" id="tiba" name="tiba"
                                        value="{{ old('tiba', $laporan->tiba) }}"
                                        placeholder="hh:mm:ss" pattern="([0-1]?[0-9]|2[0-3]):([0-5]?[0-9]):([0-5]?[0-9])"
                                        title="Format waktu yang benar adalah hh:mm:ss" required>
                                </div>
                                <div class="col-md-3">
                                    <label for="penanganan" class="form-label">Penanganan</label>
                                    <input type="text" class="form-control" id="penanganan" name="penanganan"
                                        value="{{ old('penanganan', $laporan->penanganan) }}"
                                        placeholder="hh:mm:ss" pattern="([0-1]?[0-9]|2[0-3]):([0-5]?[0-9]):([0-5]?[0-9])"
                                        title="Format waktu yang benar adalah hh:mm:ss" required>
                                </div>
                            </div>
                        </div>


                        <!-- Form Input Lokasi -->
                        <div class="form-group row mb-3">
                            <label for="lokasi" class="col-sm-2 col-form-label">Lokasi</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" id="lokasi" name="lokasi"
                                    value="{{ old('lokasi', $laporan->lokasi) }}">
                            </div>
                        </div>

                        <!-- Form Input Pelapor -->
                        <div class="form-group row mb-3">
                            <label for="pelapor" class="col-sm-2 col-form-label">Pelapor</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" id="pelapor" name="pelapor"
                                    value="{{ old('pelapor', $laporan->pelapor) }}" required>
                            </div>
                        </div>

                        <!-- Form Input Data Diri Pelapor -->
                        <div class="form-group row mb-3">
                            <label for="NIK" class="col-sm-2 col-form-label">NIK</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" id="NIK" name="NIK"
                                    value="{{ old('NIK', $laporan->NIK) }}" required>
                            </div>
                        </div>

                        <!-- Form Input Jenis Kelamin -->
                        <div class="form-group row mb-3">
                            <label for="jenis_kelamin" class="col-sm-2 col-form-label">Jenis Kelamin</label>
                            <div class="col-sm-10">
                                <select class="form-select" id="jenis_kelamin" name="jenis_kelamin" required>
                                    <option value="laki-laki"
                                        {{ old('jenis_kelamin', $laporan->jenis_kelamin) == 'laki-laki' ? 'selected' : '' }}>
                                        Laki-laki</option>
                                    <option value="perempuan"
                                        {{ old('jenis_kelamin', $laporan->jenis_kelamin) == 'perempuan' ? 'selected' : '' }}>
                                        Perempuan</option>
                                </select>
                            </div>
                        </div>

                        <!-- Form Input Kerugian -->
                        <div class="form-group row mb-3">
                            <label for="kerugian" class="col-sm-2 col-form-label">Kerugian</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" id="kerugian" name="kerugian"
                                    value="{{ old('kerugian', $laporan->kerugian) }}">
                            </div>
                        </div>

                        <!-- Form Input Kendala -->
                        <div class="form-group row mb-3">
                            <label for="kendala" class="col-sm-2 col-form-label">Kendala</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" id="kendala" name="kendala"
                                    value="{{ old('kendala', $laporan->kendala) }}">
                            </div>
                        </div>

                        <!-- Input Pemilik -->
                        <div class="form-group row mb-3">
                            <label for="pemilik" class="col-sm-2 col-form-label">Pemilik</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" id="pemilik" name="pemilik"
                                    value="{{ old('pemilik', $laporan->pemilik) }}">
                            </div>
                        </div>

                        <!-- Input Penyebab -->
                        <div class="form-group row mb-3">
                            <label for="text" class="col-sm-2 col-form-label">Penyebab</label>
                            <div class="col-sm-10">
                                <textarea class="form-control" id="penyebab" name="penyebab" rows="3">{{ old('penyebab', $laporan->penyebab) }}</textarea>
                            </div>
                        </div>

                        <!-- Input Meninggal -->
                        <div class="form-group row mb-3">
                            <label for="meninggal" class="col-sm-2 col-form-label">Meninggal</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" id="meninggal" name="meninggal"
                                    value="{{ old('meninggal', $laporan->meninggal) }}">
                            </div>
                        </div>

                        <!-- Input Luka Berat -->
                        <div class="form-group row mb-3">
                            <label for="luka_berat" class="col-sm-2 col-form-label">Luka Berat</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" id="luka_berat" name="luka_berat"
                                    value="{{ old('luka_berat', $laporan->luka_berat) }}">
                            </div>
                        </div>

                        <!-- Input Luka Ringan -->
                        <div class="form-group row mb-3">
                            <label for="luka_ringan" class="col-sm-2 col-form-label">Luka Ringan</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" id="luka_ringan" name="luka_ringan"
                                    value="{{ old('luka_ringan', $laporan->luka_ringan) }}">
                            </div>
                        </div>

                        <!-- Input Kendala -->
                        <div class="form-group row mb-3">
                            <label for="kendala" class="col-sm-2 col-form-label">Kendala</label>
                            <div class="col-sm-10">
                                <textarea class="form-control" id="kendala" name="kendala" rows="3">{{ old('kendala', $laporan->kendala) }}</textarea>
                            </div>
                        </div>

                        <!-- Input Mobil Dinas -->
                        <div class="form-group row mb-3">
                            <label for="mobil_dinas" class="col-sm-2 col-form-label">Mobil Dinas</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" id="mobil_dinas" name="mobil_dinas"
                                    value="{{ old('mobil_dinas', $laporan->mobil_dinas) }}">
                            </div>
                        </div>

                        <!-- Input Personil -->
                        <div class="form-group row mb-3">
                            <label class="col-sm-2 col-form-label">Personil</label>
                            <div class="col-sm-10">
                                @foreach ($personnels as $personnel)
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input"
                                            id="personil{{ $personnel->id }}" name="personil[]"
                                            value="{{ $personnel->personil }}"
                                            {{ in_array($personnel->personil, $selectedPersonil) ? 'checked' : '' }}>
                                        <label class="form-check-label"
                                            for="personil{{ $personnel->id }}">{{ $personnel->personil }}</label>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Input Dokumentasi -->
                        <div class="form-group row mb-3">
                            <label for="dokumentasi" class="col-sm-2 col-form-label">Dokumentasi</label>
                            <div class="col-sm-10">
                                <input type="file" class="form-control" id="dokumentasi" name="dokumentasi"
                                    accept="image/*">
                                @if ($laporan->dokumentasi)
                                    <small class="text-muted">Dokumentasi lama: <a
                                            href="{{ asset('storage/' . $laporan->dokumentasi) }}" target="_blank">Lihat
                                            gambar</a></small>
                                @endif
                            </div>
                        </div>

                        <!-- Tombol Submit -->
                        {{-- <div class="form-group row mb-3">
                            <div class="col-sm-10 offset-sm-2">
                                <button type="submit" class="btn btn-primary">Simpan</button>
                                <a href="{{ route('Pelaporan.index') }}" class="btn btn-secondary">Kembali</a>
                            </div>
                        </div> --}}
                        <div class="form-group row mb-3">
                            <div class="text-center">
                                <button type="submit" class="btn btn-primary">Simpan</button>
                                <a href="{{ route('Pelaporan.index') }}" class="btn btn-secondary">Kembali</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
@endsection
