<li class="nav-item dropdown">
    <a class="nav-link" data-toggle="dropdown" href="#">
        <i class="far fa-user"></i>
    </a>

    <div class="dropdown-menu dropdown-menu-md dropdown-menu-right">
        <a href="{{ route('profile') }}" class="dropdown-item">
            <i class="fas fa-user mr-2"></i> Profile
        </a>

        <a wire:click="logout" class="dropdown-item" style="cursor: pointer;">
            <i class="fas fa-sign-out-alt mr-2"></i> Logout
        </a>
    </div>
</li>