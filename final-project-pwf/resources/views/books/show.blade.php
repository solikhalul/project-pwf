<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Buku - Perpustakaan Digital</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 700px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h1 {
            color: #333;
        }

        .detail {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .detail th, .detail td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        .detail th {
            width: 35%;
            background: #f4f6f9;
        }

        .btn {
            display: inline-block;
            padding: 10px 15px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
        }

        .edit {
            background: #f59e0b;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Detail Buku</h1>

    <table class="detail">
        <tr>
            <th>Judul Buku</th>
            <td>{{ $book->judul }}</td>
        </tr>
        <tr>
            <th>Penulis</th>
            <td>{{ $book->penulis }}</td>
        </tr>
        <tr>
            <th>Penerbit</th>
            <td>{{ $book->penerbit ?? '-' }}</td>
        </tr>
        <tr>
            <th>Tahun Terbit</th>
            <td>{{ $book->tahun_terbit ?? '-' }}</td>
        </tr>
        <tr>
            <th>Stok</th>
            <td>{{ $book->stok }}</td>
        </tr>
    </table>

    <a href="{{ route('books.index') }}" class="btn">
        Kembali
    </a>

    <a href="{{ route('books.edit', $book->id) }}" class="btn edit">
        Edit Buku
    </a>
</div>

</body>
</html>
