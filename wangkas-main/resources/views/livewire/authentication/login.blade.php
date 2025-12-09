<div>
    {{-- Custom CSS untuk halaman ini --}}
    <style>
        .auth-bg {
            /* 1. BACKGROUND FOTO */
            background: url('{{ asset("img/backround-login-kelastkj.jpg") }}');
            
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        /* 2. OVERLAY GELAP (Tipis saja) */
        .auth-bg::before {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0, 0, 0, 0.2); 
            z-index: 1;
        }

        .login-card {
            /* 3. EFEK KACA LEBIH BENING (BLUR DIKURANGI) */
            /* Background putih sangat tipis (0.15) */
            background: rgba(255, 255, 255, 0.15); 
            
            /* BLUR DITURUNKAN: Dari 15px jadi 3px biar background jelas */
            backdrop-filter: blur(3px); 
            -webkit-backdrop-filter: blur(3px);

            border-radius: 20px;
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
            
            width: 100%;
            max-width: 420px;
            padding: 2.5rem;
            position: relative;
            overflow: hidden;
            z-index: 2;
            
            border: 1px solid rgba(255, 255, 255, 0.3); 
        }

        /* Garis Pelangi di Atas Kartu */
        .login-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(to right, #0061f2, #6900f2);
        }

        .logo-container img {
            height: 100px;
            width: auto;
            margin-bottom: 1rem;
            filter: drop-shadow(0 5px 5px rgba(0,0,0,0.2));
        }

        /* 4. TEKS JUDUL (Hitam Tebal dengan Shadow Putih Kuat) */
        h4, .judul-sekolah {
            color: #000000 !important; 
            font-weight: 900 !important; 
            /* Shadow dipertebal supaya kebaca di atas foto yang ramai */
            text-shadow: 2px 2px 0px rgba(255, 255, 255, 0.8);
            letter-spacing: 1px;
        }

        .subjudul {
            color: #000000 !important;
            font-weight: 700 !important;
            text-shadow: 1px 1px 0px rgba(255, 255, 255, 0.8);
        }

        /* 5. INPUT FORM */
        .form-control {
            border-radius: 10px;
            padding: 12px 15px;
            font-size: 0.95rem;
            /* Agak lebih putih (0.75) biar inputnya kontras */
            background: rgba(255, 255, 255, 0.75); 
            border: 1px solid rgba(255, 255, 255, 0.5);
            color: #000;
            font-weight: 600;
        }

        .form-control:focus {
            background: #fff;
            box-shadow: 0 0 0 3px rgba(0, 97, 242, 0.3);
            border-color: #0061f2;
        }
        
        .btn-primary {
            background: #0061f2;
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 700;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 97, 242, 0.4);
        }

        .btn-primary:hover {
            background: #004bbd;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 97, 242, 0.6);
        }
    </style>

    <div class="auth-bg">
        <div class="login-card animate__animated animate__fadeInUp">
            
            {{-- Logo Section --}}
            <div class="text-center logo-container">
              {{-- Tombol Kembali --}}
              <div class="mb-3 text-start">
                  <a href="{{ route('home') }}" class="text-decoration-none text-white small fw-bold" style="text-shadow: 2px 2px 4px #000;">
                      <i class="bi bi-arrow-left"></i> Kembali ke Homepage
                  </a>
              </div>

                {{-- LOGO --}}
                <img src="{{ asset('img/logo-SMK-sandikta-PNG.png') }}" alt="Logo SMK Sandikta">
                
                {{-- JUDUL --}}
                <h4 class="judul-sekolah mb-1">SMK SANDIKTA</h4>
                <p class="subjudul small mb-4">Sistem Informasi Akademik</p>
            </div>

            {{-- Alerts Section --}}
            @if (session('error'))
            <div class="alert alert-warning alert-dismissible fade show text-sm shadow-sm" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            @error('email')
            <div class="alert alert-danger alert-dismissible fade show text-sm shadow-sm" role="alert">
                <i class="bi bi-x-circle me-2"></i> {{ $message }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @enderror

            @error('password')
            <div class="alert alert-danger alert-dismissible fade show text-sm shadow-sm" role="alert">
                <i class="bi bi-x-circle me-2"></i> {{ $message }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @enderror

            {{-- Form Section --}}
            <form wire:submit.prevent="authenticate">
                
                {{-- Email Input --}}
                <div class="form-group position-relative has-icon-left mb-3">
                    <input type="email" wire:model.blur="email"
                        class="form-control @error('email') is-invalid @enderror" 
                        placeholder="Alamat Email"
                        autofocus>
                    <div class="form-control-icon">
                        <i class="bi bi-person text-dark"></i>
                    </div>
                </div>

                {{-- Password Input --}}
                <div class="form-group mb-3 position-relative has-icon-left">
                    <input type="{{ $input_type }}" wire:model.blur="password"
                        class="form-control pe-5 @error('password') is-invalid @enderror"
                        placeholder="Kata Sandi" />
                    
                    {{-- Toggle Password Visibility --}}
                    <span wire:click="togglePasswordVisibility" title="{{ $input_title }}"
                        class="position-absolute top-50 end-0 translate-middle-y me-3 text-dark" 
                        style="cursor: pointer; z-index: 10;">
                        <i class="{{ $icon }}"></i>
                    </span>

                    <div class="form-control-icon">
                        <i class="bi bi-lock text-dark"></i>
                    </div>
                </div>

                {{-- Remember Me --}}
                <div class="form-check d-flex align-items-center mb-4">
                    <input class="form-check-input me-2" wire:model="remember_me" type="checkbox" id="rememberMe" style="border-color: #000;">
                    <label class="form-check-label text-dark fw-bold small" for="rememberMe" style="text-shadow: 1px 1px 0px rgba(255,255,255,0.8);">
                        Ingat Saya
                    </label>
                </div>

                {{-- Submit Button --}}
                <button class="btn btn-primary w-100 shadow-sm" type="submit">
                    Masuk Dashboard
                </button>
            </form>
            
            {{-- Footer Copyright --}}
            <div class="text-center mt-4">
                <p class="text-white small fw-bold" style="font-size: 0.75rem; text-shadow: 2px 2px 4px #000;">
                    &copy; {{ date('Y') }} Yayasan Pendidikan Kita<br>SMK Sandikta
                </p>
            </div>
        </div>
    </div>
</div>