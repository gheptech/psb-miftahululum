<x-app-layout>
  <x-slot name="title">
    {{ __('User') }}
  </x-slot>
  <x-slot name="breadcrumb">
    {{ __('Data User') }}
  </x-slot>

  <section class="content">
    <div class="card card-primary card-outline">
      <div class="card-header">
        <h3 class="card-title text-bold text-uppercase">{{ __('Data User') }}</h3>
        @if(Auth::user()->type === 'adminSystem')
        <div class="card-tools">
          <button type="button" class="btn btn-primary btn-sm" onclick="Livewire.dispatch('addUser')" data-toggle="modal" data-target="#createUserModal">Tambah User</button>
        </div>
        @endif
      </div>
      <div class="card-body table-responsive">
        <table id="example1" class="table table-condensed table-striped table-sm table-hover">
          <thead class="text-uppercase">
            <tr>
              <th>{{ __('No') }}</th>
              <th>{{ __('Nama') }}</th>
              <th>{{ __('NIK') }}</th>
              <th>{{ __('Telepon') }}</th>
              <th>{{ __('Email') }}</th>
              @if(Auth::user()->type === 'adminSystem')
              <th>{{ __('Tipe User') }}</th>
              <th>{{ __('Lembaga') }}</th>
              @endif
              <th>{{ __('Pilihan') }}</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($users as $index => $user)
                @if(!($user->name === 'GHEPTECH SOLUSINDO' && $user->type === 'adminSystem'))
                <tr>
                    <td>{{ $index + 1 }}.</td>
                    <td>
                        <a href="{{ route('resume.santri', ['userId' => $user->id]) }}" class="btn btn-xs btn-icon text-primary text-left">
                            {{ $user->name }}
                        </a>
                    </td>
                    <td>{{ $user->biodata->nik ?? '' }}</td>
                    <td>{{ $user->phone }}</td>
                    <td>{{ $user->email }}</td>
                    @if(Auth::user()->type === 'adminSystem')
                    <td>{{ $user->type }}</td>
                    <td>{{ $user->instansi->name ?? '-' }}</td>
                    @endif
                  <td>
                        <div class="d-flex flex-wrap align-items-center">
                          <a href="javascript:void(0)" 
                            onclick="Livewire.dispatch('editUser', { userId: {{ $user->id }} });" 
                            class="text-warning mr-3 d-inline-flex btn-icon">
                              <img src="{{ asset('icon/edit-user.png') }}" width="18" height="18" alt="Edit">
                          </a>
                          <a href="javascript:void(0)" 
                            onclick="confirmDelete({{ $user->id }});" 
                            class="text-danger d-inline-flex btn-icon">
                              <img src="{{ asset('icon/delete.png') }}" width="18" height="18" alt="Delete">
                          </a>
                      </div>
                  </td>
                </tr>
                @endif
            @empty
                <tr>
                    <td colspan="{{ Auth::user()->type === 'adminSystem' ? 7 : 6 }}" class="text-center">{{ __('Tidak ada data untuk ditampilkan.') }}</td>
                </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

      <!-- Modal Create/Edit User -->
    <div class="modal fade" id="createUserModal" tabindex="-1" role="dialog" aria-labelledby="createUserModalLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
          @livewire('user-form')
      </div>
    </div>
      
    <!-- Modal Konfirmasi Hapus -->
    <div class="modal fade" id="confirmDeleteModal" tabindex="-1" role="dialog" aria-labelledby="confirmDeleteLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
          <div class="modal-content">
              <div class="modal-header">
                  <h5 class="modal-title" id="confirmDeleteLabel">Konfirmasi Hapus</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                  </button>
              </div>
              <div class="modal-body">
                  Apakah Anda yakin ingin menghapus akun ini? Semua data dan dokumen terkait akan hilang!
              </div>
              <div class="modal-footer">
                  <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Batal</button>
                  <button type="button" class="btn btn-sm btn-danger" id="confirmDeleteButton" onclick="deleteUser();">Hapus</button>
                  <!-- Form penghapusan -->
                  <form id="deleteForm" method="POST" style="display:inline;">
                      @csrf
                      @method('DELETE')
                  </form>
              </div>
          </div>
      </div>
    </div>
  </section>
</x-app-layout>
    
  {{-- datatable --}}
  <script>
    $(function () {
      $("#example1").DataTable({
        "responsive": true,
        "lengthChange": true,
        "autoWidth": false,
        "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
      });
      // .buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
    });

  </script>

  {{-- listener modal --}}
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const showModal = () => $('#createUserModal').modal('show');
      
      window.addEventListener('show-add-modal', showModal);
      window.addEventListener('show-edit-modal', showModal);
    });
  </script>

  {{-- delete --}}
  <script>
    function confirmDelete(userId) {
        // Simpan userId dalam elemen tersembunyi agar bisa diakses di dalam modal
        document.getElementById('confirmDeleteModal').setAttribute('data-user-id', userId);

        // Tampilkan modal konfirmasi
        $('#confirmDeleteModal').modal('show');
    }

    function deleteUser() {
        // Ambil userId dari elemen tersembunyi
        const userId = document.getElementById('confirmDeleteModal').getAttribute('data-user-id');

        // Temukan form delete dan set action attribute
        const deleteForm = document.getElementById('deleteForm');
        deleteForm.action = `/member/${userId}`;
        
        // Submit form
        deleteForm.submit();
    }
  </script>

  {{-- notification --}}
  <script>
      document.addEventListener('DOMContentLoaded', () => {
          @if(Session::has('success'))
              const event = new CustomEvent('notification', {detail: [{type: 'success', message: "{{ Session::get('success') }}"}]});
              document.dispatchEvent(event);
          @endif
      });
  </script>

{{-- <script>
  function confirmDelete(userId) {
    // Simpan userId dalam elemen HTML agar bisa diakses di dalam modal
    document.getElementById('confirmDeleteButton').setAttribute('data-user-id', userId);

    // Tampilkan modal konfirmasi
    $('#confirmDeleteModal').modal('show');
  }

  function deleteUser() {
    // Ambil userId dari elemen HTML
    const userId = document.getElementById('confirmDeleteButton').getAttribute('data-user-id');

    // Jalankan fungsi delete menggunakan Livewire
    Livewire.dispatch('deleteUser', { userId: userId });

    // Sembunyikan modal setelah penghapusan
    $('#confirmDeleteModal').modal('hide');
  }

  document.addEventListener('DOMContentLoaded', function () {
    window.addEventListener('show-delete-modal', function () {
      deleteUser();
    });
  });
</script> --}}
