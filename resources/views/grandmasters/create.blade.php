@extends('layouts.app')
@section('title', 'Добавить гроссмейстера')
@section('content')
<h1 class="mb-4">Добавить гроссмейстера</h1>
<form action="{{ route('grandmasters.store') }}" method="POST" enctype="multipart/form-data" class="form-card needs-validation" novalidate>
    @include('grandmasters._form')
</form>
@endsection
