{{-- @extends('layouts.main')

@section('content')
<section class="profile-page">
  <h1>Профиль</h1>

  <p><b>Имя:</b> {{ auth()->user()->name }}</p>
  <p><b>Email:</b> {{ auth()->user()->email }}</p>

  <form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit">Выйти</button>
  </form>
</section>
@endsection --}}
@extends('layouts.main')

@section('title', 'Профиль')

@section('content')
<section class="profile-page">
  <div class="profile-card">
    <div class="profile-avatar" aria-hidden="true">
      {{-- SVG-иконка пользователя (ничего качать не надо) --}}
      <svg viewBox="0 0 64 64" class="profile-avatar__svg">
        <circle cx="32" cy="32" r="29" fill="none" stroke="currentColor" stroke-width="3"/>
        <circle cx="32" cy="26" r="10" fill="none" stroke="currentColor" stroke-width="3"/>
        <path d="M14 54c4.5-9 13-14 18-14s13.5 5 18 14" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
      </svg>
    </div>

    <div class="profile-info">
      <div class="profile-row">
        <span class="profile-label">Логин:</span>
        <span class="profile-value">{{ auth()->user()->name ?? '—' }}</span>
      </div>

      <div class="profile-row">
        <span class="profile-label">Email:</span>
        <span class="profile-value">{{ auth()->user()->email ?? '—' }}</span>
      </div>


    </div>
  </div>
</section>
@endsection
