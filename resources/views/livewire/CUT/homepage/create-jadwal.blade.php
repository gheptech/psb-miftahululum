<div class="modal @if($isOpen) show @endif" style="display: @if($isOpen) block @else none @endif;" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
      <div class="modal-content">
          <div class="modal-header">
              <h5 class="modal-title">Tambah Jadwal</h5>
              <button type="button" class="close" wire:click="closeModal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
              </button>
          </div>
          <div class="modal-body">
              <form>
                  <div class="form-group">
                      <label for="judul">Gelombang</label>
                      <input type="text" wire:model="judul" id="judul" class="form-control form-control-sm">
                      @error('judul') <span class="text-danger">{{ $message }}</span> @enderror
                  </div>
                  <div class="form-group">
                      <label for="konten">Jadwal</label>
                      <input type="text" wire:model="konten" id="konten" class="form-control form-control-sm">
                      @error('konten') <span class="text-danger">{{ $message }}</span> @enderror
                  </div>
                  <div class="form-group">
                    <label for="keterangan">Keterangan</label>
                    <input type="text" wire:model="keterangan" id="keterangan" class="form-control form-control-sm">
                    @error('keterangan') <span class="text-danger">{{ $message }}</span> @enderror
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
