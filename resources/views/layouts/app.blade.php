<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Major Buggy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(to bottom, #fdfbfb, #ebedee); }
        .navbar { background-color: #000000; }
        .navbar-brand { font-weight: bold; font-size: 1.5rem; }
        .btn-buggy { background-color: #ff7e00; color:#fff; border:none; }
        .btn-buggy:hover { background-color: #e66d00; }
        .card { border-radius: 15px; box-shadow: 0px 4px 10px rgba(0,0,0,0.1); }
        .btn-buggy {
    background-color: #ff7e00; /* laranja Major Buggy */
    color: #fff; /* texto branco */
    border: none;
    transition: background-color 0.3s ease;
}

.btn-buggy:hover {
    background-color: #e66d00; /* laranja mais escuro ao passar o mouse */
}

    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('carros.index') }}"> Major Buggy</a>
            <div>
                <a href="{{ route('carros.create') }}" class="btn btn-buggy">+ Novo Carro</a>
            </div>
        </div>
    </nav>
    

    <div class="container mt-4">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $erro)
                        <li>{{ $erro }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Aqui entra o conteúdo das páginas --}}
        @yield('content')
    </div>
</body>
</html>

