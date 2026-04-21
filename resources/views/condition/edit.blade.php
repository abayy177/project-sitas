<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="{{ route('condition.update',$condition) }}" method="POST">
        @csrf
        @method('PUT')
        <label>Kondisi</label>
        <input type="text" name='condition.name' value="{{ $condition->condition_name }}">
        <button type="submit">submit</button>
    </form>
</body>
</html>