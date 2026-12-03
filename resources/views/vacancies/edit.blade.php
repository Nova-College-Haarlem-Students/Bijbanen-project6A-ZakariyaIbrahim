<x-layout :title="'Vacature bewerken: ' . $vacancy->title">
    <h1>Vacature bewerken : {{ $vacancy->title }}</h1>
    <form action="{{ route('vacancies.update', $vacancy) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="title" class="form-label">Titel</label>
            <input type="text"
                   class="form-control @error('title') is-invalid @enderror"
                   id="title"
                   name="title"
                   value="{{ old('title', $vacancy->title) }}">
            @error('title')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Omschrijving</label>
            <textarea class="form-control @error('description') is-invalid @enderror"
                      id="description"
                      name="description"
                      rows="3">{{ old('description', $vacancy->description) }}</textarea>
            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="hours_per_week" class="form-label">Uren per week</label>
            <input type="number"
                   class="form-control @error('hours_per_week') is-invalid @enderror"
                   id="hours_per_week"
                   name="hours_per_week"
                   value="{{ old('hours_per_week', $vacancy->hours_per_week) }}">
            @error('hours_per_week')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="min_age" class="form-label">Minimale leeftijd</label>
            <input type="number" class="form-control" id="min_age" name="min_age" value="{{ old('min_age') }}">
        </div>
        <div class="mb-3">
            <label for="hourly_pay" class="form-label">Uurloon in euro's (optioneel)</label>
            <input type="number"
                   class="form-control @error('hourly_pay') is-invalid @enderror"
                   id="hourly_pay"
                   name="hourly_pay"
                   step="0.01"
                   min="0"
                   value="{{ old('hourly_pay', $vacancy->hourly_pay ? $vacancy->hourly_pay / 100 : '') }}">
            @error('hourly_pay')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="branch_id" class="form-label">Filiaal</label>
            <select class="form-select @error('branch_id') is-invalid @enderror"
                    id="branch_id"
                    name="branch_id">
                <option value="">-- Kies een filiaal --</option>
                @foreach($branches as $branch)
                    <option value="{{ $branch->id }}"
                            {{ old('branch_id', $vacancy->branch_id) == $branch->id ? 'selected' : '' }}>
                        {{ $branch->name }} ({{ $branch->company->name ?? 'Onbekend' }})
                    </option>
                @endforeach
            </select>
            @error('branch_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <button type="submit" class="btn btn-primary">Opslaan</button>
        <a href="{{ route('vacancies.show', $vacancy) }}" class="btn btn-secondary">Annuleren</a>
    </form>
</x-layout>