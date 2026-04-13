<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hotel Reservation</title>
</head>
<body style="text-align:center; margin-top:100px">

<h1>Selamat Datang</h1>
<h3>Sistem Reservasi Hotel</h3>

<br><br>

<a href="{{ route('login') }}">
    <button style="padding:10px 20px;">Login Admin</button>
</a>

<br><br>

<a href="{{ route('kamar.index') }}">
    <button style="padding:10px 20px;">Reservasi Kamar</button>
</a>

</body>
</html>
