<!DOCTYPE html>
<html lang="en">

  <head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <title>@yield('titre')</title>

    <!-- Bootstrap core CSS -->
    <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" type="text/css" rel="stylesheet">


    <!-- Additional CSS Files -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/fontawesome.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/templatemo-cyborg-gaming.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/owl.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/animate.css') }}">
    <link rel="stylesheet" type="text/css"  href="https://unpkg.com/swiper@7/swiper-bundle.min.css"/>
<!--

TemplateMo 579 Cyborg Gaming

https://templatemo.com/tm-579-cyborg-gaming

-->
    </head>

    <body>

        <div class="container-fluid h-100 d-flex align-items-center">
            <div class="container py-5 h-100">
                <div class="row d-flex justify-content-center align-items-center h-100">
                    <div class="col-12 col-md-8 col-lg-6 col-xl-5 p-5">
                        <h2 class="fw-bold mb-5 text-uppercase text-center">Sign in</h2>
                        <form action="{{ route('login') }}" method="POST">
                        @csrf
                            <div class="form-group">
                                <label class="form-label text-white" for="courriel">Email</label>
                                <input id="courriel" type="email" name="email" class="form-control form-control-lg" value="{{ old('email') }}">
                                @foreach ($errors->get('email') as $error)
                                    <div class="alert alert-danger">
                                        <p>{{ $error }}</p>
                                    </div>
                                @endforeach
                                <label class="form-label text-white mt-5" for="motDePasse">Password</label>
                                <input id="motDePasse" type="password" name="password" class="form-control form-control-lg">
                                @foreach ($errors->get('password') as $error)
                                    <div class="alert alert-danger">
                                        <p>{{ $error }}</p>
                                    </div>
                                @endforeach
                                <div class="text-center m-5 mb-0">
                                    <button type="submit" class="btn btn-outline-light btn-lg col-4 text-center">Login</button>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="text-center">
                        <p>You don't have an account?</p>
                        <a class="text-decoration-underline" href="{{ route('register') }}">Sign up</a>
                    </div>
                </div>
            </div>
        </div>
        

        <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
        <script src="{{ asset('vendor/bootstrap/js/bootstrap.min.js') }}"></script>

        <script src="{{ asset('assets/js/isotope.min.js') }}"></script>
        <script src="{{ asset('assets/js/owl-carousel.js') }}"></script>
        <script src="{{ asset('assets/js/tabs.js') }}"></script>
        <script src="{{ asset('assets/js/popup.js') }}"></script>
        <script src="{{ asset('assets/js/custom.js') }}"></script>


    </body>

</html>
