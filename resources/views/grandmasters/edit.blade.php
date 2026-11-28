@extends('layouts.app')
@section('title', 'Редактировать гроссмейстера')
@section('content')
<h1 class="mb-4">Редактировать гроссмейстера</h1>
<form action="{{ route('grandmasters.update', $grandmaster) }}" method="POST" enctype="multipart/form-data" class="form-card needs-validation" novalidate>
    @method('PUT')
    @include('grandmasters._form')
</form>
@endsection
