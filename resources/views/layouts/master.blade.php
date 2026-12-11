<!doctype html>
<html lang="id" data-bs-theme="dark">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'PMI Forensic Clock AR — Portal Web & REST API PWI 2')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --bg-canvas: #070d19;
            --bg-surface: #0f172a;
            --bg-elevated: #16223a;
            --border-subtle: rgba(148, 163, 184, 0.16);
            --accent-blue: #0a84ff;
            --accent-blue-hover: #2f97ff;
            --accent-emerald: #10b981;
            --accent-amber: #f59e0b;
            --text-primary: #f8fafc;
            --text-muted: #94a3b8;
        }

        body {
            background: radial-gradient(circle at top right, rgba(10, 132, 255, 0.12), transparent 36%), var(--bg-canvas);
            color: var(--text-primary);
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        main.page-shell {
            flex: 1 0 auto;
        }

        .font-mono, code, pre {
            font-family: 'JetBrains Mono', ui-monospace, SFMono-Regular, monospace;
        }

        .pmi-navbar {
            background: rgba(7, 13, 25, 0.88);
            backdrop-filter: blur(14px);
            border-bottom: 1px solid var(--border-subtle);
        }

        .pmi-navbar .nav-link {
            color: #cbd5e1;
            font-weight: 500;
            font-size: 0.9rem;
            padding: 0.5rem 0.8rem;
            border-radius: 0.5rem;
            transition: background-color 0.18s ease, color 0.18s ease;
        }

        .pmi-navbar .nav-link:hover,
        .pmi-navbar .nav-link.active {
            color: #ffffff;
            background: rgba(10, 132, 255, 0.16);
        }

        .card {
            background: var(--bg-surface);
            border: 1px solid var(--border-subtle);
            border-radius: 0.9rem;
            box-shadow: 0 12px 32px rgba(2, 6, 23, 0.35);
        }

        .card-header {
            background: rgba(255, 255, 255, 0.02);
            border-bottom: 1px solid var(--border-subtle);
            font-weight: 600;
        }

        .table {
            --bs-table-bg: transparent;
            --bs-table-striped-bg: rgba(148, 163, 184, 0.04);
            --bs-table-hover-bg: rgba(10, 132, 255, 0.08);
            --bs-table-border-color: var(--border-subtle);
            color: var(--text-primary);
        }

        .form-control,
        .form-select {
            background-color: #0b1324;
            border-color: var(--border-subtle);
            color: var(--text-primary);
        }

        .form-control:focus,
        .form-select:focus {
            background-color: #0d172c;
            border-color: var(--accent-blue);
            box-shadow: 0 0 0 0.2rem rgba(10, 132, 255, 0.22);
            color: var(--text-primary);
        }

        .btn-primary {
            background-color: var(--accent-blue);
            border-color: var(--accent-blue);
            font-weight: 600;
        }

        .btn-primary:hover {
            background-color: var(--accent-blue-hover);
            border-color: var(--accent-blue-hover);
        }

        .stat-card {
            background: linear-gradient(180deg, rgba(22, 34, 58, 0.85), rgba(15, 23, 42, 0.95));
            border: 1px solid var(--border-subtle);
            border-radius: 0.9rem;
            padding: 1.15rem 1.25rem;
        }

        .stat-value {
            font-size: 1.75rem;
            font-weight: 800;
            letter-spacing: -0.02em;
        }

        .b64-thumb {
            width: 56px;
            height: 56px;
            object-fit: cover;
            border-radius: 0.55rem;
            border: 1px solid var(--border-subtle);
            background: #060b14;
        }

        .b64-preview-box {
            max-height: 220px;
            max-width: 100%;
            object-fit: contain;
            border-radius: 0.7rem;
            border: 1px solid var(--border-subtle);
            background: #060b14;
        }

        .b64-code-area {
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.76rem;
            word-break: break-all;
            background: #060b14;
            border: 1px solid var(--border-subtle);
            color: #93c5fd;
        }

        .badge-slot {
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.72rem;
            letter-spacing: 0.04em;
        }
    </style>
    @stack('styles')
</head>

<body>
    @include('layouts.navbar')

    <main class="page-shell py-4">
        <div class="container">
            @yield('content')
        </div>
    </main>

    @include('layouts.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function bindBase64FilePreview(fileInputId, previewImgId, textareaId, metaLabelId) {
            const fileInput = document.getElementById(fileInputId);
            const previewImg = document.getElementById(previewImgId);
            const textarea = document.getElementById(textareaId);
            const metaLabel = document.getElementById(metaLabelId);

            if (!fileInput) return;

            fileInput.addEventListener('change', function () {
                const file = this.files && this.files[0];
                if (!file) return;

                if (file.size > 2 * 1024 * 1024) {
                    alert('Ukuran file maksimal 2 MB agar optimal untuk Base64.');
                    this.value = '';
                    return;
                }

                const reader = new FileReader();
                reader.onload = function (e) {
                    const dataUrl = e.target.result;
                    if (previewImg) {
                        previewImg.src = dataUrl;
                        previewImg.classList.remove('d-none');
                    }
                    if (textarea) {
                        textarea.value = dataUrl;
                    }
                    if (metaLabel) {
                        const kb = (file.size / 1024).toFixed(1);
                        metaLabel.textContent = `${file.name} (${kb} KB) → ${dataUrl.length.toLocaleString('id-ID')} karakter Base64`;
                    }
                };
                reader.readAsDataURL(file);
            });
        }

        function copyTextFromElement(elId, btn) {
            const el = document.getElementById(elId);
            if (!el) return;
            const text = el.value !== undefined ? el.value : el.textContent;
            navigator.clipboard.writeText(text).then(() => {
                if (!btn) return;
                const prev = btn.textContent;
                btn.textContent = 'Tersalin!';
                setTimeout(() => { btn.textContent = prev; }, 1600);
            });
        }
    </script>
    @stack('scripts')
</body>

</html>
