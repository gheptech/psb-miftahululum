<x-app-layout>
    <x-slot name="title">
        {{ __('Profile') }}
    </x-slot>

    <x-slot name="breadcrumb">
        {{ __('Profile') }}
    </x-slot>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-3">
                    <div class="card card-primary card-outline">
                        <div class="card-body box-profile">
                            <div class="text-center">
                                @if (Auth::user()->type == 'user')
                                    <img class="profile-user-img img-fluid img-circle"
                                    src="{{ asset('santri.jpeg') }}"
                                    alt="User profile picture">
                                @else
                                    <img class="profile-user-img img-fluid img-circle"
                                    src="{{ asset('admin.jpeg') }}"
                                    alt="User profile picture">
                                @endif
                            </div>
                            <h3 class="profile-username text-center">{{ Auth::user()->name }}</h3>

                            <p class="text-muted text-center">{{ __('Tanggal Daftar') }}: {{ \Carbon\Carbon::parse(Auth::user()->created_at)->format('d-m-Y') }}</p>

                            {{-- <a href="{{ route('maintenance') }}" class="btn btn-sm btn-primary btn-block"><b>{{ __('Download Resume') }}</b></a> --}}
                        </div>
                    </div>
                </div>
                <div class="col-md-9">
                    <div class="card">
                        <div class="card-header p-2">
                            <ul class="nav nav-pills">
                                <li class="nav-item"><a class="nav-link active" href="#informasi" data-toggle="tab">{{ __('Informasi Akun') }}</a></li>
                                <li class="nav-item"><a class="nav-link" href="#password" data-toggle="tab">{{ __('Update Password') }}</a></li>
                            </ul>
                        </div>
                        <div class="card-body">
                            <div class="tab-content">
                                <div class="active tab-pane" id="informasi">
                                    <livewire:profile.update-profile-information-form />
                                </div>
                                <div class="tab-pane" id="password">
                                    <livewire:profile.update-password-form />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
