@extends('header')

@section('content')
    <h1 class="text-center mb-3">Вход</h1>

    {{-- Validation/Validation Quickstart/Displaying the Validation Errors --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('login') }}" method="POST">
        @csrf
        <div class="mb-3">
            <input type="text" name="login" class="form-control" id="exampleInputEmail1" placeholder="Логин" required>
        </div>
        <div class="mb-3">
            <input type="password" name="password" class="form-control" id="exampleInputPassword1" placeholder="Пароль" required>
        </div>

        <button type="submit" class="btn btn-primary">Войти</button>

        <div class="redirect-to-register mt-3">
            <a href="/register">Нет аккаунта? Зарегистрироваться</a>
        </div>
    </form>
@endsection
