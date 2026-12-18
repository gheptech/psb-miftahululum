<div class="card card-primary card-outline">
    <div class="card-header">
        <h3 class="card-title text-bold text-uppercase">Informasi Dashboard Tambahan</h3>
        <div class="card-tools">
            <button wire:click="create" class="btn btn-primary btn-xs">Tambah Informasi</button>
        </div>
    </div>
    <div class="card-body table-responsive p-0">
        @if ($isOpen)
            @include('livewire.informasi.create-informasi-dashboard-tambahan')
        @endif

        <table class="table table-bordered table-condensed table-striped table-sm table-hover">
            <thead class="text-uppercase">
                <tr>
                    <th>Judul</th>
                    <th>Konten</th>
                    <th class="text-center">Pilihan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($informasis as $informasi)
                    <tr>
                        <td>{{ $informasi->judul }}</td>
                        <td>{{ $informasi->konten }}</td>
                        <td class="text-center text-nowrap">
                            <button wire:click="edit({{ $informasi->id }})" class="btn btn-warning btn-xs text-white">Edit</button>
                            <button wire:click="delete({{ $informasi->id }})" class="btn btn-danger btn-xs">Hapus</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>