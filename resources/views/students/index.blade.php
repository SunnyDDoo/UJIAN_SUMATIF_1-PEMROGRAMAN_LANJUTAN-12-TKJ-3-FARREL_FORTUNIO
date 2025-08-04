
<style>
    table {
        border-collapse: collapse;
        width: 100%;
    }

    th, td {
        text-align: left;
        padding: 8px;
    }

    th {
        background-color: #4CAF50;
        color: white;
    }

    tr:nth-child(even) {
        background-color: #f2f2f2;
    }
</style>

@extends('layouts.app')

@section('content')
    <h1>Daftar Siswa</h1>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Nama</th>
                <th>Kelas</th>
                <th>Hobi</th>
                <th>Foto</th>
                <th>Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($students as $student)
                <tr>
                    <td>{{ $student['id'] }}</td>
                    <td>{{ $student['username'] }}</td>
                    <td>{{ $student['nama'] }}</td>
                    <td>{{ $student['kelas'] }}</td>
                    <td>{{ $student['hobi'] }}</td>
                    <td><img src="{{ $student['foto'] }}" alt="Foto {{ $student['nama'] }}" width="100"></td>
                    <td>{{ $student['deskripsi'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
@section('scripts')
    <script>
        // Tambahkan skrip JavaScript jika diperlukan
        console.log('Halaman siswa dimuat');
    </script>
@endsection