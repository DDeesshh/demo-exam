@extends('header')

@section('content')
    <h1 class="text-center mb-3">Административная панель</h1>

    <div class="row">

        @foreach ($applications as $app)
            <div class="col-lg-4 col-md-6 col-12 mb-4">
                <div class="card" style="width: 18rem;">
                    <div class="card-body">

                        <h4 class="card-title">{{ $app->title }}</h4>
                        <h6 class="card-subtitle mb-2 text-body-secondary"><strong>ID пользователя: </strong>
                            {{ $app->user_id }}
                        </h6>

                        <div class="d-flex mb-3">
                            @if ($app->status == 'Новая')
                                <span class="badge bg-warning text-dark">
                                    Новая
                                </span>
                            @elseif($app->status == 'Обучение идет')
                                <span class="badge bg-primary">
                                    Обучение идет
                                </span>
                            @else
                                <span class="badge bg-success">
                                    Обучение завершено
                                </span>
                            @endif
                        </div>

                        <h6 class="card-subtitle mb-2 text-body-secondary"><strong>Дата начала:</strong>
                            {{ $app->start_date }}
                        </h6>
                        <p class="card-text text-body-secondary"><strong>Оплата:</strong> {{ $app->payment_method }}</p>

                        <form action="/admin/status/{{ $app->id }}" method="POST">
                            @csrf
                            <select name="status" class="form-select mb-3" aria-label="Default select example" required>
                                <option value="">Выберете статус заявки</option>
                                <option value="Новая">Новая</option>
                                <option value="Обучение идет">Обучение идет</option>
                                <option value="Обучение завершено">Обучение завершено</option>
                            </select>

                            <button class="btn btn-primary">Обновить статус</button>

                        </form>

                    </div>
                </div>
            </div>
        @endforeach

    </div>
@endsection
