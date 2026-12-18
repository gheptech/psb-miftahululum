<form method="POST" action="{{ $action }}">
  @csrf
  @if($method === 'PUT')
      @method('PUT')
  @endif
  <div class="modal-body">
      @if ($errors->any())
          <div class="alert alert-danger">
              <ul>
                  @foreach ($errors->all() as $error)
                      <li>{{ $error }}</li>
                  @endforeach
              </ul>
          </div>
      @endif
      <div class="form-group">
          <label for="name">Nama</label>
          <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name ?? '') }}" required>
          @error('name')
              <div class="invalid-feedback">
                  {{ $message }}
              </div>
          @enderror
      </div>
      <div class="form-group">
          <label for="email">Email</label>
          <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $user->email ?? '') }}" required>
          @error('email')
              <div class="invalid-feedback">
                  {{ $message }}
              </div>
          @enderror
      </div>
      <div class="form-group">
          <label for="phone">Telepon</label>
          <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone', $user->phone ?? '') }}" required>
          @error('phone')
              <div class="invalid-feedback">
                  {{ $message }}
              </div>
          @enderror
      </div>
      <div class="form-group">
          <label for="instansi_id">Instansi</label>
          <select class="form-control @error('instansi_id') is-invalid @enderror" id="instansi_id" name="instansi_id">
              <option value="">{{ __('Pilih Instansi') }}</option>
              @foreach ($instansis as $instansi)
                  <option value="{{ $instansi->id }}" {{ isset($user) && $user->instansi_id == $instansi->id ? 'selected' : '' }}>{{ $instansi->name }}</option>
              @endforeach
          </select>
          @error('instansi_id')
              <div class="invalid-feedback">
                  {{ $message }}
              </div>
          @enderror
      </div>
      <div class="form-group">
          <label for="type">Tipe User</label>
          <select class="form-control @error('type') is-invalid @enderror" id="type" name="type" required>
              <option value="">{{ __('Pilih Tipe User') }}</option>
              <option value="User" {{ isset($user) && $user->type == 'User' ? 'selected' : '' }}>User</option>
              <option value="adminPsb" {{ isset($user) && $user->type == 'adminPsb' ? 'selected' : '' }}>Admin Psb</option>
              <option value="adminSystem" {{ isset($user) && $user->type == 'adminSystem' ? 'selected' : '' }}>Admin System</option>
            </select>
            @error('type')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password">
            @if($method === 'PUT')
                <small class="form-text text-muted">Kosongkan jika tidak ingin mengubah password</small>
            @endif
            @error('password')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Save</button>
    </div>
  </form>
  