<!DOCTYPE html>
<html>
<head>
    <title>Daftar Pemasukan</title>
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid black; padding: 8px; text-align: center; }
    </style>
</head>
<body>
    <h2>Daftar Pemasukan</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama User</th>
                <th>Nama Pemasukan</th>
                <th>Tanggal</th>
                <th>Jumlah</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($incomes as $index => $income)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $income->user->name ?? '-' }}</td>
                <td>{{ $income->title }}</td>
                <td>{{ \Carbon\Carbon::parse($income->date)->format('d-m-Y') }}</td>
                <td>{{ number_format($income->amount, 0, ',', '.') }}</td>
                <td>{{ $income->description ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
