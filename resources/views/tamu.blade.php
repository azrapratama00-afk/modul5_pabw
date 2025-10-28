<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar-Daftar Tamu</title>
</head>
<body>
    <h2>Daftar Tamu Eropa</h2>
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>No. Kamar</th>
            <th>Tanggal Check In</th>
            <th>Tanggal Check Out</th>
            <th>Status Pembayran</th>
        </tr>

        @foreach ($tamu as $tm)
        <tr>
            <td>{{ $tm->id }}</td>
            <td>{{ $tm->namatm }}</td>
            <td>{{ $tm->nokamar }}</td>
            <td>{{ $tm->tgli }}</td>
            <td>{{ $tm->tglo }}</td>
            <td>{{ $tm->status }}</td>
        </tr>
        @endforeach
    </table>
</body>
</html>