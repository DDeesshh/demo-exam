@extends('header')

@section('content')
    <h1 class="text-center mb-3">Регистрация</h1>

        {{-- Validation/Validation Quickstart/Displaying the Validation Errors --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('register') }}" method="POST">
        @csrf
        <div class="mb-3">
            <input type="text" name="full_name" class="form-control" id="exampleInputEmail1" placeholder="ФИО" required>
        </div>
        <div class="mb-3">
            <input type="emil" name="email" class="form-control" id="exampleInputEmai l1" placeholder="E-mail" required>
        </div>
        <div class="mb-3">
            <input type="tel" name="phone" class="form-control" id="exampleInputEmail1" placeholder="Телефон" required>
        </div>
        <div class="mb-3">
            <input type="text" name="login" class="form-control" id="exampleInputEmail1" placeholder="Логин" required>
        </div>
        <div class="mb-3">
            <input type="password" name="password" class="form-control" id="exampleInputPassword1" placeholder="Пароль" required>
        </div>

        <button type="submit" class="btn btn-primary">Зарегистрироваться</button>

        <div class="redirect-to-login mt-3">
            <a href="/login">Есть аккаунт? Войти</a>
        </div>
    </form>
@endsection
