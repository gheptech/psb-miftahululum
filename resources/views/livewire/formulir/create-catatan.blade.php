<div class="modal @if($isOpen) show @endif" style="display: @if($isOpen) block @else none @endif;" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Catatan</h5>
                <button type="button" class="close" wire:click="closeModal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form>
                    <div class="form-group">
                        <label for="judul">Status</label>
                        <select wire:model="judul" id="judul" class="form-control form-control-sm" required>
                            <option value="">Pilih Status</option>
                            <option value="Diterima">Diterima</option>
                            <option value="Pending">Pending</option>
                        </select>
                        @error('judul') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>                    
                    <div class="form-group">
                        <label for="konten">Konten</label>
                        <textarea wire:model="konten" id="konten" class="form-control form-control-sm"></textarea>
                        @error('konten') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label for="konten">Sub Konten</label>
                        <textarea wire:model="sub_konten" rows="10" id="sub_konten" class="form-control form-control-sm"></textarea>
                        @error('sub_konten') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" wire:click.prevent="store()" class="btn btn-xs btn-primary">Simpan</button>
                <button type="button" wire:click="closeModal" class="btn btn-xs btn-secondary" data-dismiss="modal">Batal</button>
            </div>
        </div>
    </div>
</div>
