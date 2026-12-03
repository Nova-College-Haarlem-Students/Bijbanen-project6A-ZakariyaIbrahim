<x-layout title="Filialen">
    <h1>Alle Filialen</h1>

    @if($branches->isEmpty())
        <p>Geen filiaalen gevonden. </p>
    @else
        @foreach($branches as $branch)
            <x-panel title=" " class="branch-panel">
                <h2><a href="{{ route('branches.show', $branch) }}">{{ $branch->name }}</a></h2>
                <p>Bedrijf: {{ $branch->company->name ?? 'Onbekend' }}</p>
            </x-panel>
        @endforeach
    @endif
</x-layout>