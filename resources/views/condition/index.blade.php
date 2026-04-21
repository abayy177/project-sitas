<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Data Kondisi</h1>

    {{ session('success') }}<br>

    <div>
        <div>
            <a href="{{ route('condition.create') }}" >Tambah Data Baru</a>
        </div>
    

    <div>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Kondisi</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($condition as $data)
                <tr>
                    <td> {{ $data->id }} </td>
                    <td> <a href="{{ route('condition.show',$data) }}">{{ $data->condition_name }}</a></td>
                    <td>
                        <form method="POST" action="{{ route('condition.destroy', $data->id) }}">
                            @csrf
                            @method('DELETE')
                            <a href="{{ route('condition.edit',$data) }}">Edit</a>

                            <button type="submit" onclick="return confirm('sure?')">Hapus</button>
                        </form>
                     </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $condition->links() }}
    </div>
</body>
</html>