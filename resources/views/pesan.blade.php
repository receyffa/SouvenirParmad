
@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>Form Pesanan Souvenir</h3>

    <form>
        <div class="mb-3">
            <label class="form-label">Nama Penerima</label>
            <input type="text" name="nama" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Provinsi</label>
            <select id="provinsi" name="provinsi" class="form-select">
                <option value="">Pilih Provinsi</option>

                @foreach ($provinsi as $p)
                    <option value="{{ $p['id'] }}">
                        {{ $p['name'] }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Kota / Kabupaten</label>
            <select id="kota" name="kota" class="form-select">
                <option value="">Pilih Kota</option>
            </select>
        </div>
    </form>
</div>

<script>
document.getElementById('provinsi').addEventListener('change', async function () {
    const kota = document.getElementById('kota');

    if (!this.value) {
        kota.innerHTML = '<option value="">Pilih Kota</option>';
        return;
    }

    kota.innerHTML = '<option value="">Memuat...</option>';

    const res = await fetch('/pesan/kota/' + this.value);
    const data = await res.json();

    kota.innerHTML = '<option value="">Pilih Kota</option>';

    data.forEach(k => {
        kota.innerHTML += `<option value="${k.id}">${k.name}</option>`;
    });
});
</script>
@endsection
