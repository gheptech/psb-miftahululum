<div class="container d-flex justify-content-center py-3">
    <div class="col-sm-6">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h6 class="card-title">FONNTE API KEY</h6> <small>- Digunakan untuk notifikasi</small>
            </div>
            <div class="card-body">
                @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                @endif
                <form wire:submit.prevent="saveApiKey">
                    <div class="form-group">
                        <label for="fonte_api_key">FONNTE API Key</label>
                        <input type="text" id="fonte_api_key" wire:model="fonte_api_key" class="form-control form-control-sm @error('fonte_api_key') is-invalid @enderror">
                        @error('fonte_api_key') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                </form>
            </div>
        </div>
    </div>
</div>
