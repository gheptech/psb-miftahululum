<div class="card card-primary card-outline">
    <div class="card-header">
        <h3 class="card-title text-bold text-uppercase">Brosur Pendaftaran</h3>
        <div class="card-tools">
            <button wire:click="create" class="btn btn-primary btn-xs">Tambah Brosur</button>
        </div>
    </div>
    <div class="card-body table-responsive p-0">
        @if ($isOpen)
            @include('livewire.homepage.create-brosur')
        @endif

        <table class="table table-bordered table-condensed table-striped table-sm table-hover text-nowrap">
            <thead>
                <tr>
                    <th class="text-center">Judul</th>
                    <th class="text-center">Gambar</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($brosurs as $brosur)
                    <tr>
                        <td class="text-center">{{ $brosur->judul }}</td>
                        <td class="text-center">
                            <img src="{{ Storage::url($brosur->image_path) }}" alt="{{ $brosur->judul }}" width="100">
                        </td>
                        <td class="text-center">
                            <button wire:click="edit({{ $brosur->id }})" class="btn btn-warning btn-xs text-white">Edit</button>
                            <button wire:click="delete({{ $brosur->id }})" class="btn btn-danger btn-xs">Hapus</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
