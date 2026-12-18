<div class="modal-content">
    <div class="modal-header">
        <h5 class="modal-title" id="createUserModalLabel">
            {{ $isEditMode ? 'Edit User' : 'Tambah User' }}
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="modal-body">
        <form wire:submit.prevent="save">
            <div class="modal-body">
                <div class="form-group">
                    <label for="name">Nama</label>
                    <input type="text" class="form-control form-control-sm @error('name') is-invalid @enderror" wire:model="name" id="name" required>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" class="form-control form-control-sm @error('email') is-invalid @enderror" wire:model="email" id="email" required>
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label for="phone">Telepon</label>
                    <input type="text" class="form-control form-control-sm @error('phone') is-invalid @enderror" wire:model="phone" id="phone" required>
                    @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" class="form-control form-control-sm @error('password') is-invalid @enderror" wire:model="password" id="password">
                    @if($userId)
                        <small class="form-text text-muted">Kosongkan jika tidak ingin mengubah password</small>
                    @endif
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <!-- Menyesuaikan pilihan tipe pengguna berdasarkan siapa yang mengakses -->
                @if(Auth::user()->type === 'adminSystem')
                    <div class="form-group">
                        <label for="type">Tipe User</label>
                        <select class="form-control form-control-sm @error('type') is-invalid @enderror" wire:model.live="type" id="type" required>
                            <option value="">{{ __('Pilih Tipe User') }}</option>
                            <option value="user">User</option>
                            <option value="adminPsb">Admin Psb</option>
                            <option value="adminSystem">Admin System</option>
                        </select>
                        @if($type === 'user')
                            <small class="form-text text-muted">( Tipe = User ) tidak bisa diberi lembaga karena satu user bisa mendaftar di beberapa lembaga. </small>
                        @endif
                        @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    @if($type === 'adminPsb')
                        <div class="form-group">
                            <label for="instansi_id">Lembaga</label>
                            <select class="form-control form-control-sm @error('instansi_id') is-invalid @enderror" wire:model.live="instansi_id" id="instansi_id">
                                <option value="">{{ __('Pilih Lembaga') }}</option>
                                @foreach ($instansis as $instansi)
                                    <option value="{{ $instansi->id }}">{{ $instansi->name }}</option>
                                @endforeach
                            </select>
                            @error('instansi_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    @endif
                @else
                    <input type="hidden" wire:model="type" value="user">
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-sm btn-primary">Save</button>
            </div>
        </form>
    </div>
</div>
