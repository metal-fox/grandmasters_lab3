@csrf

<div class="mb-3">
    <label for="name" class="form-label">Имя</label>
    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $grandmaster->name ?? '') }}" maxlength="255" required>
    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="country" class="form-label">Страна</label>
    <input type="text" class="form-control @error('country') is-invalid @enderror" id="country" name="country" value="{{ old('country', $grandmaster->country ?? '') }}" maxlength="100" required>
    @error('country')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="birth_date" class="form-label">Дата рождения</label>
    <input type="date" class="form-control @error('birth_date') is-invalid @enderror" id="birth_date" name="birth_date" value="{{ old('birth_date', isset($grandmaster) && $grandmaster->birth_date ? $grandmaster->birth_date->format('Y-m-d') : '') }}" required>
    @error('birth_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="max_rating" class="form-label">Максимальный рейтинг</label>
    <input type="number" class="form-control @error('max_rating') is-invalid @enderror" id="max_rating" name="max_rating" value="{{ old('max_rating', $grandmaster->max_rating ?? '') }}" min="0" max="4000" required>
    @error('max_rating')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="tournament" class="form-label">Турнир</label>
    <input type="text" class="form-control @error('tournament') is-invalid @enderror" id="tournament" name="tournament" value="{{ old('tournament', $grandmaster->tournament ?? '') }}" maxlength="255" required>
    @error('tournament')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="result" class="form-label">Результат</label>
    <input type="number" step="0.5" class="form-control @error('result') is-invalid @enderror" id="result" name="result" value="{{ old('result', $grandmaster->result ?? '') }}" min="0" max="100" required>
    @error('result')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="image" class="form-label">Изображение</label>
    <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image" accept=".jpg,.jpeg,.png,.webp">
    @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
    @if (isset($grandmaster) && $grandmaster->image)
        <div class="mt-3"><img src="{{ asset('storage/' . $grandmaster->image) }}" class="form-preview" alt="{{ $grandmaster->name }}"></div>
    @endif
</div>

<button type="submit" class="btn btn-accent">Сохранить</button>
<a href="{{ route('grandmasters.index') }}" class="btn btn-secondary">Отмена</a>
