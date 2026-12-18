<div class="card card-primary card-outline">
    <div class="card-header">
        <h3 class="card-title text-bold text-uppercase">Tanda Tangan Formulir</h3>
        {{-- <div class="card-tools">
            <button wire:click="create" class="btn btn-primary btn-xs">Tambah Tanda Tangan</button>
        </div> --}}
    </div>
    <div class="card-body table-responsive p-0">
        @if ($isOpen)
            @include('livewire.formulir.create-tanda-tangan')
        @endif

        <table class="table table-bordered table-condensed table-striped table-sm table-hover text-nowrap">
            <thead class="text-uppercase">
                <tr>
                    <th class="text-center">Judul</th>
                    <th class="text-center">Gambar</th>
                    <th class="text-center">Pilihan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tandaTangans as $tandaTangan)
                    <tr>
                        <td class="text-center">{{ $tandaTangan->judul }}</td>
                        <td class="text-center">
                            <img src="{{ Storage::url($tandaTangan->image_path) }}" alt="{{ $tandaTangan->judul }}" width="100">
                        </td>
                        <td class="text-center">
                            <button wire:click="edit({{ $tandaTangan->id }})" class="btn btn-warning btn-xs text-white">Edit</button>
                            <button wire:click="delete({{ $tandaTangan->id }})" class="btn btn-danger btn-xs">Hapus</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
