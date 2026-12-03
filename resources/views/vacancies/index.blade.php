<x-layout title="Vacatures">
    <h1>Alle Vacatures</h1>
    
    <a href="{{ route('vacancies.create') }}" class="btn btn-primary mb-3">Nieuwe vacature toevoegen</a>

    <form method="GET" action="{{ route('vacancies.index') }}" class="row g-2 mb-4">
        <div class="col-md-5">
            <input type="text"
                   name="search"
                   class="form-control"
                   placeholder="Zoek op titel..."
                   value="{{ request('search') }}">
        </div>
        <div class="col-md-4">
            <select name="branch_id" class="form-select">
                <option value="">Alle filialen</option>
                @foreach($branches as $branch)
                    <option value="{{ $branch->id }}" {{ request('branch_id') == $branch->id ? 'selected' : '' }}>
                        {{ $branch->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-primary w-100">Zoeken</button>
        </div>
    </form>

    @if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    @if($vacancies->isEmpty())
        <p>Geen vacatures gevonden.</p>
    @else
        @foreach($vacancies as $vacancy)
            <x-panel title=" " class="vacancy-panel">
                <h2><a href="{{ route('vacancies.show', $vacancy) }}">{{ $vacancy->title }}</a></h2>
                <p>{{ $vacancy->description }}</p>
                <p>Uren per week: {{ $vacancy->hours_per_week }}</p>
                <p>Uurloon: €{{ number_format($vacancy->hourly_pay / 100, 2, ',', '.') }}</p>
                <p>Filiaal: {{ $vacancy->branch->name ?? 'Onbekend' }}</p>
                <a href="{{ route('vacancies.show', $vacancy) }}">Bekijken</a>
                <a href="{{ route('vacancies.edit', $vacancy) }}">Bewerken</a>
                <form action="{{ route('vacancies.destroy', $vacancy) }}" method="POST" onsubmit="return confirm('Weet je zeker dat je deze vacature wilt verwijderen?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Verwijderen</button>
                </form>
            </x-panel>
        @endforeach
    @endif
</x-layout>