<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
</head>
<body>
    <h1>Bem-vindo à página inicial!</h1>
    <p>Esta é a página inicial do nosso aplicativo Laravel.</p>
    <br>
    <a href="/form_inserir">Adicionar novo funcionário</a>
    <br>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Email</th>    
                <th> # </th>
                <th> # </th>  
            </tr>
        </thead>
        <tbody>
            @foreach($funcionarios as $funcionario)
                <tr>
                    <td>{{ $funcionario->id }}</td>
                    <td>{{ $funcionario->nome }}</td>
                    <td>{{ $funcionario->email }}</td>

                    <td>
                        <form action="/formedit/{{ $funcionario->id }}" method="GET" style="display: inline;">
                            @csrf
                            <button type="submit">Editar</button>
                        </form>
                    </td>
                    
                    <td>
                        <form action="/remove" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <input type="hidden" name="id_botao_remover" value="{{ $funcionario->id }}">
                            <button type="submit">Excluir</button>
                        </form>
                    </td>
                





                </tr>
            @endforeach
        </tbody>
    
</body>
</html>