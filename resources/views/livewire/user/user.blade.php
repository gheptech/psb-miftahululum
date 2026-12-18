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
                  <button wire:click="create" class="btn btn-primary btn-sm">Tambah User</button>
              </div>
          @endif
      </div>

      <div class="card-body table-responsive">
          @if(Auth::user()->type === 'adminSystem')
              <div class="row">
                  <div class="col-sm-4">
                      <div class="form-group">
                          <select wire:model.live="selectedUserType" id="userType" class="form-control form-control-sm">
                              <option value="">{{ __('Semua User') }}</option>
                              <option value="User">{{ __('User') }}</option>
                              <option value="adminPsb">{{ __('Admin Psb') }}</option>
                              <option value="adminSystem">{{ __('Admin System') }}</option>
                          </select>
                      </div>
                  </div>
                  @if($selectedUserType && $selectedUserType !== 'adminSystem')
                  <div class="col-sm-4">
                      <div class="form-group">
                          <select wire:model.live="selectedInstansiId" id="instansi" class="form-control form-control-sm">
                              <option value="">{{ __('Pilih Instansi') }}</option>
                              @foreach ($instansis as $instansi)
                                  <option value="{{ $instansi->id }}">{{ $instansi->name }}</option>
                              @endforeach
                          </select>
                      </div>
                  </div>
                  @endif
              </div>
          @endif
          <select wire:model.live='perPage'
              class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 ">
              <option value="5">5</option>
              <option value="10">10</option>
              <option value="20">20</option>
              <option value="50">50</option>
              <option value="100">100</option>
          </select>
          <input wire:model.live.debounce.300ms="search" type="text" id="hs-as-table-product-review-search" name="hs-as-table-product-review-search" class="py-2 px-3 ps-11 block w-full bg-gray-50 border border-gray-300 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600" placeholder="Search">
          <table class="table table-condensed table-striped table-sm table-hover text-nowrap">
              <thead>
                  <tr>
                      <th>{{ __('No') }} 
                          <span>
                          @if($sortByColumn === 'no')
                              @if($sortDirection === 'ASC')
                                  ↑
                              @else
                                  ↓
                              @endif
                          @else
                              ↓
                          @endif
                      </span>
                    </th>
                      <th wire:click="setSortFunctionality('name')">{{ __('Nama') }} 
                        <span>
                          @if($sortByColumn === 'name')
                              @if($sortDirection === 'ASC')
                                  ↑
                              @else
                                  ↓
                              @endif
                          @else
                              ↓
                          @endif
                      </span>
                    </th>
                      <th>{{ __('Email') }}
                        <span>
                            @if($sortByColumn === 'email')
                                @if($sortDirection === 'ASC')
                                    ↑
                                @else
                                    ↓
                                @endif
                            @else
                                ↓
                            @endif
                        </span>
                      </th>
                      <th>{{ __('Telepon') }}</th>
                      @if(Auth::user()->type === 'adminSystem')
                          <th>{{ __('Tipe User') }}</th>
                          <th>{{ __('Instansi') }}</th>
                      @endif
                      <th>{{ __('Actions') }}</th>
                  </tr>
              </thead>
              <tbody>
                  @forelse ($users as $index => $user)
                      <tr>
                          <td>{{ ($users->currentPage() - 1) * $users->perPage() + $index + 1 }}</td>
                          <td>
                              <a href="{{ route('resume.santri', ['userId' => $user->id]) }}">
                                  {{ $user->name }}
                              </a>
                          </td>
                          <td>{{ $user->email }}</td>
                          <td>{{ $user->phone }}</td>
                          @if(Auth::user()->type === 'adminSystem')
                          <td>{{ $user->type }}</td>
                          <td>{{ $user->instansi->name ?? '-' }}</td>
                          @endif
                          <td>
                              
                              @if($user->name == 'GHEPTECH SOLUSINDO' && $user->type == 'adminSystem')
                              <!-- Tombol akan disembunyikan ketika kedua kondisi terpenuhi -->
                              @else
                                  @if (Auth::user()->type == 'adminPsb' && $user->type == 'adminPsb' && Auth::user()->id != $user->id) 
                                  <a href="{{ route('resume.santri', ['userId' => $user->id]) }}" title="Detail"> <i class="far fa-eye" style="color:#007bff;"></i></a> | 
                                  <a href="#" title="Edit Password" wire:click.prevent="edit({{ $user->id }})"> <i class="fas fa-edit" style="color: #ffc107;"></i></a> |
                                  <a href="#" title="Hapus User" wire:click="confirmDelete({{ $user->id }})"> <i class="fas fa-trash" style="color: #dc3545;"></i></a>
                                  @else 
                                  <a href="{{ route('resume.santri', ['userId' => $user->id]) }}" title="Detail"> <i class="far fa-eye" style="color:#007bff;"></i></a> | 
                                  <a href="#" title="Edit Password" wire:click.prevent="edit({{ $user->id }})"> <i class="fas fa-edit" style="color: #ffc107;"></i></a> |
                                  <a href="#" title="Hapus User" wire:click="confirmDelete({{ $user->id }})"> <i class="fas fa-trash" style="color: #dc3545;"></i></a>
                                  @endif
                              @endif
                          </td>
                      </tr>
                  @empty
                      <tr>
                          <td colspan="{{ Auth::user()->type === 'adminSystem' ? 7 : 5 }}" class="text-center">{{ __('Tidak ada data untuk ditampilkan.') }}</td>
                      </tr>
                  @endforelse
              </tbody>
              <tfoot> 
                  <tr> 
                      <td colspan="{{ Auth::user()->type === 'adminSystem' ? 7 : 5 }}" class="text-right">
                          <div class="d-flex justify-content-end mt-3"> 
                              <small>{{ $users->links() }} </small>
                          </div> 
                      </td> 
                  </tr> 
              </tfoot>
          </table>
      </div>
  </div>
  
</section>
