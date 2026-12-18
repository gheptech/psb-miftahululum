<x-slot name="title">
    {{ __('Whatsapp') }}
</x-slot>

<x-slot name="infoPage">
    <span class="text-info text-xs text-bold text-uppercase">"digunakan untuk konsultasi online"</span>
</x-slot>

<x-slot name="breadcrumb">
    {{ __('Whatsapp') }}
</x-slot>

<section class="content">
    <div class="container d-flex justify-content-center py-3">
        <div class="col-sm-6">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h6 class="card-title">Pengaturan Nomor WhatsApp</h6>
                </div>
                <div class="card-body">
                    @if (session()->has('message'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('message') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif
    
                    @if ($editMode)
                        <form wire:submit.prevent="save" class="form-horizontal">
                            <div class="form-group">
                                <label for="phone">Nomor WhatsApp:</label>
                                <input type="text" wire:model="phone" id="phone" class="form-control form-control-sm" required>
                                @error('phone') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                            <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                        </form>
                    @else
                        <div class="form-horizontal">
                            <div class="form-group">
                                <label>Nomor WhatsApp Saat Ini:</label>
                                <h3 class="form-control-static text-muted">{{ $existingPhone }}</h3>
                            </div>
                            <button type="button" wire:click="enableEdit" class="btn btn-warning btn-xs text-white">Edit Nomor</button>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @livewire('whatsapp.whatsapp-api-key') 
</section>
