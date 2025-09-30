<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Major Buggy - Carros</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <style>
        body {
            background: linear-gradient(to bottom, #fdfbfb, #ebedee);
        }
        .navbar {
            background: #000000ff; /* cor vibrante, laranja estilo buggy */
        }
        .navbar-brand {
            font-weight: bold;
            font-size: 1.5rem;
        }
        .card {
            border-radius: 15px;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
        }
        .btn-buggy {
            background-color: #ff7e00;
            border: none;
            color: #fff;
        }
        .btn-buggy:hover {
            background-color: #e66d00;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark">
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

        <div class="card p-4">
            <h2 class="mb-3">Lista de Carros</h2>
            <table class="table table-striped table-hover">
                <thead class="table-warning">
                    <tr>
                        <th>#</th>
                        <th>Modelo</th>
                        <th>Placa</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($carros as $index => $cr)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $cr->modelo }}</td>
                            <td>{{ $cr->placa }}</td>
                            <td>
                                <a href="{{ route('carros.edit', $cr->id) }}" class="btn btn-sm btn-primary">✏️ Editar</a>

                                <form action="{{ route('carros.destroy', $cr->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">🗑️ Deletar</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>
