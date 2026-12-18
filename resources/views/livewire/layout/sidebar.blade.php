<aside class="main-sidebar sidebar-dark-primary elevation-4 text-sm">
        <!-- Brand Logo -->
        <a href="{{ route('dashboard') }}" class="brand-link d-flex align-items-center">
            <img src="{{ asset('logo.jpeg') }}" alt="Logo PSB" class="brand-image img-circle elevation-3" style="opacity: .9">
            <span class="brand-text font-weight-bold text-truncate">PSB MIFTAHUL ULUM</span>
        </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel (optional) -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img class="img-circle elevation-2"
                src="{{ Auth::user()->type == 'user' ? asset('santri.jpeg') : asset('admin.jpeg') }}"
                alt="User Image">
            </div>            
            <div class="info">
                <a href="{{ route('profile') }}" class="d-block">{{ auth()->user()->name }}</a>
            </div>
        </div>

        <!-- SidebarSearch Form -->
        <div class="form-inline">
            <div class="input-group" data-widget="sidebar-search">
                <input class="form-control form-control-sm form-control-sidebar" type="search" placeholder="Cari menu..." aria-label="Cari menu">
                <div class="input-group-append">
                    <button class="btn btn-sm btn-sidebar">
                        <i class="fas fa-search fa-fw"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2 mb-4">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>
                            {{ __('Dashboard') }}
                        </p>
                    </a>
                </li>
                
                @if (Auth::user()->type === 'user')
                    @if ($showLink)
                    <li class="nav-header text-info">PSB</li>
                        <li class="nav-item">
                            <a href="{{ route('pendaftaran') }}" class="nav-link {{ request()->routeIs('pendaftaran') || request()->routeIs('form.pendaftaran') ? 'active' : '' }}">
                                <i class="fas fa-user-plus nav-icon"></i>
                                <p>{{ __('Form Pendaftaran') }}</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('data.pendaftaran-santri') }}" class="nav-link {{ request()->routeIs('data.pendaftaran-santri') ? 'active' : '' }}">
                                <i class="fas fa-file nav-icon"></i>
                                <p>{{ __('Data Pendaftaran') }}</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('resume.santri', ['userId' => Auth::id()]) }}" 
                                class="nav-link {{ request()->routeIs('resume.santri') ? 'active' : '' }}">
                                <i class="fas fa-database nav-icon"></i>
                                <p>{{ __('Resume') }}</p>
                            </a>
                        </li>
                    @endif
                @endif

                @if (Auth::user()->type === 'adminSystem' || Auth::user()->type === 'adminPsb')
                    <li class="nav-header text-info">PSB</li>
                    <li class="nav-item">
                        <a href="{{ route('pendaftaran') }}" class="nav-link {{ request()->routeIs('pendaftaran') || request()->routeIs('form.pendaftaran') ? 'active' : '' }}">                    
                            <i class="fas fa-user-plus nav-icon"></i>
                            <p>{{ __('Form Pendaftaran') }}</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('data.pendaftaran') }}" class="nav-link {{ request()->routeIs('data.pendaftaran') ? 'active' : '' }}">                    
                            <i class="fas fa-database nav-icon"></i>
                            <p>{{ __('Data Pendaftaran') }}</p>
                        </a>
                    </li>
                
                    <li class="nav-header text-info">{{ __('MASTER') }}</li>
                    <li class="nav-item {{ request()->routeIs('document', 'payment') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link {{ request()->routeIs('document', 'payment') ? 'active' : '' }}">
                            <i class="fas fa-cogs nav-icon"></i>
                            <p>
                                {{ __('Setting PSB') }}
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('document') }}" class="nav-link {{ request()->routeIs('document') ? 'active' : '' }}" style="padding-left: 30px;">
                                    <i class="far fa-circle nav-icon" style="font-size: 12px;"></i>
                                    <p>{{ __('Dokumen') }}</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('payment') }}" class="nav-link {{ request()->routeIs('payment') ? 'active' : '' }}" style="padding-left: 30px;">
                                    <i class="far fa-circle nav-icon" style="font-size: 12px;"></i>
                                    <p>{{ __('Pembayaran') }}</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                    @if (Auth::user()->type === 'adminSystem')
                        <li class="nav-item">
                            <a href="{{ route('instansi') }}" class="nav-link {{ request()->routeIs('instansi') ? 'active' : '' }}">
                                <i class="fas fa-school nav-icon"></i>
                                <p>{{ __('Lembaga') }}</p>
                            </a>
                        </li>
                    @endif
                    <li class="nav-item">
                        <a href="{{ route('jurusan') }}" class="nav-link {{ request()->routeIs('jurusan') ? 'active' : '' }}">
                            <i class="fas fa-code-branch nav-icon"></i>
                            <p>{{ __('Jurusan') }}</p>
                        </a>
                    </li>
                @endif
                @if (Auth::user()->type === 'adminSystem')
                    <li class="nav-item ">
                        <a href="{{ route('tahun-ajaran') }}" class="nav-link {{ request()->routeIs('tahun-ajaran') ? 'active' : '' }}">
                            <i class="far fa-calendar nav-icon"></i>
                            <p>{{ __('Tahun Ajaran') }}</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('jadwal.pendaftaran') }}" class="nav-link {{ request()->routeIs('jadwal.pendaftaran') ? 'active' : '' }}">
                            <i class="fas fa-layer-group nav-icon"></i>
                            <p>Jadwal Pendaftaran</p>
                            <span class="right badge badge-danger">New</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('formulir') }}" class="nav-link {{ request()->routeIs('formulir') ? 'active' : '' }}">
                            <i class="fas fa-file-alt nav-icon"></i>
                            <p>{{ __('Formulir') }}</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('informasi') }}" class="nav-link {{ request()->routeIs('informasi') ? 'active' : '' }}">
                            <i class="fas fa-bullhorn nav-icon"></i>
                            <p>{{ __('Pengumuman') }}</p>
                        </a>
                    </li>
                @endif
                
                @if (Auth::user()->type !== 'user')
                    <li class="nav-header text-info">{{ __('SYSTEM') }}</li>
                    <li class="nav-item">
                        <a href="{{ route('member.index') }}" class="nav-link {{ request()->routeIs('member.index') ? 'active' : '' }}">
                            <i class="fas fa-users nav-icon"></i>
                            <p>{{ __('Data User') }}</p>
                        </a>
                    </li>
                    @if (Auth::user()->type === 'adminSystem')
                        <li class="nav-item">
                            <a href="{{ route('portal-menu') }}" class="nav-link {{ request()->routeIs('portal-menu') ? 'active' : '' }}">
                                <i class="fas fa-layer-group nav-icon"></i>
                                <p>{{ __('Portal') }}</p>
                                <span class="right badge badge-danger">New</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('whatsapp') }}" class="nav-link {{ request()->routeIs('whatsapp') ? 'active' : '' }}">
                                <i class="fab fa-whatsapp nav-icon"></i>
                                <p>{{ __('Whatsapp') }}</p>
                            </a>
                        </li>
                    @endif
                @endif
            
                <li class="nav-header text-info">{{ __('EXTRA') }}</li>
                <li class="nav-item">
                    <a href="{{ route('profile') }}" class="nav-link {{ request()->routeIs('profile') ? 'active' : '' }}">
                        <i class="fas fa-user-cog nav-icon"></i>
                        <p>
                            {{ __('Profil') }}
                        </p>
                    </a>
                </li>
            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
</aside>
