<x-layout title="Vacatures">
    <x-panel title="Vacature informatie" class="vacancy-panel" id="vacancy-panel">
        <h2>{{ $vacancy->title }}</h2>
        <p><strong>Beschrijving:</strong> {{ $vacancy->description }}</p>
        <p><strong>Uren per week:</strong> {{ $vacancy->hours_per_week }} uur</p>
        <p><strong>Minimum leeftijd:</strong> {{ $vacancy->min_age }} jaar</p>
        <p><strong>Uurloon:</strong> €{{ number_format($vacancy->hourly_pay / 100, 2, ',', '.') }}</p>
        <hr class="my-4">
        <h3>Filiaal & Bedrijf</h3>
        <p><strong>Filiaal:</strong> 
            <a href="{{ route('branches.show', $vacancy->branch) }}">
                {{ $vacancy->branch->name }}
            </a>
        </p>
        <p><strong>Bedrijf:</strong> {{ $vacancy->branch->company->name ?? 'Onbekend' }}</p>
        <a href="{{ route('vacancies.index') }}">Terug naar overzicht</a>
        <div>
        <button type="submit"><a href="{{ route('vacancies.edit', $vacancy) }}">Bewerken</a></button>
        </div>
        <form action="{{ route('vacancies.destroy', $vacancy) }}" method="POST" onsubmit="return confirm('Weet je zeker dat je deze vacature wilt verwijderen?');">
            @csrf
            @method('DELETE')
            <button type="submit">Verwijderen</button>
        </form>
    </x-panel>
    <div class="mt-4">
        <a href="{{ route('vacancies.index') }}" class="btn btn-secondary">Terug naar alle vacatures</a>
    </div>
</x-layout>