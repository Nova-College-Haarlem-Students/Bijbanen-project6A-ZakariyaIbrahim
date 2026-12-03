<x-layout title="Bedrijf Info">
    <x-panel title="Bedrijf informatie" class="company-panel" id="">
        <h2>{{ $company->name }}</h2>

        <p><strong>Website:</strong> <a href="{{ $company->website }}" target="_blank">{{ $company->website }}</a></p>

        <hr class="my-4">

        <h3>Filialen en Vacatures</h3>

        @if($company->branches && $company->branches->isNotEmpty())
            @foreach($company->branches as $branch)
                <div class="mb-4">
                    <h4>
                        <a href="{{ route('branches.show', $branch) }}">{{ $branch->name }}</a>
                    </h4>
                    <p>{{ $branch->description }}</p>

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
                        <p class="text-muted">Geen openstaande vacatures bij dit filiaal.</p>
                    @endif
                </div>
            @endforeach
        @else
            <p>Geen filialen bekend voor dit bedrijf.</p>
        @endif
    </x-panel>

    <div class="mt-4">
        <a href="{{ route('companies.index') }}" class="btn btn-secondary">Terug naar alle bedrijven</a>
    </div>
</x-layout>