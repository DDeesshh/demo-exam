@extends('header')

@section('content')
    <div class="main-info mb-5">

        <h1 class="text-center">Платформа по изучению чего-то нового и IT-шного!</h1>
        <div class="auth">
            @auth
                @if (Auth::user()->role === 'admin')
                    <p class="text-center">Перейдите в административную панель для управления заявками!</p>
                    <div class="d-flex justify-content-center">
                        <a href="/admin"><button class="btn btn-primary">Админ панель</button></a>
                    </div>
                @else
                    <p class="text-center">Изучите свои заявки или создайте новую чтобы начать скорей обучение!</p>
                    <div class="d-flex justify-content-center">
                        <a href="/applications"><button class="btn btn-primary me-1">Мои заявки</button></a>
                        <a href="/application/create"> <button class="btn btn-success">Создать заявку</button></a>
                    </div>
                @endif
            @else
                <p class="text-center">Зарегистрируйтесь или войдите в аккаунт, чтобы оформить заявку на обучение!</p>
                <div class="d-flex justify-content-center">
                    <a href="/register"><button class="btn btn-primary me-1">Регистрация</button></a>
                    <a href="/login"><button class="btn btn-success">Вход</button></a>
                </div>
            @endauth
        </div>
    </div>

    <div id="carouselExampleInterval" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active" data-bs-interval="3000">
                <img src="img/1.jpg" class="d-block w-100" alt="photo-1">
            </div>
            <div class="carousel-item" data-bs-interval="3000">
                <img src="img/2.jpg" class="d-block w-100" alt="photo-2">
            </div>
            <div class="carousel-item" data-bs-interval="3000">
                <img src="img/3.jpg" class="d-block w-100" alt="photo-3">
            </div>
            <div class="carousel-item" data-bs-interval="3000">
                <img src="img/4.jpg" class="d-block w-100" alt="photo-4">
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleInterval" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleInterval" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
@endsection
