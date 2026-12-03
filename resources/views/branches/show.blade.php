<x-layout title="Filialen">
    <x-panel title=" " class="branch-panel" id="branch-panel">
        <h2>Beschikbare vacatures bij dit filiaal</h2>

        @if($branch->vacancies && $branch->vacancies->isNotEmpty())
            <ul>
                @foreach($branch->vacancies as $vacancy)
                    <li>
                        <a href="{{ route('vacancies.show', $vacancy) }}">{{ $vacancy->title }}</a> 
                        ({{ $vacancy->hours_per_week }} uur per week)
                    </li>
                @endforeach
            </ul>
        @else
            <p>Geen openstaande vacatures bij dit filiaal.</p>
        @endif

        <hr class="my-4">

        <p><strong>Naam filiaal:</strong> {{ $branch->name }}</p>
        <p><strong>Beschrijving:</strong> {{ $branch->description }}</p>
        <p><strong>Bedrijf:</strong> {{ $branch->company->name ?? 'Onbekend' }}</p>
        <p><strong>Adres:</strong> {{ $branch->address ?? 'Onbekend' }}</p>
    </x-panel>

    <div class="mt-4">
        <a href="{{ route('branches.index') }}" class="btn btn-secondary">Terug naar alle filialen</a>
    </div>
</x-layout>