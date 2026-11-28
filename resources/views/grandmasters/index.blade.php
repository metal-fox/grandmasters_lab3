@extends('layouts.app')

@section('title', 'Список гроссмейстеров')

@section('content')
<h1 class="mb-4">Список гроссмейстеров</h1>

<div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 row-cols-xl-4 row-cols-xxl-5 g-4">
@foreach ($grandmasters as $grandmaster)
    <div class="col">
        <div class="card h-100 shadow-sm grandmaster-card">
            @if ($grandmaster->image)
                <img src="{{ asset('storage/' . $grandmaster->image) }}" class="card-img-top" alt="{{ $grandmaster->name }}">
            @endif
            <div class="card-body d-flex flex-column">
                <span class="badge text-bg-dark align-self-start mb-2">Гроссмейстер</span>
                <h2 class="card-title h5">{{ $grandmaster->name }}</h2>
                <p class="mb-1"><strong>Страна:</strong> {{ $grandmaster->country }}</p>
                <p class="mb-1"><strong>Рейтинг:</strong> {{ $grandmaster->max_rating }}</p>
                <p class="mb-3"><strong>Результат:</strong> {{ $grandmaster->result }} очков</p>
                <div class="mt-auto d-grid gap-2">
                    <a href="{{ route('grandmasters.show', $grandmaster) }}" class="btn btn-primary">Подробнее</a>
                    <a href="{{ route('grandmasters.edit', $grandmaster) }}" class="btn btn-outline-secondary">Редактировать</a>
                    <form action="{{ route('grandmasters.destroy', $grandmaster) }}" method="POST" onsubmit="return confirm('Удалить объект?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger w-100">Удалить</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endforeach
</div>

@if ($grandmasters->isEmpty())
    <p>Объектов пока нет.</p>
@endif
@endsection
