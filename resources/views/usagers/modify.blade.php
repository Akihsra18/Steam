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
        @if (isset($usager))
        <div class="container-fluid h-100 d-flex align-items-center">
            <div class="container h-100">
                <div class="row d-flex justify-content-center align-items-center h-100">
                    <div class="col-12 col-md-8 col-lg-6 col-xl-5 p-5">
        <h2 class="fw-bold mb-3 text-uppercase text-center">Modification of user {{ $usager->email }}</h2>
            <form method="POST" action="{{ route('usagers.update', [$usager]) }}">
            @csrf
            @method('PATCH')
                <div class="form-group">
                    <label class="form-label text-white mt-3" for="courriel">Email</label>
                    <input required id="courriel" type="email" name="email" maxlength="255" class="form-control form-control-lg" value="{{ old('email', $usager->email) }}">
                    @foreach ($errors->get('email') as $error)
                        <div class="alert alert-danger">
                            <p>{{ $error }}</p>
                        </div>
                    @endforeach
                    <label class="form-label text-white mt-3" for="username">Username</label>
                    <input required id="username" type="text" name="nomUsager" maxlength="100" class="form-control form-control-lg" value="{{ old('nomUsager', $usager->nomUsager) }}">
                    @foreach ($errors->get('nomUsager') as $error)
                        <div class="alert alert-danger">
                            <p>{{ $error }}</p>
                        </div>
                    @endforeach
                    <label class="form-label text-white mt-3" for="firstName">First name</label>
                    <input required id="firstName" type="text" name="prenom" maxlength="100" class="form-control form-control-lg" value="{{ old('prenom', $usager->prenom) }}">
                    @foreach ($errors->get('prenom') as $error)
                        <div class="alert alert-danger">
                            <p>{{ $error }}</p>
                        </div>
                    @endforeach
                    <label class="form-label text-white mt-3" for="lastName">Last name</label>
                    <input required id="lastName" type="text" name="nom" maxlength="100" class="form-control form-control-lg" value="{{ old('nom', $usager->nom) }}">
                    @foreach ($errors->get('nom') as $error)
                        <div class="alert alert-danger">
                            <p>{{ $error }}</p>
                        </div>
                    @endforeach
                    <label class="form-label text-white mt-3" for="role">Role</label>
                    <select required id="role" name="role" class="form-control form-control-lg" aria-label="Role">
                        <option value="{{ old('role', $usager->role) }}">
                            @if (old('role', $usager->role) == 'etudiantInfo')
                                ICT Student
                            @endif
                            @if (old('role', $usager->role) == 'etudiant')
                                Other Student
                            @endif
                            @if (old('role', $usager->role) == 'professeur')
                                Teacher
                            @endif
                        </option>
                        <option value="etudiantInfo">ICT Student</option>
                        <option value="etudiant">Other Student</option>
                        <option value="professeur">Teacher</option>
                    </select>
                    @foreach ($errors->get('role') as $error)
                        <div class="alert alert-danger">
                            <p>{{ $error }}</p>
                        </div>
                    @endforeach
                    <label class="form-label text-white mt-3" maxlength="255" for="motDePasse">Password</label>
                    <input required id="motDePasse" type="password" name="password" class="form-control form-control-lg">
                    @foreach ($errors->get('password') as $error)
                        <div class="alert alert-danger">
                            <p>{{ $error }}</p>
                        </div>
                    @endforeach
                </div>
                <div class="text-center m-4 mb-0">
                    <a class="btn btn-outline-light btn-lg col-4 text-center me-2" href="/profile" role="button">Back</a>
                    <button type="submit" class="btn btn-outline-light btn-lg col-4 text-center ms-2">Save</button>
                </div>
            </form>
            </div>
                </div>
            </div>
        </div>

        @endif

        <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
        <script src="{{ asset('vendor/bootstrap/js/bootstrap.min.js') }}"></script>

        <script src="{{ asset('assets/js/isotope.min.js') }}"></script>
        <script src="{{ asset('assets/js/owl-carousel.js') }}"></script>
        <script src="{{ asset('assets/js/tabs.js') }}"></script>
        <script src="{{ asset('assets/js/popup.js') }}"></script>
        <script src="{{ asset('assets/js/custom.js') }}"></script>


    </body>

</html>
