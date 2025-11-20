<!DOCTYPE html>
<html>
<head>
    <title>Daftar Wali Kelas</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #4CAF50; color: white; }
        tr:hover { background-color: #f5f5f5; }
        .btn { padding: 8px 16px; text-decoration: none; border-radius: 4px; display: inline-block; margin: 5px 0; }
        .btn-primary { background-color: #4CAF50; color: white; }
        .btn-warning { background-color: #ff9800; color: white; }
        .btn-danger { background-color: #f44336; color: white; }
        .btn-secondary { background-color: #666; color: white; }
        .alert { padding: 15px; margin-bottom: 20px; border-radius: 4px; }
        .alert-success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
    </style>
</head>
<body>
    <h2>Daftar Wali Kelas</h2>
    
    <a href="{{ route('home') }}" class="btn btn-secondary">← Kembali ke Home</a>
    <a href="{{ route('walas.create') }}" class="btn btn-primary">+ Tambah Wali Kelas</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Jenjang</th>
                <th>Nama Kelas</th>
                <th>Tahun Ajaran</th>
                <th>Wali Kelas (Guru)</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($walas as $index => $w)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $w->jenjang }}</td>
                    <td>{{ $w->namakelas }}</td>
                    <td>{{ $w->tahunajaran }}</td>
                    <td>{{ $w->guru->nama ?? '-' }}</td>
                    <td>
                        <a href="{{ route('walas.edit', $w->idwalas) }}" class="btn btn-warning">Edit</a>
                        <a href="{{ route('walas.delete', $w->idwalas) }}" 
                           class="btn btn-danger" 
                           onclick="return confirm('Yakin ingin menghapus wali kelas ini?')">Hapus</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center;">Belum ada data wali kelas</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
