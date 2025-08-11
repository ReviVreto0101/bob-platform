@extends('sites.layouts.master')

@section('list user favorites', 'My list user favorites')
@section('navbar')
@include('sites.partials.nav_theme_2')
@endsection
@section('content')
<style>

 body {
    background-image: none;
    }
    .footer {
        display: none;
    }
</style>

<section class="favourite-views">
   <div class="container-fluid">
      <div class="card border-0">
         <div class="row">
            <div class="col-12 px-0">
               <div class="card-header bg-white">
                  <h3>@lang ("Favorite list")</h3>
               </div>
            </div>
         </div>
         <div class="card-body">
            <div class="row">
               <div class="col-md-4">
                <div class="favourite-view">
                     <img src="/assets/images/favorite-image.png" alt="favorite-image" class="favorite-image">
                     <p class="favourite-name">@lang ("Palase")</p>
                     <p class="favourite-save">@lang ("Saved three times")</p>
               </div>
              </div>
               <div class="col-md-4"></div>
               <div class="col-md-4"></div>
            </div>
         </div>
      </div>
   </div>
</section>


@endsection
