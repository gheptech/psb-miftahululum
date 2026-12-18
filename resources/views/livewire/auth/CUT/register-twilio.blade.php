<div class="login-box">
    <div class="card card-outline card-primary">
        <div class="card-header text-center">
                <a href="/"><h4><b>PSB</b>MIFTAHUL ULUM</h4></a>
        </div>
        <div class="card-body register-card-body">
            <p class="login-box-msg">Register a new membership</p>

            <form wire:submit.prevent="register">
                <div class="input-group mb-3">
                    <input type="text" wire:model="name" class="form-control @error('name') is-invalid @enderror" placeholder="Nama Lengkap">
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-user"></span>
                        </div>
                    </div>
                </div>
                @error('name') <span class="text-sm text-danger">{{ $message }}</span> @enderror

                <div class="input-group mb-3">
                    <input type="email" wire:model="email" class="form-control @error('email') is-invalid @enderror" placeholder="Email">
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-envelope"></span>
                        </div>
                    </div>
                </div>
                @error('email') <span class="text-sm text-danger">{{ $message }}</span> @enderror

                <div class="input-group mb-3">
                    <input type="text" wire:model="phone" class="form-control @error('phone') is-invalid @enderror" placeholder="Telepon">
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-envelope"></span>
                        </div>
                    </div>
                </div>
                @error('phone') <span class="text-sm text-danger">{{ $message }}</span> @enderror

                <div class="input-group mb-3">
                    <input type="password" wire:model="password" class="form-control @error('password') is-invalid @enderror" placeholder="Password">
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-lock"></span>
                        </div>
                    </div>
                </div>
                @error('password') <span class="text-sm text-danger">{{ $message }}</span> @enderror

                <div class="input-group mb-3">
                    <input type="password" wire:model="password_confirmation" class="form-control @error('password_confirmation') is-invalid @enderror" placeholder="Retype password">
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-lock"></span>
                        </div>
                    </div>
                </div>
                @error('password_confirmation') <span class="text-sm text-danger">{{ $message }}</span> @enderror

                <div class="row">
                    <div class="col-8">
                        <div class="icheck-primary">
                            <input type="checkbox" id="agreeTerms" name="terms" value="agree" required>
                            <label for="agreeTerms">
                                I agree to the <a href="#">terms</a>
                            </label>
                        </div>
                    </div>
                    <div class="col-4">
                        <button type="submit" class="btn btn-primary btn-block">Register</button>
                    </div>
                </div>
            </form>

            <a href="{{ route('login') }}" class="text-center">I already have a membership</a>
        </div>
    </div>
</div>
