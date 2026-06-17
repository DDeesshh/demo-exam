@extends('header')

@section('content')
    <h1 class="text-center mb-3">Форма заявки</h1>

    <div class="redirect-to-create-application mt-3 d-flex justify-content-center mb-3">
        <a href="/applications"><button class="btn btn-success">Мои заявки</button></a>
    </div>

    <form action="{{ route('applications.store') }}" method="POST">
        @csrf
        <select name="title" class="form-select mb-3" aria-label="Default select example" required>
            <option value="">Выберете название курса</option>
            <option value="Веб-разработка">Веб-разработка</option>
            <option value="Графический дизайн">Графический дизайн</option>
            <option value="Тестирование ПО">Тестирование ПО</option>
        </select>

        <div class="mb-3">
            <input type="date" name="start_date" class="form-control" id="exampleInputEmail1" placeholder="Дата начала"
                min="{{ date('Y-m-d') }}" required>
        </div>
        <select name="payment_method" class="form-select mb-3" aria-label="Default select example" required>
            <option value="">Выберете способ оплаты</option>
            <option value="Перевод по номеру телефона">Перевод по номеру телефона</option>
            <option value="Наличные">Наличные</option>
        </select>

        <button class="btn btn-primary">Отправить заявку</button>

    </form>
@endsection
