<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
     <form action="{{ route('category.update',$category) }}" method="POST">
        @csrf
        @method('PUT')
        <label>Kategory</label>
        <input type="text" name='category.name' value="{{ $category->category_name }}">
        <button type="submit">submit</button>
    </form>
</body>
</html>