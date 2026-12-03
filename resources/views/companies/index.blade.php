<x-layout title="Bedrijven">
    <h1>Alle Bedrijven</h1>

    @if($companies->isEmpty())
        <p>Geen bedrijven gevonden.</p>
    @else
        @foreach($companies as $company)
            <x-panel title="" class="company-panel">
                <h2><a href="{{ route('companies.show', $company) }}">{{ $company->name }}</a></h2>
                @if($company->website)
                    <p>Website: <a href="{{ $company->website }}" target="_blank">{{ $company->website }}</a></p>
                @endif
            </x-panel>
        @endforeach
    @endif
</x-layout>