<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
     <h1>Data Kategory</h1>

    {{ session('success') }}<br>

    <div>
        <div>
            <a href="{{ route('category.create') }}" >Tambah Data Baru</a>
        </div>
    

    <div>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Jenis Kategory</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($category as $data)
                <tr>
                    <td> {{ $data->id }} </td>
                    <td> <a href="{{ route('category.show',$data) }}">{{ $data->category_name }}</a></td>
                    <td>
                        <form method="POST" action="{{ route('category.destroy', $data->id) }}">
                            @csrf
                            @method('DELETE')
                            <a href="{{ route('category.edit',$data) }}">Edit</a>

                            <button type="submit" onclick="return confirm('sure?')">Hapus</button>
                        </form>
                     </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $category->links() }}
    </div>
</body>
</html>