<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Input Tamu</title>
</head>
<body>
    <h2>Input Data Tamu</h2>

    <form action="/simpanse" method="POST">
        @csrf
        <label>Nama:</label><br>
        <input type="text" name="namatm"><br><br>

        <label>No. Kamar:</label><br>
        <input type="text" name="nokamar"><br><br>

        <label>Tanggal Check In:</label><br>
        <input type="date" name="tgli"><br><br>

        <label>Tanggal Check Out:</label><br>
        <input type="date" name="tglo"><br><br>

         <label>Status Pembayaran:</label><br>
        <input type="text" name="status"><br><br>

        <button type="submit">Simpan</button>
    </form>
</body>
</html>