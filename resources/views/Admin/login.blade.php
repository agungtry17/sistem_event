<!DOCTYPE html>
<html lang="id">
<head>
    <title>Masuk - Manajemen Event Maraton</title>
    @include('Admin.layouts.head')
</head>
<body>
    <div>
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="d-flex align-items-center min-vh-100">
                        <div class="w-100 d-block bg-white shadow-lg rounded my-5">
                            <div class="row">
                                <div class="col-lg-5 d-none d-lg-block bg-login rounded-left"></div>
                                <div class="col-lg-7">
                                    <div class="p-5">
                                        <div class="text-center mb-5">
                                            <a href="index.html" class="text-dark font-size-22 font-family-secondary">
                                                <i class="mdi mdi-album"></i> <b>SCOXE</b>
                                            </a>
                                        </div>
                                        <h1 class="h5 mb-1">Selamat Datang!</h1>
                                        <p class="text-muted mb-4">Masukkan email dan kata sandi untuk masuk ke panel admin.</p>
                                        @if (session('status'))
                                            <div class="alert alert-success">{{ session('status') }}</div>
                                        @endif

                                        <form class="user" method="POST" action="{{ route('login.proses') }}">
                                            @csrf

                                            <div class="form-group">
                                                <input type="email" name="email" value="{{ old('email') }}"
                                                    class="form-control form-control-user @error('email') is-invalid @enderror"
                                                    id="email" placeholder="Alamat Email" required autofocus>
                                                @error('email')
                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="form-group">
                                                <input type="password" name="password"
                                                    class="form-control form-control-user @error('password') is-invalid @enderror"
                                                    id="password" placeholder="Kata Sandi" required>
                                                @error('password')
                                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <button type="submit" class="btn btn-success btn-block waves-effect waves-light">
                                                Masuk
                                            </button>
                                        </form>

                                        <div class="row mt-4">
                                            <div class="col-12 text-center">
                                                <p class="text-muted mb-2"><a href="pages-recoverpw.html" class="text-muted font-weight-medium ml-1">Lupa password?</a></p>
                                                <p class="text-muted mb-0">Tidak punya akun? <a href="pages-register.html" class="text-muted font-weight-medium ml-1"><b>Sign Up</b></a></p>
                                            </div> <!-- end col -->
                                        </div>
                                        <!-- end row -->
                                    </div> <!-- end .padding-5 -->
                                </div> <!-- end col -->
                            </div> <!-- end row -->
                        </div> <!-- end .w-100 -->
                    </div> <!-- end .d-flex -->
                </div> <!-- end col-->
            </div> <!-- end row -->
        </div>
        <!-- end container -->
    </div>

@include('Admin.layouts.script')
</body>
</html>