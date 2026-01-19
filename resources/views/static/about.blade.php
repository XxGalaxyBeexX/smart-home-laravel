@extends('layouts.main')

@section('title', 'About')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/about.css') }}">
@endpush

@section('content')
  <div class="container">
    <h1>About</h1>
  </div>
@endsection
