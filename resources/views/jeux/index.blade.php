@extends('layouts.app')

@section('titre', 'Steam | index')

@section('contenu')
  <div class="container">
    <div class="row">
      <div class="col-lg-12">
        <div class="page-content">

          <!-- ***** Banner Start ***** -->
          <div class="main-banner">
            <div class="row">
              <div class="col-lg-7">
                <div class="header-text">
                  @if(Auth::check() && in_array(Auth::user()->role, ['professeur', 'etudiantInfo']))
                  <h6>Welcome To Cyborg</h6>
                  <h4><em>ADD</em> A Game Here</h4>
                  <div class="main-button">
                    <a href="{{ route('jeux.create') }}">Add Game</a>
                  </div>
                  @else
                  <h6>Welcome To Cyborg</h6>
                  <h4><em>LOGIN</em> For More Options</h4>
                  <div class="main-button">
                    <a href="{{ route('login') }}">Login</a>
                  </div>
                  @endif
                </div>
              </div>
            </div>
          </div>
          <!-- ***** Banner End ***** -->

          <!-- ***** Most Popular Start ***** -->
          <div class="most-popular">
            <div class="row">
              <div class="col-lg-12">
                <div class="heading-section">
                  <h4><em>Most Popular</em> Right Now</h4>
                </div>
                <div class="row">
                  @if (count($jeux[0]))
                    @foreach ($jeux[0] as $jeu)
                      <div class="col-lg-3 col-sm-6">
                        <div class="item">
                          <a href="{{ route('jeux.show', [$jeu]) }}">
                            <img src="{{ asset('img/jeux/' . $jeu->photo) }}" alt="">
                            <!-- <img src="{{ $jeu->photo }}" alt=""> -->
                          </a>
                          <h4 class="col-9 text-wrap">{{ $jeu->nom }}<br><span>{{ $jeu->developpeur }}</span></h4>
                          <ul>
                            <li><i class="fa fa-star"></i> {{ $jeu->rating }}</li>
                            <li><i class="fa fa-download"></i> {{ $jeu->joueursSimultaneParM }}M</li>
                          </ul>
                        </div>
                      </div>
                    @endforeach
                  @else
                    <p class="text-center mb-5">Il n'y a pas de jeu.</p>
                  @endif
                  <!-- <div class="col-lg-12">
                    <div class="main-button">
                      <a href="browse">Discover Popular</a>
                    </div>
                  </div> -->
                </div>
              </div>
            </div>
          </div>
          <!-- ***** Most Popular End ***** -->

          <!-- ***** Gaming Library Start ***** -->
          <div class="gaming-library">
            <div class="col-lg-12">
              <div class="heading-section">
                <h4><em>Recently</em> Released</h4>
              </div>
              @if (count($jeux[1]))
                @foreach ($jeux[1] as $jeu)
                  <div class="item text-center">
                    <ul>
                      <li><img src="{{ asset('img/jeux/' . $jeu->photo) }}" alt="" class="templatemo-item"></li>
                      <!-- <li><img src="{{ $jeu->photo }}" alt="" class="templatemo-item"></li> -->
                      <li><h4>{{ $jeu->nom }}</h4><span>{{ $jeu->developpeur }}</span></li>
                      <li><h4>Date Released</h4><span>{{ $jeu->dateDeSortie }}</span></li>
                      <!-- <li><h4>Hours Played</h4><span>634 H 22 Mins</span></li> -->
                      <!-- <li><h4>Currently</h4><span>Downloaded</span></li> -->
                      <!-- <li><div class="main-border-button border-no-active"><a href="#">Donwloaded</a></div></li> -->
                    </ul>
                  </div>
                @endforeach
              @else
                <p class="text-center mb-5">Il n'y a pas de jeu.</p>
              @endif
            <!-- <div class="col-lg-12">
              <div class="main-button">
                <a href="profile">View Your Library</a>
              </div>
            </div> -->
          </div>
          <!-- ***** Gaming Library End ***** -->

          <!-- ***** Gaming Library Start ***** -->
          <div class="gaming-library">
            <div class="col-lg-12">
              <div class="heading-section">
                <h4><em>Highest</em> Ratings</h4>
              </div>
              @if (count($jeux[2]))
                @foreach ($jeux[2] as $jeu)
                  <div class="item text-center">
                    <ul>
                      <li><img src="{{ asset('img/jeux/' . $jeu->photo) }}" alt="" class="templatemo-item"></li>
                      <!-- <li><img src="{{ $jeu->photo }}" alt="" class="templatemo-item"></li> -->
                      <li><h4>{{ $jeu->nom }}</h4><span>{{ $jeu->developpeur }}</span></li>
                      <li><h4>Rating</h4><span><i class="fa fa-star"></i> {{ $jeu->rating }}</span></li>
                    </ul>
                  </div>
                @endforeach
              @else
                <p class="text-center mb-5">Il n'y a pas de jeu.</p>
              @endif
          </div>
          <!-- ***** Gaming Library End ***** -->

          <!-- ***** Gaming Library Start ***** -->
          <div class="gaming-library">
            <div class="col-lg-12">
              <div class="heading-section">
                <h4><em>Peak</em> Concurrent Players</h4>
              </div>
              @if (count($jeux[3]))
                @foreach ($jeux[3] as $jeu)
                  <div class="item text-center">
                    <ul>
                      <li><img src="{{ asset('img/jeux/' . $jeu->photo) }}" alt="" class="templatemo-item"></li>
                      <!-- <li><img src="{{ $jeu->photo }}" alt="" class="templatemo-item"></li> -->
                      <li><h4>{{ $jeu->nom }}</h4><span>{{ $jeu->developpeur }}</span></li>
                      <li><h4>Players</h4><span><i class="fa fa-download"></i> {{ $jeu->joueursSimultaneParM }}</span></li>
                    </ul>
                  </div>
                @endforeach
              @else
                <p class="text-center mb-5">Il n'y a pas de jeu.</p>
              @endif
          </div>
          <!-- ***** Gaming Library End ***** -->

          <!-- ***** Gaming Library Start ***** -->
          <div class="gaming-library">
            <div class="col-lg-12">
              <div class="heading-section">
                <h4><em>Least Popular</em> Right Now</h4>
              </div>
              @if (count($jeux[4]))
                @foreach ($jeux[4] as $jeu)
                  <div class="item text-center">
                    <ul>
                      <li><img src="{{ asset('img/jeux/' . $jeu->photo) }}" alt="" class="templatemo-item"></li>
                      <!-- <li><img src="{{ $jeu->photo }}" alt="" class="templatemo-item"></li> -->
                      <li><h4>{{ $jeu->nom }}</h4><span>{{ $jeu->developpeur }}</span></li>
                      <li><h4>Players</h4><span><i class="fa fa-download"></i> {{ $jeu->joueursSimultaneParM }}</span></li>
                    </ul>
                  </div>
                @endforeach
              @else
                <p class="text-center mb-5">Il n'y a pas de jeu.</p>
              @endif
          </div>
          <!-- ***** Gaming Library End ***** -->

          
        </div>
      </div>
    </div>
  </div>
@endsection