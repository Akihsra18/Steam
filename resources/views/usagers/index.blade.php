@extends('layouts.app')

@section('titre', 'Steam | profile')

@section('contenu')
  <div class="container">
    <div class="row">
      <div class="col-lg-12">
        <div class="page-content">

          <!-- ***** Gaming Library Start ***** -->
          <div class="gaming-library profile-library mt-0">
            <div class="col-lg-12">
              <div class="heading-section">
                <h4><em>All</em> Users</h4>
              </div>
                @if (count($usagers))
                  @foreach ($usagers as $usager)
                  <div class="item text-center">
                    <ul>
                      <li class="m-3 me-5"><h4>{{ $usager->prenom }} {{ $usager->nom }}</h4><span>{{ $usager->nomUsager }}</span></li>
                      <li class="m-3 ms-5"><h4>Email</h4><span>{{ $usager->email }}</span></li>
                      <li><div class="main-border-button">
                          <a href="{{ route('usagers.edit', [$usager]) }}">Edit</a>
                      </div></li>
                      <li><div class="main-border-button">
                          <a href="{{ route('usagers.delete', [$usager]) }}">Delete</a>
                      </div></li>
                    </ul>
                  </div>
                  @endforeach
                @else
                  <p class="text-center mb-5">Il n'y a pas d'usager.</p>
                @endif
              </div>
              <div class="main-border-button text-end">
                <a href="{{ route('usagers.create') }}">Add user</a>
              </div>
            </div>
          <!-- ***** Gaming Library End ***** -->
        </div>
      </div>
    </div>
  </div>
@endsection