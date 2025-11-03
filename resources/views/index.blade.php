@extends('partials.layout')
@section('title', 'Home')
@section('content')
  @include('partials.hero')
  @include('partials.whoweare')
  @include('partials.players')
  @include('partials.games')
  @include('partials.footer')

@endsection
