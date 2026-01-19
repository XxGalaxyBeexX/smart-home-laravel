@extends('layouts.main')

@section('content')
<section class="auth-page">
  <div class="auth-box">
    <h2 class="auth-title">Регистрация</h2>

    <form class="auth-form" method="POST" action="{{ route('register') }}">
      @csrf

      {{-- Имя --}}
      <input
        class="auth-input @error('name') is-error @enderror"
        type="text"
        name="name"
        placeholder="Имя"
        value="{{ old('name') }}"
        required
        autocomplete="name"
      />
      @error('name')
        <div class="auth-error">{{ $message }}</div>
      @enderror

      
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
        autocomplete="new-password"
      />
      @error('password')
        <div class="auth-error">{{ $message }}</div>
      @enderror

      {{-- Подтверждение --}}
      <input
        class="auth-input"
        type="password"
        name="password_confirmation"
        placeholder="Подтвердите пароль"
        required
        autocomplete="new-password"
      />

      <div class="auth-links">
        <a class="auth-link" href="{{ route('login.form') }}">уже есть аккаунт?</a>
        <a class="auth-link" href="#">Забыли пароль?</a>
      </div>

      <button class="auth-btn" type="submit">Зарегистрироваться!</button>
    </form>
  </div>
</section>
@endsection
