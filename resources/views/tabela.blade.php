<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link href="{{ asset('assets/css/styles.css') }}" rel="stylesheet" />
    <title>Tabela do Campeonato Paulista</title>
</head>
<body>
    <h1>Tabela de Jogos 2025</h1>
    <a href="{{ url('/') }}">Voltar para Home</a>

    <table border="1" cellpadding="8" cellspacing="0" style="margin: 20px auto; border-collapse: collapse; width: 80%;">
        <thead style="background-color: #d32f2f; color: white;">
            <tr>
                <th>Data</th>
                <th>Hora</th>
                <th>Mandante</th>
                <th>Visitante</th>
                <th>Local</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>10/02/2025</td>
                <td>16:00</td>
                <td>Corinthians</td>
                <td>Palmeiras</td>
                <td>Arena Corinthians</td>
            </tr>
            <tr>
                <td>11/02/2025</td>
                <td>18:30</td>
                <td>São Paulo</td>
                <td>Santos</td>
                <td>Morumbi</td>
            </tr>
            <tr>
                <td>12/02/2025</td>
                <td>20:00</td>
                <td>Palmeiras</td>
                <td>São Paulo</td>
                <td>Allianz Parque</td>
            </tr>
        
        </tbody>
    </table>
</body>
</html>
