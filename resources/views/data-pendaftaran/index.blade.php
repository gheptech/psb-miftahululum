<x-app-layout>
  <x-slot name="title">
    {{ __('Data Pendaftaran') }}
  </x-slot>
  <x-slot name="breadcrumb">
    {{ __('Data Pendaftaran') }}
  </x-slot>

  <section class="content">
    {{-- <div class="card card-primary card-outline">
      <div class="card-header">
        <h3 class="card-title text-bold text-uppercase">{{ __('Data Pendaftaran') }}</h3>
        @if(Auth::user()->type === 'adminSystem')
        <div class="card-tools">
          <button type="button" class="btn btn-primary btn-sm" onclick="Livewire.dispatch('addUser')" data-toggle="modal" data-target="#createUserModal">Tambah User</button>
        </div>
        @endif
      </div>
      <div class="card-body table-responsive">
        <table id="data-pendaftaran" class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Gelombang</th>
                    <th>No Daftar</th>
                    <th>User</th>
                    <th>Instansi</th>
                    <th>Jurusan</th>
                    <th>Tahun Ajaran</th>
                    <th>Document</th>
                    <th>Payment</th>
                    <th>Daftar Ulang</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pendaftarans as $pendaftaran)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $pendaftaran->gelombang ?? '-' }}</td>
                        <td>{{ $pendaftaran->no_daftar }}</td>
                        <td>{{ $pendaftaran->user->name }}</td>
                        <td>{{ $pendaftaran->instansi->judul }}</td>
                        <td>{{ $pendaftaran->jurusan->name ?? '-' }}</td>
                        <td>{{ $pendaftaran->tahun_ajaran_id }}</td>
                        <td>{{ $pendaftaran->document }}</td>
                        <td>{{ $pendaftaran->payment }}</td>
                        <td>{{ $pendaftaran->daftar_ulang ?? '-' }}</td>
                        <td>{{ $pendaftaran->status }}</td>
                        <td>
                            <a href="{{ route('data-data-pendaftaran.show', $pendaftaran->id) }}" class="btn btn-info btn-sm">Lihat</a>
                            <a href="{{ route('data-data-pendaftaran.edit', $pendaftaran->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('data-data-pendaftaran.destroy', $pendaftaran->id) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="12" class="text-center">Tidak ada data data-pendaftaran.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
      </div>
    </div> --}}

    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h3>Data Pendaftaran</h3>
                        <a href="{{ route('data-pendaftaran.create') }}" class="btn btn-primary">Tambah Pendaftaran</a>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-sm-2 mt-2">
                                <form action="{{ route('data-pendaftaran.index') }}" method="GET">
                                    <select name="tahunAjaranId" class="form-control form-control-sm" onchange="this.form.submit()">
                                        <option value="">Pilih Tahun Ajaran</option>
                                        @foreach($tahunAjarans as $tahunAjaran)
                                            <option value="{{ $tahunAjaran->id }}" {{ old('tahunAjaranId', $tahunAjaranId) == $tahunAjaran->id ? 'selected' : '' }}>
                                                {{ $tahunAjaran->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </form>
                            </div>
                            @if(Auth::user()->type == 'adminSystem')
                            <div class="col-sm-3 mt-2">
                                <form action="{{ route('data-pendaftaran.index') }}" method="GET">
                                    <select name="instansiId" class="form-control form-control-sm" onchange="this.form.submit()">
                                        <option value="">Pilih Instansi</option>
                                        @foreach($instansis as $instansi)
                                            <option value="{{ $instansi->id }}" {{ old('instansiId', $instansiId) == $instansi->id ? 'selected' : '' }}>
                                                {{ $instansi->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </form>
                            </div>
                            @endif
                        </div>
                        <div class="row">
                            <div class="col-sm-12">
                                <table id="data-pendaftaran" class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Gelombang</th>
                                            <th>No Daftar</th>
                                            <th>User</th>
                                            <th>Instansi</th>
                                            <th>Jurusan</th>
                                            <th>Tahun Ajaran</th>
                                            <th>Document</th>
                                            <th>Payment</th>
                                            <th>Daftar Ulang</th>
                                            <th>Status</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($pendaftarans as $pendaftaran)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $pendaftaran->gelombang ?? '-' }}</td>
                                                <td>{{ $pendaftaran->no_daftar }}</td>
                                                <td>{{ $pendaftaran->user->name }}</td>
                                                <td>{{ $pendaftaran->instansi->judul }}</td>
                                                <td>{{ $pendaftaran->jurusan->name ?? '-' }}</td>
                                                <td>{{ $pendaftaran->tahun_ajaran_id }}</td>
                                                <td>{{ $pendaftaran->document }}</td>
                                                <td>{{ $pendaftaran->payment }}</td>
                                                <td>{{ $pendaftaran->daftar_ulang ?? '-' }}</td>
                                                <td>{{ $pendaftaran->status }}</td>
                                                <td>
                                                    <a href="{{ route('data-pendaftaran.show', $pendaftaran->id) }}" class="btn btn-info btn-sm">Lihat</a>
                                                    <a href="{{ route('data-pendaftaran.edit', $pendaftaran->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                                    <form action="{{ route('data-pendaftaran.destroy', $pendaftaran->id) }}" method="POST" style="display: inline;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="12" class="text-center">Tidak ada data data-pendaftaran.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

  </section>
</x-app-layout>
    
  {{-- datatable --}}
  <script>
    $(function () {
      $("#data-pendaftaran").DataTable({
        "responsive": true,
        "lengthChange": true,
        "autoWidth": false,
        "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
      });
      // .buttons().container().appendTo('#data-pendaftaran_wrapper .col-md-6:eq(0)');
    });

  </script>