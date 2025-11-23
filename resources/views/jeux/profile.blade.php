@extends('layouts.app')

@section('titre', 'Steam | profile')

@section('contenu')
  <div class="container">
    <div class="row">
      <div class="col-lg-12">
        <div class="page-content">

          <!-- ***** Banner Start ***** -->
          <div class="row">
            <div class="col-lg-12">
              <div class="main-profile ">
                <div class="row">
                  <div class="col-lg-4">
                    <img src="assets/images/profile.jpg" alt="" style="border-radius: 23px;">
                  </div>
                  <div class="col-lg-4 align-self-center">
                    <div class="main-info header-text">
                      <h4>{{ $usager->prenom }} {{ $usager->nom }}</h4>
                      <p class="fw-bold">Username : {{ $usager->nomUsager }}</p>
                      <p class="fw-bold">Email : {{ $usager->email }}</p>
                      <p class="fw-bold">Role : {{ $usager->role }}</p>
                      <div class="main-border-button text-end">
                        <a class="m-2" href="{{ route('usagers.edit', [$usager]) }}">Edit user</a>
                        <a class="m-2" href="{{ route('usagers.delete', [$usager]) }}">Delete user</a>
                      </div>
                    </div>
                  </div>
                  <div class="col-lg-4 align-self-center">
                    <ul>
                      <li>Games Downloaded <span>{{ count($jeuxEnregistres) }}</span></li>
                      <li>Games Created <span>{{ count($jeuxCrees) }}</span></li>
                      @if(Auth::check() && in_array(Auth::user()->role, ['etudiant', 'etudiantInfo']))
                        @if(count($etudiants))
                          @foreach($etudiants as $etudiant)
                            @if($etudiant->courriel == $usager->email)
                              @if($etudiant->groupe_id != null)
                                <li>Group No. <span>{{ $etudiant->groupes->numero }}</span></li>
                              @else
                                <li>Group No. <span> - </span></li>
                              @endif
                            @endif
                          @endforeach
                        @endif
                      @endif
                    </ul>
                    @if(Auth::check() && in_array(Auth::user()->role, ['etudiantInfo', 'professeur']))
                      <div class="main-border-button text-end">
                        <a class="m-2 mt-4" href="{{ route('usagers.createGr') }}">Add group</a>
                      </div>
                    @endif
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- ***** Banner End ***** -->

          <!-- ***** Gaming Library Start ***** -->
          <div class="gaming-library profile-library">
            <div class="col-lg-12">
              <div class="heading-section">
                <h4><em>Games</em> Downloaded</h4>
              </div>
              @if (count($jeuxEnregistres))
                @foreach ($jeuxEnregistres as $jeuxEnregistre)
                <div class="item text-center">
                  <ul>
                    <li><img src="{{ asset('img/jeux/' . $jeuxEnregistre->photo) }}" alt="" class="templatemo-item"></li>
                    <!-- <li><img src="{{ $jeuxEnregistre->photo }}" alt="" class="templatemo-item"></li> -->
                    <li><h4>{{ $jeuxEnregistre->nom }}</h4><span>{{ $jeuxEnregistre->developpeur }}</span></li>
                    <li><h4>Date Added</h4><span>{{ $jeuxEnregistre->created_at->format('Y-m-d') }}</span></li>
                  </ul>
                </div>
                @endforeach
              @else
                <p class="text-center mb-5">Il n'y a pas de jeu.</p>
              @endif
            </div>
          </div>
          <!-- ***** Gaming Library End ***** -->

          <!-- ***** Gaming Library Start ***** -->
          
          @if(Auth::check() && Auth::user()->role === 'etudiantInfo')
          <div class="gaming-library profile-library">
            <div class="col-lg-12">
              <div class="heading-section">
                <h4><em>Games</em> Created</h4>
              </div>
                @if (count($jeuxCrees))
                  @foreach ($jeuxCrees as $jeuxCree)
                  <div class="item text-center">
                    <ul>
                      <li><img src="{{ asset('img/jeux/' . $jeuxCree->photo) }}" alt="" class="templatemo-item"></li>
                      <!-- <li><img src="{{ $jeuxCree->photo }}" alt="" class="templatemo-item"></li> -->
                      <li><h4>{{ $jeuxCree->nom }}</h4><span>{{ $jeuxCree->developpeur }}</span></li>
                      <li><h4>Date Added</h4><span>{{ $jeuxCree->created_at->format('Y-m-d') }}</span></li>
                      <li><div class="main-border-button">
                          <a href="{{ route('jeux.edit', [$jeuxCree]) }}">Edit</a>
                      </div></li>
                      <li><div class="main-border-button">
                          <a href="{{ route('jeux.delete', [$jeuxCree]) }}">Delete</a>
                      </div></li>
                    </ul>
                  </div>
                  @endforeach
                @else
                  <p class="text-center mb-5">Il n'y a pas de jeu.</p>
                @endif
              </div>
            </div>
          @endif
              
          @if(Auth::check() && Auth::user()->role === 'professeur')
          <div class="gaming-library profile-library">
            <div class="col-lg-12">
              <div class="heading-section">
                <h4><em>All</em> Games</h4>
              </div>
                @if (count($jeux))
                  @foreach ($jeux as $jeu)
                  <div class="item text-center">
                    <ul>
                      <li><img src="{{ asset('img/jeux/' . $jeu->photo) }}" alt="" class="templatemo-item"></li>
                      <!-- <li><img src="{{ $jeu->photo }}" alt="" class="templatemo-item"></li> -->
                      <li><h4>{{ $jeu->nom }}</h4><span>{{ $jeu->developpeur }}</span></li>
                      <li><h4>Date Added</h4><span>{{ $jeu->created_at->format('Y-m-d') }}</span></li>
                      <li><div class="main-border-button">
                          <a href="{{ route('jeux.edit', [$jeu]) }}">Edit</a>
                      </div></li>
                      <li><div class="main-border-button">
                          <a href="{{ route('jeux.delete', [$jeu]) }}">Delete</a>
                      </div></li>
                    </ul>
                  </div>
                  @endforeach
                @else
                  <p class="text-center mb-5">Il n'y a pas de jeu.</p>
                @endif
              </div>
            </div>
          @endif
          <!-- ***** Gaming Library End ***** -->
        </div>
      </div>
    </div>
  </div>
@endsection