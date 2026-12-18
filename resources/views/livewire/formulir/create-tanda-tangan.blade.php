<div class="modal @if($isOpen) show @endif" style="display: @if($isOpen) block @else none @endif;" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
      <div class="modal-content">
          <div class="modal-header">
              <h5 class="modal-title">Tambah Tanda Tangan</h5>
              <button type="button" class="close" wire:click="closeModal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
              </button>
          </div>
          <div class="modal-body">
              <form>
                  <div class="form-group">
                      <label for="judul">Judul</label>
                      <input type="text" wire:model="judul" id="judul" class="form-control form-control-sm">
                      @error('judul') <span class="text-danger">{{ $message }}</span> @enderror
                  </div>
                  <div class="form-group">
                      <label for="image">Gambar</label>
                      @if ($image)
                          <img src="{{ $image->temporaryUrl() }}" alt="Preview" width="100">
                      @elseif($imagePath)
                          <img src="{{ Storage::url($imagePath) }}" alt="Preview" width="100">
                      @endif
                      <input type="file" wire:model="image" id="image" class="form-control">
                      @error('image') <span class="text-danger">{{ $message }}</span> @enderror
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
