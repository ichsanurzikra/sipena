@php $isEdit = isset($siswa); @endphp

<form method="POST" enctype="multipart/form-data"
      action="{{ $isEdit ? route('siswa.update', $siswa) : route('siswa.store') }}">
    @csrf
    @if ($isEdit) @method('PUT') @endif

    <div class="form-grid">
        <div class="fg">
            <label for="nis">NIS</label>
            <input type="text" id="nis" name="nis" class="input" value="{{ old('nis', $siswa->nis ?? '') }}" placeholder="Contoh: 001011">
            @error('nis') <div class="err">{{ $message }}</div> @enderror
        </div>

        <div class="fg">
            <label for="nama">Nama Siswa</label>
            <input type="text" id="nama" name="nama" class="input" value="{{ old('nama', $siswa->nama ?? '') }}" placeholder="Nama lengkap">
            @error('nama') <div class="err">{{ $message }}</div> @enderror
        </div>

        <div class="fg">
            <label for="kelas_id">Kelas</label>
            <select id="kelas_id" name="kelas_id" class="select">
                <option value="">-- Pilih kelas --</option>
                @foreach ($daftarKelas as $k)
                    <option value="{{ $k->id }}" @selected(old('kelas_id', $siswa->kelas_id ?? '') == $k->id)>{{ $k->nama_kelas }}</option>
                @endforeach
            </select>
            @error('kelas_id') <div class="err">{{ $message }}</div> @enderror
        </div>

        <div class="fg">
            <label for="foto">Foto Siswa (opsional, maks. 2 MB)</label>
            <img id="preview" class="preview" alt="Preview foto"
                 src="{{ $isEdit && $siswa->foto ? asset('storage/' . $siswa->foto) : 'data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%22110%22 height=%22110%22><rect width=%22110%22 height=%22110%22 fill=%22%23f8fafc%22/><text x=%2255%22 y=%2262%22 font-size=%2212%22 fill=%22%2394a3b8%22 text-anchor=%22middle%22>Belum ada foto</text></svg>' }}">
            <input type="file" id="foto" name="foto" accept="image/png,image/jpeg,image/webp" class="input" onchange="previewFoto(this)">
            @error('foto') <div class="err">{{ $message }}</div> @enderror
        </div>
    </div>

    <div style="margin-top:24px;display:flex;gap:10px">
        <button type="submit" class="btn">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Siswa' }}</button>
        <a href="{{ route('siswa.index') }}" class="btn btn-ghost">Batal</a>
    </div>
</form>

<script>
    function previewFoto(input){
        if (input.files && input.files[0]) {
            document.getElementById('preview').src = URL.createObjectURL(input.files[0]);
        }
    }
</script>