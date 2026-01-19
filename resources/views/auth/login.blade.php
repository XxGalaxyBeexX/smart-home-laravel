@extends('layouts.main')

@section('content')
<section class="auth-page">
  <div class="auth-box">
    <h2 class="auth-title">Вход</h2>

    <form class="auth-form" method="POST" action="{{ route('login') }}">
      @csrf

      {{-- Email (на макете подписано как "Логин") --}}
      <input
        class="auth-input @error('email') is-error @enderror"
        type="email"
        name="email"
        placeholder="Логин"
        value="{{ old('email') }}"
        required
        autocomplete="username"
      />
      @error('email')
        <div class="auth-error">{{ $message }}</div>
      @enderror

      {{-- Пароль --}}
      <input
        class="auth-input @error('password') is-error @enderror"
        type="password"
        name="password"
        placeholder="Пароль"
        required
        autocomplete="current-password"
      />
      @error('password')
        <div class="auth-error">{{ $message }}</div>
      @enderror

      <div class="auth-links">
        <a class="auth-link" href="{{ route('register.form') }}">нет аккаунта?</a>
        <a class="auth-link" href="#">Забыли пароль?</a>
      </div>

      <button class="auth-btn" type="submit">Войти</button>
    </form>
  </div>
</section>
@endsection
