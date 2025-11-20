<!DOCTYPE html>
<html>
<head>
    <title>Tambah Wali Kelas</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, select { width: 100%; max-width: 400px; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
        .btn { padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; margin-right: 10px; }
        .btn-primary { background-color: #4CAF50; color: white; }
        .btn-secondary { background-color: #666; color: white; text-decoration: none; display: inline-block; }
        .error { color: red; font-size: 14px; margin-top: 5px; }
    </style>
</head>
<body>
    <h2>Tambah Wali Kelas</h2>
    
    <a href="{{ route('walas.index') }}" class="btn btn-secondary">← Kembali</a>
    <br><br>

    <form action="{{ route('walas.store') }}" method="POST">
        @csrf
        
        <div class="form-group">
            <label>Jenjang (Tingkat):</label>
            <select name="jenjang" required>
                <option value="">-- Pilih Jenjang --</option>
                <option value="X" {{ old('jenjang') == 'X' ? 'selected' : '' }}>X</option>
                <option value="XI" {{ old('jenjang') == 'XI' ? 'selected' : '' }}>XI</option>
                <option value="XII" {{ old('jenjang') == 'XII' ? 'selected' : '' }}>XII</option>
            </select>
            @error('jenjang')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Nama Kelas:</label>
            <select name="namakelas" required>
                <option value="">-- Pilih Kelas --</option>
                <option value="A" {{ old('namakelas') == 'A' ? 'selected' : '' }}>A</option>
                <option value="B" {{ old('namakelas') == 'B' ? 'selected' : '' }}>B</option>
                <option value="C" {{ old('namakelas') == 'C' ? 'selected' : '' }}>C</option>
            </select>
            @error('namakelas')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Tahun Ajaran:</label>
            <input type="text" name="tahunajaran" value="{{ old('tahunajaran') }}" placeholder="Contoh: 2024/2025" required>
            @error('tahunajaran')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Wali Kelas (Guru):</label>
            <select name="idguru" required>
                <option value="">-- Pilih Guru --</option>
                @foreach($guru as $g)
                    <option value="{{ $g->idguru }}" {{ old('idguru') == $g->idguru ? 'selected' : '' }}>
                        {{ $g->nama }} - {{ $g->mapel }}
                    </option>
                @endforeach
            </select>
            @error('idguru')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</body>
</html>
