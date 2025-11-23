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
                    <h2 class="fw-bold mb-3 text-uppercase text-center">New game</h2>
                    <form method="POST" action="{{ route('jeux.store') }}" enctype="multipart/form-data">
                    @csrf
                        <div class="form-group">
                            <label class="form-label text-white mt-3" for="nomJeu">Name</label>
                            <input type="text" class="form-control mt-1 mb-1" id="nomJeu" placeholder="Name" name="nom" value="{{ old('nom') }}">
                                @foreach ($errors->get('nom') as $error)
                                    <div class="alert alert-danger">
                                        <p>{{ $error }}</p>
                                    </div>
                                @endforeach
                            <label class="form-label text-white mt-3" for="developpeurJeu">Developper</label>
                            <input type="text" class="form-control mt-1 mb-1" id="developpeurJeu" placeholder="Developper" name="developpeur" value="{{ old('developpeur') }}">
                                @foreach ($errors->get('developpeur') as $error)
                                    <div class="alert alert-danger">
                                        <p>{{ $error }}</p>
                                    </div>
                                @endforeach
                            <label class="form-label text-white mt-3" for="mainGenrejeu">Main genre</label>
                            <select id="mainGenrejeu" name="genre_id" class="form-control" aria-label="Main genre">
                                <option value="">Choose...</option>
                                @foreach ($genres as $genre)
                                    <option value="{{ $genre->id }}"
                                        {{ $genre->id == old('genre_id') ? 'selected' : null }}>
                                        {{ $genre->mainGenre }}
                                    </option>
                                @endforeach
                            </select>
                                @foreach ($errors->get('genre_id') as $error)
                                    <div class="alert alert-danger">
                                        <p>{{ $error }}</p>
                                    </div>
                                @endforeach
                            <label class="form-label text-white mt-3" for="descriptionJeu">Description</label>
                            <input type="text" class="form-control mt-1 mb-1" id="descriptionJeu" placeholder="Description" name="description" value="{{ old('description') }}">
                                @foreach ($errors->get('description') as $error)
                                    <div class="alert alert-danger">
                                        <p>{{ $error }}</p>
                                    </div>
                                @endforeach
                            <label class="form-label text-white mt-3" for="joueursSimultaneParMJeu">Concurrent players</label>
                            <input type="number" step="0.1" class="form-control mt-1 mb-1" id="joueursSimultaneParMJeu" placeholder="- M" name="joueursSimultaneParM" value="{{ old('joueursSimultaneParM') }}">
                                @foreach ($errors->get('joueursSimultaneParM') as $error)
                                    <div class="alert alert-danger">
                                        <p>{{ $error }}</p>
                                    </div>
                                @endforeach
                            <label class="form-label text-white mt-3" for="ratingJeu">Rating</label>
                            <input type="number" class="form-control mt-1 mb-1" id="ratingJeu" placeholder="- / 10" name="rating" value="{{ old('rating') }}" min="0" max="10">
                                @foreach ($errors->get('rating') as $error)
                                    <div class="alert alert-danger">
                                        <p>{{ $error }}</p>
                                    </div>
                                @endforeach
                            <label class="form-label text-white mt-3" for="sizeJeu">Size (in GB)</label>
                            <input type="number" step="0.1" class="form-control mt-1 mb-1" id="sizeJeu" placeholder="- GB" name="size" value="{{ old('size') }}">
                                @foreach ($errors->get('size') as $error)
                                    <div class="alert alert-danger">
                                        <p>{{ $error }}</p>
                                    </div>
                                @endforeach
                            <label class="form-label text-white mt-3" for="dateDeSortieJeu">Release date</label>
                            <input type="date" class="form-control mt-1  mb-1" id="dateDeSortieJeu" placeholder="Release date" name="dateDeSortie" value="{{ old('dateDeSortie') }}">
                                @foreach ($errors->get('dateDeSortie') as $error)
                                    <div class="alert alert-danger">
                                        <p>{{ $error }}</p>
                                    </div>
                                @endforeach
                            <label class="form-label text-white mt-3" for="photoJeu">Image 1</label>
                            <input type="file" class="form-control mt-1 mb-1" id="photoJeu" placeholder="Image" name="photo">
                                @foreach ($errors->get('photo') as $error)
                                    <div class="alert alert-danger">
                                        <p>{{ $error }}</p>
                                    </div>
                                @endforeach
                            <label class="form-label text-white mt-3" for="showPhoto1Jeu">Image 2</label>
                            <input type="file" class="form-control mt-1 mb-1" id="showPhoto1Jeu" placeholder="Image 2" name="showPhoto1">
                                @foreach ($errors->get('showPhoto1') as $error)
                                    <div class="alert alert-danger">
                                        <p>{{ $error }}</p>
                                    </div>
                                @endforeach
                            <label class="form-label text-white mt-3" for="showPhoto2Jeu">Image 3</label>
                            <input type="file" class="form-control mt-1 mb-1" id="showPhoto2Jeu" placeholder="Image 3" name="showPhoto2">
                                @foreach ($errors->get('showPhoto2') as $error)
                                    <div class="alert alert-danger">
                                        <p>{{ $error }}</p>
                                    </div>
                                @endforeach
                            <label class="form-label text-white mt-3" for="showPhoto3Jeu">Image 4</label>
                            <input type="file" class="form-control mt-1 mb-1" id="showPhoto3Jeu" placeholder="Image 4" name="showPhoto3">
                                @foreach ($errors->get('showPhoto3') as $error)
                                    <div class="alert alert-danger">
                                        <p>{{ $error }}</p>
                                    </div>
                                @endforeach
                            <label class="form-label text-white mt-3" for="showVideoJeu">Video</label>
                            <input type="file" class="form-control mt-1 mb-1" id="showVideoJeu" placeholder="Video" name="showVideo">
                                @foreach ($errors->get('showVideo') as $error)
                                    <div class="alert alert-danger">
                                        <p>{{ $error }}</p>
                                    </div>
                                @endforeach
                        </div>
                        <div class="text-center m-4 mb-0">
                            <a class="btn btn-outline-light btn-lg col-4 text-center me-2" href="/jeux" role="button">Back</a>
                            <button type="submit" class="btn btn-outline-light btn-lg col-4 text-center ms-2">Save</button>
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
