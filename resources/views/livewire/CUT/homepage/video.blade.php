<div class="card card-primary card-outline">
    <div class="card-header">
        <h3 class="card-title text-bold text-uppercase">Video Pendaftaran</h3>
        <div class="card-tools">
            <button wire:click="create" class="btn btn-primary btn-xs">Tambah Video</button>
        </div>
    </div>
    <div class="card-body table-responsive p-0">
        @if ($isOpen)
            @include('livewire.homepage.create-video')
        @endif

        <table class="table table-bordered table-condensed table-striped table-sm table-hover text-nowrap">
            <thead>
                <tr>
                    <th class="text-center">Judul</th>
                    <th class="text-center">URL</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($videos as $video)
                    <tr>
                        <td class="text-center">{{ $video->judul }}</td>
                        <td>
                            @if ($video->url)
                                <a href="{{ $video->url }}" target="_blank">{{ $video->url }}</a>
                            @elseif ($video->video_path)
                                <video src="{{ Storage::url($video->video_path) }}" controls width="150"></video>
                            @endif
                        </td>
                        <td class="text-center">
                            <button wire:click="edit({{ $video->id }})" class="btn btn-warning btn-xs text-white">Edit</button>
                            <button wire:click="delete({{ $video->id }})" class="btn btn-danger btn-xs">Hapus</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
