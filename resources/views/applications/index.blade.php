@extends('header')

@section('content')
    <h1 class="text-center mb-3">Мои заявки</h1>

    <div class="redirect-to-create-application mt-3 d-flex justify-content-center mb-3">
        <a href="/application/create"><button class="btn btn-success">Создать новую заявку</button></a>
    </div>
    <div class="row">

        @forelse ($applications as $app)
            <div class="col-lg-4 col-md-6 col-12 mb-4">
                <div class="card" style="width: 18rem;">
                    <div class="card-body">

                        <h4 class="card-title">{{ $app->title }}</h4>

                        <div class="d-flex mb-3">
                            @if ($app->status == 'Новая')
                                <span class="badge bg-warning">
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

                        <form action="/review/{{ $app->id }}" method="POST">
                            @csrf
                            @if ($app->status === 'Обучение завершено')
                                <textarea name="review" class="form-control mb-2" rows="3" placeholder="Оставьте отзыв">{{ $app->review }}</textarea>
                                <button class="btn btn-outline-primary w-100">
                                    Сохранить отзыв
                                </button>
                            @else
                            <p>Вы не можете написать отзыв, так как обучение еще не завершено.</p>
                            @endif
                        </form>

                    </div>
                </div>
            </div>

        @empty

            <div class="col-12">
                <div class="alert alert-info">
                    У вас пока нет заявок
                </div>
            </div>
        @endforelse

    </div>
@endsection
