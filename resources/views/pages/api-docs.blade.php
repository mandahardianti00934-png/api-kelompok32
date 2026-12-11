@extends('layouts.master')

@section('title', 'Studio Base64 & Dokumentasi REST API PWI 2 — PMI Forensic Clock AR')

@section('content')
<div class="mb-4">
    <h1 class="h3 fw-bold mb-1">Studio Base64 (Gambar ↔ Text) &amp; REST API PWI 2</h1>
    <p class="text-secondary small mb-0">
        Uji langsung konversi <strong>gambar menjadi teks Base64</strong> lewat endpoint server PHP <code>POST /api/base64/encode</code> dan tes seluruh endpoint REST API CRUD Kelompok 32.
    </p>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>1. Encode Gambar → Teks Base64 (Live Server API)</span>
                <span class="badge text-bg-primary font-mono">POST /api/base64/encode</span>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label small text-secondary">Pilih file gambar (JPG / PNG / WEBP / GIF, maks 2 MB)</label>
                    <input type="file" id="studio-file" accept="image/*" class="form-control form-control-sm">
                </div>
                <button type="button" id="btn-encode-api" class="btn btn-primary btn-sm mb-3">
                    Konversi via API PHP (Base64)
                </button>
                <div id="encode-status" class="small font-mono text-secondary mb-2">Menunggu file gambar...</div>
                <div class="text-center mb-3">
                    <img id="encode-preview" src="" alt="Preview" class="b64-preview-box d-none">
                </div>
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <label class="form-label small text-secondary mb-0">Output Teks Base64 (Siap simpan ke MySQL / JSON)</label>
                    <button type="button" class="btn btn-outline-info btn-sm py-0 px-2" onclick="copyTextFromElement('encode-output', this)">Salin</button>
                </div>
                <textarea id="encode-output" rows="6" class="form-control b64-code-area" readonly placeholder="data:image/png;base64,..."></textarea>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>2. Decode &amp; Validasi Teks Base64 → Gambar</span>
                <span class="badge text-bg-info font-mono">POST /api/base64/inspect</span>
            </div>
            <div class="card-body">
                <div class="mb-2">
                    <label class="form-label small text-secondary">Tempel teks Base64 (Data URI atau raw Base64)</label>
                    <textarea id="decode-input" rows="5" class="form-control b64-code-area" placeholder="Tempel string Base64 di sini..."></textarea>
                </div>
                <button type="button" id="btn-decode-api" class="btn btn-outline-info btn-sm mb-3">
                    Validasi &amp; Render Gambar via API
                </button>
                <div id="decode-status" class="small font-mono text-secondary mb-2">Siap memvalidasi teks Base64...</div>
                <div class="text-center">
                    <img id="decode-preview" src="" alt="Decoded Preview" class="b64-preview-box d-none">
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Daftar Endpoint REST API CRUD (JSON + Validasi HTTP 200/201/404/422)</span>
        <span class="badge text-bg-success font-mono">CORS Enabled</span>
    </div>
    <div class="card-body">
        <div class="table-responsive mb-3">
            <table class="table table-hover align-middle small mb-0">
                <thead>
                    <tr class="text-secondary">
                        <th>Method</th>
                        <th>Endpoint</th>
                        <th>Fungsi &amp; Relasi</th>
                        <th class="text-end">Uji Langsung</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><span class="badge text-bg-success font-mono">GET</span></td>
                        <td class="font-mono">/api/test</td>
                        <td>Health check REST API PWI 2 Kelompok 32</td>
                        <td class="text-end"><button class="btn btn-outline-info btn-sm py-0" onclick="testEndpoint('/api/test')">Tes</button></td>
                    </tr>
                    <tr>
                        <td><span class="badge text-bg-success font-mono">GET / POST / PUT / DELETE</span></td>
                        <td class="font-mono">/api/cases &amp; /api/cases/{id}</td>
                        <td>CRUD Kasus Forensik AR + Relasi Kategori &amp; Log + Gambar Base64</td>
                        <td class="text-end"><button class="btn btn-outline-info btn-sm py-0" onclick="testEndpoint('/api/cases')">Tes GET</button></td>
                    </tr>
                    <tr>
                        <td><span class="badge text-bg-success font-mono">GET / POST / PUT / DELETE</span></td>
                        <td class="font-mono">/api/autopsy-logs &amp; /api/autopsy-logs/{id}</td>
                        <td>CRUD Log Inspeksi AR (dipanggil live oleh Unity APK, Mobile Web &amp; Dashboard)</td>
                        <td class="text-end"><button class="btn btn-outline-info btn-sm py-0" onclick="testEndpoint('/api/autopsy-logs')">Tes GET</button></td>
                    </tr>
                    <tr>
                        <td><span class="badge text-bg-success font-mono">GET / POST / PUT / DELETE</span></td>
                        <td class="font-mono">/api/products &amp; /api/products/{id}</td>
                        <td>CRUD Produk + Relasi Kategori + Gambar Base64</td>
                        <td class="text-end"><button class="btn btn-outline-info btn-sm py-0" onclick="testEndpoint('/api/products')">Tes GET</button></td>
                    </tr>
                    <tr>
                        <td><span class="badge text-bg-success font-mono">GET / POST / PUT / DELETE</span></td>
                        <td class="font-mono">/api/categories &amp; /api/categories/{id}</td>
                        <td>CRUD Kategori + count relasi produk &amp; kasus forensik</td>
                        <td class="text-end"><button class="btn btn-outline-info btn-sm py-0" onclick="testEndpoint('/api/categories')">Tes GET</button></td>
                    </tr>
                    <tr>
                        <td><span class="badge text-bg-primary font-mono">POST</span></td>
                        <td class="font-mono">/api/base64/encode &amp; /api/base64/inspect</td>
                        <td>Konversi file gambar menjadi teks Base64 &amp; validasi balik Base64</td>
                        <td class="text-end"><span class="text-secondary">Gunakan Studio di atas</span></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <label class="form-label small text-secondary">Response JSON Live:</label>
        <pre id="api-json-viewer" class="p-3 rounded-3 b64-code-area mb-0" style="max-height:320px;overflow:auto;">Klik salah satu tombol "Tes" di atas untuk melihat respons JSON langsung dari server VPS...</pre>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const apiBase = @json(url('/'));

    document.getElementById('btn-encode-api').addEventListener('click', async () => {
        const fileInput = document.getElementById('studio-file');
        const statusEl = document.getElementById('encode-status');
        const outEl = document.getElementById('encode-output');
        const prevEl = document.getElementById('encode-preview');

        if (!fileInput.files || !fileInput.files[0]) {
            statusEl.textContent = 'Pilih file gambar terlebih dahulu.';
            return;
        }

        const fd = new FormData();
        fd.append('image', fileInput.files[0]);
        statusEl.textContent = 'Mengirim gambar ke POST /api/base64/encode...';

        try {
            const res = await fetch(apiBase + '/api/base64/encode', { method: 'POST', body: fd });
            const json = await res.json();
            if (!res.ok || !json.success) {
                statusEl.textContent = 'Gagal: ' + (json.message || res.status);
                return;
            }
            outEl.value = json.data.image_base64;
            document.getElementById('decode-input').value = json.data.image_base64;
            prevEl.src = json.data.image_base64;
            prevEl.classList.remove('d-none');
            statusEl.textContent = `Sukses! ${json.data.mime_type} • ${json.data.approx_kb} KB • ${json.data.text_length.toLocaleString('id-ID')} karakter Base64`;
        } catch (err) {
            statusEl.textContent = 'Error jaringan: ' + err.message;
        }
    });

    document.getElementById('btn-decode-api').addEventListener('click', async () => {
        const inputVal = document.getElementById('decode-input').value.trim();
        const statusEl = document.getElementById('decode-status');
        const prevEl = document.getElementById('decode-preview');

        if (!inputVal) {
            statusEl.textContent = 'Tempel teks Base64 terlebih dahulu.';
            return;
        }

        statusEl.textContent = 'Memvalidasi via POST /api/base64/inspect...';
        try {
            const res = await fetch(apiBase + '/api/base64/inspect', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify({ image_base64: inputVal })
            });
            const json = await res.json();
            if (!res.ok || !json.success) {
                statusEl.textContent = 'Tidak valid: ' + (json.message || res.status);
                prevEl.classList.add('d-none');
                return;
            }
            prevEl.src = json.data.image_base64;
            prevEl.classList.remove('d-none');
            statusEl.textContent = `Valid! ${json.data.mime_type} • ${json.data.approx_kb} KB • ${json.data.text_length.toLocaleString('id-ID')} karakter`;
        } catch (err) {
            statusEl.textContent = 'Error jaringan: ' + err.message;
        }
    });

    async function testEndpoint(path) {
        const viewer = document.getElementById('api-json-viewer');
        viewer.textContent = 'Memuat GET ' + path + ' ...';
        try {
            const res = await fetch(apiBase + path, { headers: { 'Accept': 'application/json' } });
            const json = await res.json();
            const safeClone = JSON.parse(JSON.stringify(json), (key, val) => {
                if ((key === 'image_base64' || key === 'evidence_base64') && typeof val === 'string' && val.length > 96) {
                    return val.slice(0, 96) + `... [${val.length} chars]`;
                }
                return val;
            });
            viewer.textContent = `HTTP ${res.status}\n` + JSON.stringify(safeClone, null, 2);
        } catch (err) {
            viewer.textContent = 'Error: ' + err.message;
        }
    }
</script>
@endpush
