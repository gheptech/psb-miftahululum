<div class="card card-primary card-outline">
    <div class="card-header">
        <h3 class="card-title text-bold text-uppercase">Tempat Pendaftaran</h3>
        <div class="card-tools">
            <button wire:click="create" class="btn btn-primary btn-xs">Tambah Tempat</button>
        </div>
    </div>
    <div class="card-body table-responsive p-0">
        @if ($isOpen)
            @include('livewire.homepage.create-tempat')
        @endif

        <table class="table table-bordered table-condensed table-striped table-sm table-hover text-nowrap">
            <thead>
                <tr>
                    <th class="text-center">Judul</th>
                    <th class="text-center">Konten</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tempats as $tempat)
                    <tr>
                        <td class="text-center">{{ $tempat->judul }}</td>
                        <td>{{ $tempat->konten }}</td>
                        <td class="text-center">
                            <button wire:click="edit({{ $tempat->id }})" class="btn btn-warning btn-xs text-white">Edit</button>
                            <button wire:click="delete({{ $tempat->id }})" class="btn btn-danger btn-xs">Hapus</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
