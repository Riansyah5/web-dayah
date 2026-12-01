<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Data Santri</title>
  <style>
    body { font: 12px Arial, sans-serif; color: #222; }
    table { width: 100%; border-collapse: collapse; }
    th, td { border: 1px solid #aaa; padding: 6px; text-align: left; }
    thead { display: table-header-group; }
    tr { break-inside: avoid; }
    @media print { button { display: none; } }
  </style>
</head>
<body>
  <button type="button" onclick="window.print()">Cetak</button>
  <h1>Data Santri Aktif</h1>
  @if(request('search'))<p>Pencarian: {{ request('search') }}</p>@endif
  <table>
    <thead><tr><th>No</th><th>Nama Santri</th><th>NISN / NIS</th><th>Tempat / Tgl Lahir</th><th>Asrama / Kamar</th><th>Jenjang</th><th>Kelas</th></tr></thead>
    <tbody>
      @forelse($students as $student)
        <tr>
          <td>{{ $loop->iteration }}</td>
          <td>{{ $student->name }}<br>{{ $student->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
          <td>{{ $student->nisn ?? '-' }} / {{ $student->nis }}</td>
          <td>{{ $student->birth_place }}, {{ $student->birth_date?->locale('id')->translatedFormat('d F Y') ?? '-' }}</td>
          <td>{{ $student->dormitory ?? 'Non-Mukim' }} / {{ $student->room ?? '-' }}</td>
          <td>{{ $student->education_level ?? '-' }}</td><td>{{ $student->class_group ?: '-' }}</td>
        </tr>
      @empty
        <tr><td colspan="7">Data santri tidak ditemukan.</td></tr>
      @endforelse
    </tbody>
  </table>
</body>
</html>
