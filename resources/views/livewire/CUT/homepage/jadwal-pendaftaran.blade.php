<div class="card card-primary card-outline">
    <div class="card-header">
        <h3 class="card-title text-bold text-uppercase">Jadwal Pendaftaran</h3>
        <div class="card-tools">
            <button wire:click="create" class="btn btn-primary btn-xs">Tambah Jadwal</button>
        </div>
    </div>
    <div class="card-body table-responsive p-0">
        @if ($isOpen)
            @include('livewire.homepage.create-jadwal')
        @endif

        <table class="table table-bordered table-condensed table-striped table-sm table-hover text-nowrap">
            <thead class="text-uppercase">
                <tr>
                    <th class="text-center">Gelombang</th>
                    <th class="text-center">Jadwal</th>
                    <th class="text-center">Keterangan</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Pilihan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($jadwals as $jadwal)
                    <tr>
                        <td>{{ $jadwal->judul }}</td>
                        <td>{{ $jadwal->konten }}</td>
                        <td>{{ $jadwal->keterangan }}</td>
                        <td class="text-success text-bold text-center">{{ $jadwal->status }}</td>
                        <td class="text-center">
                            <a class="btn btn-xs btn-success" wire:click="activate({{ $jadwal->id }})">Aktifkan</a>
                            <a class="btn btn-xs btn-warning text-white" wire:click="edit({{ $jadwal->id }})">Edit</a>
                            <a class="btn btn-xs btn-danger" wire:click="delete({{ $jadwal->id }})">Hapus</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
