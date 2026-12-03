@props(['title' => 'Bijbanen Haarlem'])

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
</head>
<body>
    <header>
        <h1>Bijbanen Haarlem</h1>
        <nav>
            <a href="/home">Thuis</a>
            <a href="/vacancies">Vacatures</a>
            <a href="/companies">Bedrijven</a>
            <a href="/branches">Filialen</a>
        </nav>
        <hr>
    </header>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <main>
        {{ $slot }}
    </main>

    <hr>
    <footer>
        <p>&copy; {{ date('Y') }} Bijbanen Haarlem</p>
    </footer>
</body>
</html>