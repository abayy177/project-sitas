<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Tambah Lokasi Baru</h1>
  <form method="POST" action="{{ route('location.store') }}">
        @csrf
        Nama Lokasi
        <input type="Text" name="location_name">
     <button type="submit" >Submit</button>
    </form>
</body>
</html>