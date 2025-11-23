@extends('layouts.app')

@section('titre', 'Steam | zoom')

@section('contenu')
  <div class="container">
    <div class="row">
      <div class="col-lg-12">
        <div class="page-content">

        @if (isset($jeu))
        <!-- ***** Featured Start ***** -->
          <div class="row">
            <div class="col-lg-12">
              <div class="feature-banner header-text">
                <div class="row col-8 mx-auto" >
                  <video autoplay muted loop id="myVideo" style="border-radius: 23px;">
                    <source src="{{ asset('img/jeux/' . $jeu->showVideo) }}" type="video/mp4">
                    <!-- <source src="{{ $jeu->showVideo }}" type="video/mp4"> -->
                  </video>
                </div>
              </div>
            </div>
          </div>
        <!-- ***** Featured End ***** -->

        <!-- ***** Details Start ***** -->
            <div class="game-details">
                <div class="row">
                <div class="col-lg-12">
                    <h2>{{ $jeu->nom }}</h2>                    
                </div>
                <div class="col-lg-12">
                    <div class="content">
                    <div class="row">
                      <div class="col-lg-6">
                        <div class="left-info">
                            <div class="left">
                            <h4>{{ $jeu->nom }}</h4>
                            <span>{{ $jeu->developpeur }}</span>
                            </div>
                            <ul>
                            <li><i class="fa fa-star"></i> {{ $jeu->rating }}</li>
                            <li><i class="fa fa-download"></i> {{ $jeu->joueursSimultaneParM }}</li>
                            </ul>
                        </div>
                        </div>
                        <div class="col-lg-6">
                        <div class="right-info">
                            <ul>
                            <li><i class="fa fa-star"></i> {{ $jeu->rating }}</li>
                            <li><i class="fa fa-download"></i> {{ $jeu->joueursSimultaneParM }}M</li>
                            <li><i class="fa fa-server"></i> {{ $jeu->size }}GB</li>
                            <li><i class="fa fa-gamepad"></i> {{ $jeu->genres->mainGenre }}</li>
                          </ul>
                        </div>
                        </div>
                        <div class="col-lg-6">
                        <div class="left-info h-75 align-content-center">
                            @foreach($usagers as $usager)
                              <div class="left text-center w-100">
                                <h4>Created by {{ $usager->prenom }} {{ $usager->nom }}</h4>
                              </div>
                            @endforeach
                        </div>
                        </div>
                        <div class="col-lg-6">
                        <div class="right-info h-75">
                            <ul>
                            @foreach($usagers as $usager)
                                @if($usager->role == 'etudiantInfo')
                                  @foreach($etudiants as $etudiant)
                                    @if($etudiant->courriel == $usager->email)
                                      <li class="w-100 text-start"> - ICT Student In Group {{ $etudiant->groupes->numero }}</li>
                                      <li class="w-100"> - In {{ $jeu->created_at->format('Y') }}</li>
                                      <li class="w-100 text-end"> - With {{ $etudiant->groupes->groupeProf->prenom }} {{ $etudiant->groupes->groupeProf->nom }}</li>
                                    @endif
                                  @endforeach
                                @elseif($usager->role == 'professeur')
                                  <li class="w-100 text-start"> - In {{ $jeu->created_at->format('Y') }}</li>
                                  <li class="w-100 text-end"> - Teacher Contact Info : {{ $usager->email }}</li>
                                @endif
                            @endforeach
                          </ul>
                        </div>
                        </div>
                        <div class="col-lg-4">
                          <img src="{{ asset('img/jeux/' . $jeu->showPhoto1) }}" alt="" style="border-radius: 23px; margin-bottom: 30px;">
                          <!-- <img src="{{ $jeu->showPhoto1 }}" alt="" style="border-radius: 23px; margin-bottom: 30px;"> -->
                        </div>
                        <div class="col-lg-4">
                          <img src="{{ asset('img/jeux/' . $jeu->showPhoto2) }}" alt="" style="border-radius: 23px; margin-bottom: 30px;">
                          <!-- <img src="{{ $jeu->showPhoto2 }}" alt="" style="border-radius: 23px; margin-bottom: 30px;"> -->
                        </div>
                        <div class="col-lg-4">
                          <img src="{{ asset('img/jeux/' . $jeu->showPhoto3) }}" alt="" style="border-radius: 23px; margin-bottom: 30px;">
                          <!-- <img src="{{ $jeu->showPhoto3 }}" alt="" style="border-radius: 23px; margin-bottom: 30px;"> -->
                        </div>
                        <div class="col-lg-12">
                            <p>{{ $jeu->description }}</p>
                        </div>
                        <div class="col-lg-12">
                        <div class="main-border-button">
                        @auth
                          <form class="col-12 text-center mb-3" method="post" action="{{ route('jeux.download', [$jeu]) }}">
                          @csrf
                            <button type="submit" class="col-12">Download {{ $jeu->nom }} Now!</button>
                          </form>
                        @endauth
                        </div>
                      </div>
                    </div>
                    </div>
                </div>
                </div>
            </div>
            <!-- ***** Details End ***** -->

            <div class="gaming-library">
              <div class="col-lg-12">
                <div class="heading-section">
                  <h4><em>Users</em> Playing</h4>
                </div>
                @if (count($jeu->usagers))
                  @foreach ($jeu->usagers as $jeuUsager)
                    <div class="item text-center">
                        <ul>
                        <li><h4>{{ $jeuUsager->prenom }} {{ $jeuUsager->nom }}</h4></li>
                        </ul>
                    </div>
                  @endforeach
                @else
                    <p class="text-center mb-5">Il n'y a pas d'étudiant.</p>
                @endif
              </div>
            </div>

            <div class="gaming-library">
              <div class="col-lg-12">
                <div class="heading-section">
                  <h4><em></em>Comments</h4>
                </div>
                <div class="container">
                  <div class="d-flex justify-content-center row">
                    <div class="d-flex flex-column text-white col-md-8">
                    @auth
                      <div class="d-flex flex-row add-comment-section mt-4 mb-4">
                        <form class="col-12 text-center mb-3" method="post" action="{{ route('jeux.storeComments', [$jeu]) }}">
                        @csrf
                          <input type="text" rows="1" class="col-9" placeholder="Add comment" name="comment" value="{{ old('comment') }}">
                          @foreach ($errors->get('comment') as $error)
                            <div class="alert alert-danger col-9 mx-auto">
                                <p>{{ $error }}</p>
                            </div>
                          @endforeach
                          <button type="submit" class="btn btn-secondary ms-2">Comment</button>
                        </form>
                      </div>
                    @endauth
                      @if (count($jeu->comments))
                        @foreach ($jeu->comments as $jeuComment)
                        <div class="commented-section mt-2 border border-1 p-2 m-2">
                          <div class="d-flex flex-row align-items-center commented-user">
                            <span class="mb-1 me-2">{{ $jeuComment->commentUsager->nomUsager }}</span>
                            <span class="dot mb-2"></span>
                            <span class="mb-1 ms-2">{{ $jeuComment->created_at->format('Y-m-d') }}</span>
                          </div>
                          <div class="comment-text-sm">
                            <span>{{ $jeuComment->comment }}</span>
                          </div>
                        </div>
                        @endforeach
                      @else
                        <p class="text-center mb-5">Il n'y a pas de commentaires.</p>
                      @endif
                    </div>
                  </div>
                </div>
              </div>
            </div>
            
            <!-- modification / suppression de jeu -->

            <!-- <div class="row col-lg-4 offset-8 text-center mt-5">
              <div class="col-lg-6">
                <div class="main-button">
                  <a href="{{ route('jeux.delete', [$jeu]) }}">Delete Game</a>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="main-button">
                  <a href="{{ route('jeux.edit', [$jeu]) }}">Edit Game</a>
                </div>
              </div>
            </div> -->
            
            @else
                <p>Le jeu n'existe pas</p>
            @endif

        </div>
      </div>
    </div>
  </div>
@endsection

