
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Buku</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin: 8px 0 15px;
            box-sizing: border-box;
        }

        label {
            font-weight: bold;
        }

        button, a {
            display: inline-block;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
        }

        button {
            background: #2563eb;
            color: white;
        }

        a {
            background: #6b7280;
            color: white;
        }

        .error {
            color: red;
            font-size: 14px;
        }
    </style>
</head>

<body>
<div class="container">
    <h1>Tambah Buku</h1>

    @if($errors->any())
        <div class="error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('books.store') }}" method="POST">
        @csrf

        <label>Judul Buku</label>
        <input type="text" name="judul"
            value="{{ old('judul') }}" required>

        <label>Penulis</label>
        <input type="text" name="penulis"
            value="{{ old('penulis') }}" required>

        <label>Kategori Buku</label>
        <select name="category_id" required>
            <option value="">-- Pilih Kategori --</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                    {{ $category->nama_kategori }}
                </option>
            @endforeach
        </select>

        <label>Tahun Terbit</label>
        <input type="number" name="tahun_terbit"
            value="{{ old('tahun_terbit') }}"
            min="1000" max="9999">

        <label>Stok</label>
        <input type="number" name="stok"
            value="{{ old('stok', 0) }}"
            min="0" required>

        <button type="submit">Simpan Buku</button>
        <a href="{{ route('books.index') }}">Kembali</a>
    </form>
</div>
</body>
</html>
