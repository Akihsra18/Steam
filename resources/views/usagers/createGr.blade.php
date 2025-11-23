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
            <div class="container h-100">
                <div class="row d-flex justify-content-center align-items-center h-100">
                    <div class="col-12 col-md-8 col-lg-6 col-xl-5 p-5">
                        <h2 class="fw-bold mb-3 text-uppercase text-center">New group</h2>
                        <form action="{{ route('usagers.store') }}" method="POST">
                        @csrf
                            <div class="form-group">
                                <label class="form-label text-white mt-3" for="groupe">Group No.</label>
                                <input id="groupe" type="text" name="numero" class="form-control form-control-lg" value="{{ old('numero') }}" required>
                                    @foreach ($errors->get('numero') as $error)
                                        <div class="alert alert-danger">
                                            <p>{{ $error }}</p>
                                        </div>
                                    @endforeach
                                <label class="form-label text-white mt-3" for="prof">Teacher</label>
                                <select id="prof" name="prof_id" class="form-control form-control-lg" aria-label="Teacher" required>
                                    <option value="">Choose...</option>
                                    @foreach ($profs as $prof)
                                        <option value="{{ $prof->id }}">
                                            {{ $prof->prenom }} {{ $prof->nom }}
                                        </option>
                                    @endforeach
                                </select>
                                <label class="form-label text-white mt-3" for="student">Students</label>
                                @if(count($etudiants))
                                <select id="student" name="etudiant_id[]" class="form-control form-control-lg" aria-label="Students" multiple>
                                    @foreach ($etudiants as $etudiant)
                                        <option value="{{ $etudiant->id }}">
                                            {{ $etudiant->prenom }} {{ $etudiant->nom }}
                                        </option>
                                    @endforeach
                                    </select>
                                @else
                                    <p class="text-white ps-3 pb-3">There are no students without a group</p>
                                @endif
                                <div class="text-center m-4 mb-0">
                                    <a class="btn btn-outline-light btn-lg col-4 text-center me-2" href="/profile" role="button">Back</a>
                                    <button type="submit" class="btn btn-outline-light btn-lg col-4 text-center ms-2">Save</button>
                                </div>
                            </div>
                        </form>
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
