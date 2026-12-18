<div class="card card-primary card-outline">
    <div class="card-header">
        <h3 class="card-title text-bold text-uppercase">Catatan</h3>
        <div class="card-tools">
            <button wire:click="create" class="btn btn-primary btn-xs">Tambah Catatan</button>
        </div>
    </div>
    <div class="card-body table-responsive p-0">
        @if ($isOpen)
            @include('livewire.formulir.create-catatan')
        @endif

        <table class="table table-bordered table-condensed table-striped table-sm table-hover">
            <thead class="text-uppercase">
                <tr>
                    <th class="text-center">Status</th>
                    <th class="text-center">Konten</th>
                    <th class="text-center">Sub Konten</th>
                    <th class="text-center">Pilihan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($catatans as $catatan)
                    <tr>
                        <td class="text-center text-bold @if($catatan->judul == 'Diterima') text-success @elseif($catatan->judul == 'Pending') text-danger @endif">
                            {{ $catatan->judul }}
                        </td>                        
                        <td>{{ $catatan->konten }}</td>
                        <td>{{ $catatan->sub_konten }}</td>
                        <td class="text-center text-nowrap">
                            <button wire:click="edit({{ $catatan->id }})" class="btn btn-warning btn-xs text-white">Edit</button>
                            <button wire:click="delete({{ $catatan->id }})" class="btn btn-danger btn-xs">Hapus</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
