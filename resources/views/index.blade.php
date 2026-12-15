<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deteksi Anomali Stok</title>

    @if($results !== null)
    <script>
        (function () {
            var nav = performance.getEntriesByType && performance.getEntriesByType('navigation')[0];
            if (nav && nav.type === 'reload') {
                window.location.replace('{{ route('stok.index') }}');
            }
        })();
    </script>
    @endif

    <style>
        *,::before,::after{box-sizing:border-box;border:0 solid #e2e8f0}
        body{margin:0;font-family:ui-sans-serif,system-ui,-apple-system,Segoe UI,Roboto,Helvetica,Arial,sans-serif;line-height:1.5}
        h1,h5,p,ul{margin:0;padding:0}
        a{color:inherit;text-decoration:none}
        button,input,select{font-family:inherit;font-size:100%;margin:0}
        table{border-collapse:collapse}
        .hidden{display:none!important}
        .flex{display:flex}
        .inline-flex{display:inline-flex}
        .inline-block{display:inline-block}
        .block{display:block}
        .grid{display:grid}
        .flex-col{flex-direction:column}
        .flex-wrap{flex-wrap:wrap}
        .flex-1{flex:1 1 0%}
        .shrink-0{flex-shrink:0}
        .items-center{align-items:center}
        .items-stretch{align-items:stretch}
        .justify-between{justify-content:space-between}
        .justify-center{justify-content:center}
        .justify-end{justify-content:flex-end}
        .gap-1{gap:.25rem}
        .gap-1\.5{gap:.375rem}
        .gap-2{gap:.5rem}
        .gap-3{gap:.75rem}
        .gap-4{gap:1rem}
        .space-y-1>:not([hidden])~:not([hidden]){margin-top:.25rem}
        .space-y-3>:not([hidden])~:not([hidden]){margin-top:.75rem}
        .space-y-5>:not([hidden])~:not([hidden]){margin-top:1.25rem}
        .grid-cols-1{grid-template-columns:repeat(1,minmax(0,1fr))}
        .grid-cols-2{grid-template-columns:repeat(2,minmax(0,1fr))}
        .w-full{width:100%}
        .min-w-full{min-width:100%}
        .max-w-5xl{max-width:64rem}
        .min-h-screen{min-height:100vh}
        .max-h-\[85vh\]{max-height:85vh}
        .fixed{position:fixed}
        .inset-0{inset:0}
        .z-50{z-index:50}
        .overflow-hidden{overflow:hidden}
        .overflow-x-auto{overflow-x:auto}
        .overflow-y-auto{overflow-y:auto}
        .truncate{overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
        .whitespace-nowrap{white-space:nowrap}
        .p-2\.5{padding:.625rem}
        .p-4{padding:1rem}
        .p-5{padding:1.25rem}
        .p-6{padding:1.5rem}
        .px-1\.5{padding-left:.375rem;padding-right:.375rem}
        .px-2{padding-left:.5rem;padding-right:.5rem}
        .px-2\.5{padding-left:.625rem;padding-right:.625rem}
        .px-3{padding-left:.75rem;padding-right:.75rem}
        .px-4{padding-left:1rem;padding-right:1rem}
        .px-5{padding-left:1.25rem;padding-right:1.25rem}
        .px-6{padding-left:1.5rem;padding-right:1.5rem}
        .py-0\.5{padding-top:.125rem;padding-bottom:.125rem}
        .py-1{padding-top:.25rem;padding-bottom:.25rem}
        .py-1\.5{padding-top:.375rem;padding-bottom:.375rem}
        .py-2{padding-top:.5rem;padding-bottom:.5rem}
        .py-2\.5{padding-top:.625rem;padding-bottom:.625rem}
        .py-3{padding-top:.75rem;padding-bottom:.75rem}
        .py-3\.5{padding-top:.875rem;padding-bottom:.875rem}
        .py-6{padding-top:1.5rem;padding-bottom:1.5rem}
        .py-8{padding-top:2rem;padding-bottom:2rem}
        .pt-2{padding-top:.5rem}
        .mt-1{margin-top:.25rem}
        .mt-6{margin-top:1.5rem}
        .mb-0{margin-bottom:0}
        .mb-1\.5{margin-bottom:.375rem}
        .mb-3{margin-bottom:.75rem}
        .mb-6{margin-bottom:1.5rem}
        .mr-1{margin-right:.25rem}
        .mr-2{margin-right:.5rem}
        .rounded{border-radius:.25rem}
        .rounded-lg{border-radius:.5rem}
        .rounded-xl{border-radius:.75rem}
        .rounded-full{border-radius:9999px}
        .border{border-width:1px}
        .border-2{border-width:2px}
        .border-b{border-bottom-width:1px}
        .border-dashed{border-style:dashed}
        .divide-y>:not([hidden])~:not([hidden]){border-top-width:1px;border-color:#e2e8f0}
        .border-slate-200{border-color:#e2e8f0}
        .border-slate-300{border-color:#cbd5e1}
        .border-blue-200{border-color:#bfdbfe}
        .border-blue-500{border-color:#3b82f6}
        .border-blue-600{border-color:#2563eb}
        .border-red-200{border-color:#fecaca}
        .border-red-300{border-color:#fca5a5}
        .border-emerald-100{border-color:#d1fae5}
        .border-emerald-200{border-color:#a7f3d0}
        .border-emerald-300{border-color:#6ee7b7}
        .border-amber-200{border-color:#fde68a}
        .border-amber-300{border-color:#fcd34d}
        .bg-white{background-color:#fff}
        .bg-slate-50{background-color:#f8fafc}
        .bg-slate-100{background-color:#f1f5f9}
        .bg-slate-900\/50{background-color:rgba(15,23,42,.5)}
        .bg-blue-50{background-color:#eff6ff}
        .bg-blue-50\/50{background-color:rgba(239,246,255,.5)}
        .bg-blue-600{background-color:#2563eb}
        .bg-emerald-50{background-color:#ecfdf5}
        .bg-emerald-100{background-color:#d1fae5}
        .bg-emerald-600{background-color:#059669}
        .bg-red-50{background-color:#fef2f2}
        .bg-red-100{background-color:#fee2e2}
        .bg-red-600{background-color:#dc2626}
        .bg-amber-50{background-color:#fffbeb}
        .bg-amber-100{background-color:#fef3c7}
        .text-white{color:#fff}
        .text-slate-400{color:#94a3b8}
        .text-slate-500{color:#64748b}
        .text-slate-600{color:#475569}
        .text-slate-700{color:#334155}
        .text-slate-800{color:#1e293b}
        .text-slate-900{color:#0f172a}
        .text-blue-600{color:#2563eb}
        .text-blue-700{color:#1d4ed8}
        .text-emerald-600{color:#059669}
        .text-emerald-700{color:#047857}
        .text-emerald-800{color:#065f46}
        .text-red-600{color:#dc2626}
        .text-red-700{color:#b91c1c}
        .text-amber-700{color:#b45309}
        .text-amber-800{color:#92400e}
        .text-left{text-align:left}
        .text-center{text-align:center}
        .text-right{text-align:right}
        .text-\[11px\]{font-size:11px;line-height:1rem}
        .text-xs{font-size:.75rem;line-height:1rem}
        .text-sm{font-size:.875rem;line-height:1.25rem}
        .text-base{font-size:1rem;line-height:1.5rem}
        .text-xl{font-size:1.25rem;line-height:1.75rem}
        .text-2xl{font-size:1.5rem;line-height:2rem}
        .font-normal{font-weight:400}
        .font-medium{font-weight:500}
        .font-semibold{font-weight:600}
        .font-bold{font-weight:700}
        .font-mono{font-family:ui-monospace,SFMono-Regular,Menlo,Monaco,Consolas,monospace}
        .uppercase{text-transform:uppercase}
        .leading-none{line-height:1}
        .tabular-nums{font-variant-numeric:tabular-nums}
        .list-disc{list-style-type:disc}
        .list-inside{list-style-position:inside}
        .shadow-sm{box-shadow:0 1px 2px 0 rgba(0,0,0,.05)}
        .shadow-xl{box-shadow:0 20px 25px -5px rgba(0,0,0,.1),0 8px 10px -6px rgba(0,0,0,.1)}
        .cursor-pointer{cursor:pointer}
        .transition{transition-property:color,background-color,border-color;transition-duration:.15s}
        .hover\:border-blue-500:hover{border-color:#3b82f6}
        .hover\:bg-blue-50:hover{background-color:#eff6ff}
        .hover\:bg-blue-50\/50:hover{background-color:rgba(239,246,255,.5)}
        .hover\:bg-blue-700:hover{background-color:#1d4ed8}
        .hover\:bg-emerald-700:hover{background-color:#047857}
        .hover\:bg-red-50:hover{background-color:#fef2f2}
        .hover\:bg-slate-50:hover{background-color:#f8fafc}
        .hover\:bg-slate-100:hover{background-color:#f1f5f9}
        .hover\:text-slate-600:hover{color:#475569}
        .focus\:outline-none:focus{outline:none}
        .focus\:ring-2:focus{box-shadow:0 0 0 2px #3b82f6}
        .odd\:bg-white:nth-child(odd){background-color:#fff}
        .even\:bg-slate-50:nth-child(even){background-color:#f8fafc}

        @media(min-width:640px){
            .sm\:flex-row{flex-direction:row}
            .sm\:items-center{align-items:center}
            .sm\:grid-cols-2{grid-template-columns:repeat(2,minmax(0,1fr))}
            .sm\:grid-cols-5{grid-template-columns:repeat(5,minmax(0,1fr))}
            .sm\:grid-cols-6{grid-template-columns:repeat(6,minmax(0,1fr))}
        }
        @media(min-width:768px){
            .md\:grid-cols-4{grid-template-columns:repeat(4,minmax(0,1fr))}
        }
        @media(min-width:1024px){
            .lg\:grid-cols-4{grid-template-columns:repeat(4,minmax(0,1fr))}
        }
    </style>
</head>

<body class="bg-slate-50 text-slate-800 min-h-screen">

@if ($errors->any())
    <div style="
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fca5a5;
        padding: 14px 18px;
        border-radius: 10px;
        margin: 15px 0;
        font-weight: 600;
    ">
        <strong>Gagal Memproses Laporan!</strong>
        <ul style="margin: 8px 0 0 20px;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="w-full min-h-screen flex flex-col px-6 py-6">

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-blue-600">Deteksi Anomali Stok</h1>
    </div>

    @if(!empty($statusMsg))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl p-4 shadow-sm mb-6">
            <div class="flex items-center font-semibold mb-3">
                <span>{{ $statusMsg }}</span>
            </div>

            @if(!empty($summary))
                <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                    @foreach($summary as $item)
                        <div class="bg-white rounded-lg border border-emerald-100 px-3 py-2">
                            <div class="text-xs text-slate-500">{{ $item['label'] }}</div>
                            <div class="font-bold text-slate-900">
                                {{ number_format($item['items']) }}
                                <span class="font-normal text-xs text-slate-500">item</span>
                            </div>
                            <div class="text-[11px] text-slate-400">
                                {{ number_format($item['rows']) }} baris • {{ $item['method'] }}
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 shadow-sm mb-6">
            <ul class="list-disc list-inside text-sm space-y-1">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FORM UPLOAD 4 FILE --}}
<form id="uploadForm"
      action="{{ route('analisis') }}"
      method="POST"
      enctype="multipart/form-data"
      novalidate
      class="{{ $results === null ? 'flex-1' : 'mb-6' }} flex flex-col bg-white rounded-xl shadow-sm border border-slate-200 p-6">

        @csrf

    <div id="uploadError"
     class="hidden bg-red-50 border border-red-200 text-red-700 rounded-lg p-4 mb-4 text-sm">
    <strong>File laporan belum lengkap!</strong>
    <p class="mt-1">Silakan pilih semua laporan berikut:</p>
    <ul id="missingFiles" class="list-disc list-inside mt-1"></ul>
</div>

        @php
            $files = [
                ['name' => 'ks_ini',    'label' => '1. Laporan Koreksi Stok Bulan Ini',  'required' => true],
                ['name' => 'pembelian', 'label' => '2. Laporan Pembelian Bulan Ini',     'required' => true],
                ['name' => 'penjualan', 'label' => '3. Laporan Penjualan Bulan Ini',     'required' => true],
                ['name' => 'ks_lalu',   'label' => '4. Laporan Koreksi Stok Bulan Lalu', 'required' => true],
            ];
        @endphp

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

            @foreach($files as $f)
            <div>
                <label for="{{ $f['name'] }}" class="block text-sm font-semibold text-slate-700 mb-1.5">
                    {{ $f['label'] }}
                </label>

                <div class="drop-area border-2 border-dashed border-slate-300 rounded-lg p-4 text-center cursor-pointer transition bg-slate-50 hover:border-blue-500 hover:bg-blue-50/50"
                     data-input="{{ $f['name'] }}">

                   <input type="file"
                        id="{{ $f['name'] }}"
                        name="{{ $f['name'] }}"
                        class="hidden file-input"
                        accept=".xls,.xlsx,.csv">

                    <div class="drop-prompt text-sm text-slate-500">
                        <span class="text-blue-600 font-semibold">Klik pilih file</span>
                        atau tarik &amp; lepas file ke sini

                        <div class="text-xs text-slate-400 mt-1">
                            Format: .xls, .xlsx, .csv
                        </div>
                    </div>

                    <div class="file-preview hidden text-left bg-white border border-slate-200 rounded-lg p-2.5 mt-1">
                        <div class="flex justify-between items-center gap-2">
                            <span class="file-name font-semibold text-xs text-slate-800 truncate"></span>

                            <div class="flex gap-1.5 shrink-0">
                                <button type="button"
                                        class="btn-preview inline-flex items-center text-xs font-medium text-blue-600 border border-blue-200 hover:bg-blue-50 rounded px-2 py-0.5 transition">
                                    Preview
                                </button>

                                <button type="button"
                                        class="btn-hapus text-xs font-medium text-red-600 border border-red-200 hover:bg-red-50 rounded px-2 py-0.5 transition">
                                    Hapus
                                </button>
                            </div>
                        </div>

                        <div class="file-meta text-xs text-slate-400 mt-1"></div>
                    </div>
                </div>

                <div class="text-red-600 text-xs mt-1 hidden file-error"></div>
            </div>
            @endforeach

        </div>

        <div class="mt-6 flex justify-end">
            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-medium text-sm px-5 py-2.5 rounded-lg shadow-sm transition cursor-pointer">
                Proses Deteksi Anomali
            </button>
        </div>
    </form>


    {{-- HASIL ANALISIS --}}
    @if($results !== null)

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 space-y-5">

        {{-- KARTU STATISTIK --}}
        @if(!empty($stats))

        <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">

            <div class="rounded-lg border border-slate-200 bg-slate-50 px-4 py-3">
                <div class="text-xs text-slate-500">Total Kode Barang</div>
                <div class="text-xl font-bold text-slate-900">
                    {{ number_format($stats['total'] ?? 0) }}
                </div>
            </div>

            <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3">
                <div class="text-xs text-emerald-700">Status Normal</div>
                <div class="text-xl font-bold text-emerald-700">
                    {{ number_format($stats['normal'] ?? 0) }}
                </div>
                <div class="text-[11px] text-emerald-600">Selisih = 0</div>
            </div>

            <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3">
                <div class="text-xs text-red-700">Stok Kurang</div>
                <div class="text-xl font-bold text-red-700">
                    {{ number_format($stats['stok_kurang'] ?? 0) }}
                </div>
                <div class="text-[11px] text-red-600">Selisih positif</div>
            </div>

            <div class="rounded-lg border border-amber-200 bg-amber-50 px-4 py-3">
                <div class="text-xs text-amber-800">Stok Lebih</div>
                <div class="text-xl font-bold text-amber-800">
                    {{ number_format($stats['stok_lebih'] ?? 0) }}
                </div>
                <div class="text-[11px] text-amber-800">Selisih negatif</div>
            </div>

            <div class="rounded-lg border border-blue-200 bg-blue-50 px-4 py-3">
                <div class="text-xs text-blue-700">Waktu Analisis di RAM</div>

                <div class="text-xl font-bold text-blue-700">
                    {{ isset($stats['ram_sec']) ? number_format($stats['ram_sec'], 4, ',', '.') . ' dtk' : (($stats['duration_ms'] ?? 0) . ' ms') }}
                </div>

                @if(isset($stats['duration_sec']))
                    <div class="text-[11px] text-blue-600">
                        Total + Baca File:
                        {{ number_format($stats['duration_sec'], 4, ',', '.') }} detik
                    </div>
                @endif
            </div>

        </div>
        @endif


        {{-- PENCARIAN DAN FILTER --}}
        <form method="GET"
              action="{{ route('stok.index') }}"
              class="bg-slate-50 border border-slate-200 rounded-lg p-4 space-y-3">

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <label for="cekKodeInput" class="text-sm font-semibold text-slate-800">
                    Cek Kode Barang / Filter Hasil
                </label>

                <div class="text-xs text-slate-500">
                    Rumus:
                    <span class="font-semibold text-slate-700">
                        Stok Seharusnya = FISIK KS Bulan Lalu + Total Pembelian − Total Penjualan
                    </span>
                    &bull;
                    <span class="font-semibold text-slate-700">
                        Selisih = Stok Seharusnya − FISIK KS Bulan Ini
                    </span>.
                </div>
            </div>

            <div class="flex flex-col sm:flex-row gap-2">

                <input id="cekKodeInput"
                       type="text"
                       name="q"
                       value="{{ $search ?? '' }}"
                       placeholder="Masukkan kode barang atau nama barang..."
                       class="flex-1 bg-white border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">

                <select name="status"
                        class="bg-white border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">

                    <option value="all" {{ ($statusFilter ?? 'all') === 'all' ? 'selected' : '' }}>
                        Semua Status
                    </option>

                    <option value="Normal" {{ ($statusFilter ?? '') === 'Normal' ? 'selected' : '' }}>
                        Normal
                    </option>

                    <option value="Stok Kurang" {{ ($statusFilter ?? '') === 'Stok Kurang' ? 'selected' : '' }}>
                        Stok Kurang
                    </option>

                    <option value="Stok Lebih" {{ ($statusFilter ?? '') === 'Stok Lebih' ? 'selected' : '' }}>
                        Stok Lebih
                    </option>

                </select>

                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg cursor-pointer transition">
                    Cek / Filter
                </button>

                @if(($search ?? '') !== '' || ($statusFilter ?? 'all') !== 'all')
                    <a href="{{ route('stok.index', ['page' => 1]) }}"
                       class="inline-flex items-center justify-center bg-white hover:bg-slate-100 border border-slate-300 text-slate-700 text-sm font-medium px-3 py-2 rounded-lg transition">
                        Reset
                    </a>
                @endif

            </div>
        </form>

        {{-- TOMBOL EXPORT CSV --}}
        <div class="flex justify-end">
            <a href="{{ route('stok.export', [
                'q' => $search ?? '',
                'status' => $statusFilter ?? 'all'
            ]) }}"
               class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold px-5 py-2.5 rounded-lg shadow-sm transition">

                <svg xmlns="http://www.w3.org/2000/svg"
                     width="18"
                     height="18"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2"
                     stroke-linecap="round"
                     stroke-linejoin="round">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                    <polyline points="7 10 12 15 17 10"/>
                    <line x1="12" y1="15" x2="12" y2="3"/>
                </svg>

                Export CSV
            </a>
        </div>


        {{-- DETAIL PENCARIAN BARANG --}}
        @if(($search ?? '') !== '')

            @if(!empty($checkedItem))

                @php
                    $isNormal = $checkedItem['status'] === 'Normal';
                    $isKurang = $checkedItem['status'] === 'Stok Kurang';
                    $isLebih = $checkedItem['status'] === 'Stok Lebih';
                @endphp

                <div class="rounded-xl border-2 p-4
                    {{ $isNormal ? 'border-emerald-300 bg-emerald-50' : ($isKurang ? 'border-red-300 bg-red-50' : 'border-amber-300 bg-amber-50') }}">

                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-3">

                        <div>
                            <div class="text-xs font-mono text-slate-500">
                                Kode Barang:
                                <span class="font-semibold text-slate-800">
                                    {{ $checkedItem['kode'] }}
                                </span>
                            </div>

                            <div class="text-base font-bold text-slate-900">
                                {{ $checkedItem['nama'] !== '' ? $checkedItem['nama'] : '-' }}
                            </div>
                        </div>

                        <div>
                            @if($isNormal)
                                <span class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-emerald-600 text-white">
                                    HASIL: NORMAL
                                </span>
                            @elseif($isKurang)
                                <span class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-red-600 text-white">
                                    HASIL: STOK KURANG
                                </span>
                            @else
                                <span class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">
                                    HASIL: STOK LEBIH
                                </span>
                            @endif
                        </div>

                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-6 gap-2 text-xs">

                        <div class="bg-white rounded-lg border border-slate-200 px-3 py-2">
                            <div class="text-slate-500">KS Bulan Lalu</div>
                            <div class="font-bold text-slate-900">
                                {{ rtrim(rtrim(number_format($checkedItem['ks_lalu'], 2, '.', ','), '0'), '.') }}
                            </div>
                        </div>

                        <div class="bg-white rounded-lg border border-slate-200 px-3 py-2">
                            <div class="text-slate-500">Pembelian Bulan Ini</div>
                            <div class="font-bold text-slate-900">
                                {{ rtrim(rtrim(number_format($checkedItem['pembelian'], 2, '.', ','), '0'), '.') }}
                            </div>
                        </div>

                        <div class="bg-white rounded-lg border border-slate-200 px-3 py-2">
                            <div class="text-slate-500">Penjualan Bulan Ini</div>
                            <div class="font-bold text-slate-900">
                                {{ rtrim(rtrim(number_format($checkedItem['penjualan'], 2, '.', ','), '0'), '.') }}
                            </div>
                        </div>

                        <div class="bg-white rounded-lg border border-slate-200 px-3 py-2">
                            <div class="text-slate-500">Stok Seharusnya</div>
                            <div class="font-bold text-blue-700">
                                {{ rtrim(rtrim(number_format($checkedItem['stok_seharusnya'], 2, '.', ','), '0'), '.') }}
                            </div>
                        </div>

                        <div class="bg-white rounded-lg border border-slate-200 px-3 py-2">
                            <div class="text-slate-500">Stok Bulan Ini</div>
                            <div class="font-bold text-slate-900">
                                {{ rtrim(rtrim(number_format($checkedItem['ks_ini'], 2, '.', ','), '0'), '.') }}
                            </div>
                        </div>

                        <div class="bg-white rounded-lg border border-slate-200 px-3 py-2">
                            <div class="text-slate-500">Selisih</div>
                            <div class="font-bold
                                {{ $isNormal ? 'text-emerald-600' : ($isKurang ? 'text-red-600' : 'text-amber-700') }}">
                                {{ rtrim(rtrim(number_format($checkedItem['selisih'], 2, '.', ','), '0'), '.') }}
                            </div>
                        </div>

                    </div>
                </div>

            @elseif($results->total() === 0)

                <div class="rounded-lg border border-amber-200 bg-amber-50 text-amber-800 px-4 py-3 text-sm">
                    Kode barang atau nama barang
                    <span class="font-semibold">"{{ $search }}"</span>
                    tidak ditemukan di dalam data laporan.
                </div>

            @endif
        @endif


        {{-- TABEL HASIL ANALISIS --}}
        <div class="overflow-x-auto border border-slate-200 rounded-lg">

            <table class="min-w-full text-sm text-left">

                <thead class="bg-slate-100 text-slate-700 text-xs uppercase">
                    <tr>
                        <th class="px-3 py-2.5 border-b border-slate-200">No</th>
                        <th class="px-3 py-2.5 border-b border-slate-200">Kode Barang</th>
                        <th class="px-3 py-2.5 border-b border-slate-200">Nama Barang</th>
                        <th class="px-3 py-2.5 border-b border-slate-200 text-right">KS Bulan Lalu</th>
                        <th class="px-3 py-2.5 border-b border-slate-200 text-right">Pembelian</th>
                        <th class="px-3 py-2.5 border-b border-slate-200 text-right">Penjualan</th>
                        <th class="px-3 py-2.5 border-b border-slate-200 text-right">Stok Seharusnya</th>
                        <th class="px-3 py-2.5 border-b border-slate-200 text-right">Stok Bulan Ini</th>
                        <th class="px-3 py-2.5 border-b border-slate-200 text-right">Selisih</th>
                        <th class="px-3 py-2.5 border-b border-slate-200 text-center">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-200">

                    @forelse($results as $idx => $row)

                        <tr class="hover:bg-slate-50">

                            <td class="px-3 py-2 text-slate-500">
                                {{ $results->firstItem() + $idx }}
                            </td>

                            <td class="px-3 py-2 font-mono text-xs text-slate-700">
                                {{ $row['kode'] }}
                            </td>

                            <td class="px-3 py-2 text-slate-800 font-medium">
                                {{ $row['nama'] !== '' ? $row['nama'] : '-' }}
                            </td>

                            <td class="px-3 py-2 text-right tabular-nums">
                                {{ rtrim(rtrim(number_format($row['ks_lalu'], 2, '.', ','), '0'), '.') }}
                            </td>

                            <td class="px-3 py-2 text-right tabular-nums">
                                {{ rtrim(rtrim(number_format($row['pembelian'], 2, '.', ','), '0'), '.') }}
                            </td>

                            <td class="px-3 py-2 text-right tabular-nums">
                                {{ rtrim(rtrim(number_format($row['penjualan'], 2, '.', ','), '0'), '.') }}
                            </td>

                            <td class="px-3 py-2 text-right tabular-nums font-medium">
                                {{ rtrim(rtrim(number_format($row['stok_seharusnya'], 2, '.', ','), '0'), '.') }}
                            </td>

                            <td class="px-3 py-2 text-right tabular-nums font-semibold text-slate-900">
                                {{ rtrim(rtrim(number_format($row['ks_ini'], 2, '.', ','), '0'), '.') }}
                            </td>

                            <td class="px-3 py-2 text-right tabular-nums font-semibold
                                {{ $row['status'] === 'Normal' ? 'text-emerald-600' : ($row['status'] === 'Stok Kurang' ? 'text-red-600' : 'text-amber-700') }}">
                                {{ rtrim(rtrim(number_format($row['selisih'], 2, '.', ','), '0'), '.') }}
                            </td>

                            <td class="px-3 py-2 text-center">

                                @if($row['status'] === 'Normal')

                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">
                                        Normal
                                    </span>

                                @elseif($row['status'] === 'Stok Kurang')

                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                        Stok Kurang
                                    </span>

                                @else

                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                                        Stok Lebih
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="10" class="px-4 py-8 text-center text-slate-500">
                                Tidak ada data yang cocok dengan filter.
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>


        {{-- PAGINATION --}}
        @if($results->total() > 0)

        <div class="flex flex-col sm:flex-row items-center justify-between gap-3 pt-2 text-xs text-slate-600">

            <div>
                Menampilkan
                <span class="font-semibold">{{ $results->firstItem() }}</span>
                –
                <span class="font-semibold">{{ $results->lastItem() }}</span>
                dari
                <span class="font-semibold">{{ number_format($results->total()) }}</span>
                data (50 baris/halaman)
            </div>

            @if($results->hasPages())

            <div class="flex flex-wrap items-center gap-1">

                @if($results->onFirstPage())
                    <span class="px-2.5 py-1 rounded border border-slate-200 text-slate-400">
                        Prev
                    </span>
                @else
                    <a href="{{ $results->previousPageUrl() }}"
                       class="px-2.5 py-1 rounded border border-slate-300 bg-white hover:bg-slate-50 text-slate-700">
                        Prev
                    </a>
                @endif

                @php
                    $startPage = max(1, $results->currentPage() - 2);
                    $endPage = min($results->lastPage(), $results->currentPage() + 2);
                @endphp

                @if($startPage > 1)

                    <a href="{{ $results->url(1) }}"
                       class="px-2.5 py-1 rounded border border-slate-300 bg-white hover:bg-slate-50 text-slate-700">
                        1
                    </a>

                    @if($startPage > 2)
                        <span class="px-1.5 text-slate-400">...</span>
                    @endif

                @endif

                @for($p = $startPage; $p <= $endPage; $p++)

                    @if($p === $results->currentPage())

                        <span class="px-2.5 py-1 rounded border border-blue-600 bg-blue-600 text-white font-semibold">
                            {{ $p }}
                        </span>

                    @else

                        <a href="{{ $results->url($p) }}"
                           class="px-2.5 py-1 rounded border border-slate-300 bg-white hover:bg-slate-50 text-slate-700">
                            {{ $p }}
                        </a>

                    @endif

                @endfor

                @if($endPage < $results->lastPage())

                    @if($endPage < $results->lastPage() - 1)
                        <span class="px-1.5 text-slate-400">...</span>
                    @endif

                    <a href="{{ $results->url($results->lastPage()) }}"
                       class="px-2.5 py-1 rounded border border-slate-300 bg-white hover:bg-slate-50 text-slate-700">
                        {{ $results->lastPage() }}
                    </a>

                @endif

                @if($results->hasMorePages())

                    <a href="{{ $results->nextPageUrl() }}"
                       class="px-2.5 py-1 rounded border border-slate-300 bg-white hover:bg-slate-50 text-slate-700">
                        Next
                    </a>

                @else

                    <span class="px-2.5 py-1 rounded border border-slate-200 text-slate-400">
                        Next
                    </span>

                @endif

            </div>
            @endif

        </div>
        @endif

    </div>
    @endif

</div>


{{-- MODAL PREVIEW --}}
<div id="previewModal"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4"
     aria-labelledby="previewModalLabel"
     aria-modal="true"
     role="dialog">

    <div class="bg-white rounded-xl shadow-xl w-full max-w-5xl max-h-[85vh] flex flex-col overflow-hidden">

        <div class="flex items-center justify-between px-5 py-3.5 border-b border-slate-200">
            <h5 class="font-semibold text-slate-800 text-base truncate" id="previewModalLabel">
                Preview Dokumen
            </h5>

            <button type="button"
                    id="closePreviewModal"
                    class="text-slate-400 hover:text-slate-600 text-xl leading-none px-2 cursor-pointer">
                &times;
            </button>
        </div>

        <div class="p-5 overflow-y-auto flex-1">
            <div id="previewMeta" class="text-xs text-slate-500 mb-3"></div>
            <div id="previewContent" class="overflow-x-auto"></div>
        </div>

    </div>
</div>


<script>
    const allowedExt = ['xls', 'xlsx', 'csv'];
    const modalEl = document.getElementById('previewModal');
    const closeModalBtn = document.getElementById('closePreviewModal');

    function openPreviewModal() {
        modalEl.classList.remove('hidden');
        modalEl.classList.add('flex');
    }

    function closePreviewModal() {
        modalEl.classList.add('hidden');
        modalEl.classList.remove('flex');
    }

    closeModalBtn.addEventListener('click', closePreviewModal);

    modalEl.addEventListener('click', (e) => {
        if (e.target === modalEl) {
            closePreviewModal();
        }
    });

    document.querySelectorAll('.drop-area').forEach(area => {

        const input = document.getElementById(area.dataset.input);
        const prompt = area.querySelector('.drop-prompt');
        const preview = area.querySelector('.file-preview');
        const nameEl = area.querySelector('.file-name');
        const metaEl = area.querySelector('.file-meta');
        const hapusBtn = area.querySelector('.btn-hapus');
        const previewBtn = area.querySelector('.btn-preview');
        const errorEl = area.parentElement.querySelector('.file-error');

        function renderFile(file) {

            errorEl.classList.add('hidden');
            errorEl.textContent = '';

            if (!file) {
                preview.classList.add('hidden');
                prompt.classList.remove('hidden');
                return;
            }

            const ext = file.name.split('.').pop().toLowerCase();

            if (!allowedExt.includes(ext)) {

                input.value = '';
                preview.classList.add('hidden');
                prompt.classList.remove('hidden');

                errorEl.textContent = 'Format file tidak didukung. Gunakan .xls, .xlsx, atau .csv.';
                errorEl.classList.remove('hidden');

                return;
            }

            const sizeKb = (file.size / 1024).toFixed(1);

            nameEl.textContent = file.name;
            metaEl.textContent = `Format: .${ext.toUpperCase()} • Ukuran: ${sizeKb} KB`;

            prompt.classList.add('hidden');
            preview.classList.remove('hidden');
        }

        area.addEventListener('click', (e) => {

            if (!e.target.closest('.btn-hapus') && !e.target.closest('.btn-preview')) {
                input.click();
            }

        });

        input.addEventListener('change', () => {
            renderFile(input.files[0] || null);
        });

        area.addEventListener('dragover', (e) => {
            e.preventDefault();
            area.classList.add('border-blue-500', 'bg-blue-50');
        });

        area.addEventListener('dragleave', () => {
            area.classList.remove('border-blue-500', 'bg-blue-50');
        });

        area.addEventListener('drop', (e) => {

            e.preventDefault();

            area.classList.remove('border-blue-500', 'bg-blue-50');

            if (e.dataTransfer.files && e.dataTransfer.files.length > 0) {
                input.files = e.dataTransfer.files;
                renderFile(input.files[0]);
            }

        });

        hapusBtn.addEventListener('click', (e) => {

            e.stopPropagation();

            input.value = '';
            renderFile(null);

        });

        previewBtn.addEventListener('click', async (e) => {

            e.stopPropagation();

            const file = input.files[0];

            if (!file) return;

            const titleEl = document.getElementById('previewModalLabel');
            const metaModalEl = document.getElementById('previewMeta');
            const contentEl = document.getElementById('previewContent');

            titleEl.textContent = 'Preview: ' + file.name;
            metaModalEl.textContent = 'Membaca isi dokumen...';

            contentEl.innerHTML = '<div class="text-center py-8 text-slate-400 text-sm">Memuat pratinjau...</div>';

            openPreviewModal();

            const formData = new FormData();

            formData.append('file', file);
            formData.append('_token', '{{ csrf_token() }}');

            try {

                const res = await fetch('{{ route('preview') }}', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                const data = await res.json();

                if (!res.ok) {

                    metaModalEl.textContent = '';

                    contentEl.innerHTML =
                        `<div class="bg-red-50 border border-red-200 text-red-700 rounded-lg p-3 text-sm">${data.message || 'Gagal membaca file.'}</div>`;

                    return;
                }

                metaModalEl.textContent =
                    `Parser: ${data.method} • Total baris: ${data.total_rows} (menampilkan maksimal 15 baris pertama)`;

                if (!data.preview_rows || data.preview_rows.length === 0) {

                    contentEl.innerHTML =
                        '<div class="bg-amber-50 border border-amber-200 text-amber-800 rounded-lg p-3 text-sm">File tidak memiliki baris data.</div>';

                    return;
                }

                let html = '<table class="min-w-full border border-slate-200 text-xs"><tbody>';

                data.preview_rows.forEach((row, idx) => {

                    html += idx === 0
                        ? '<tr class="bg-blue-50 font-semibold text-slate-800">'
                        : '<tr class="odd:bg-white even:bg-slate-50">';

                    (Array.isArray(row) ? row : Object.values(row)).forEach(cell => {

                        const val = cell === null || cell === undefined ? '' : String(cell);

                        const escaped = val
                            .replace(/&/g, '&amp;')
                            .replace(/</g, '&lt;')
                            .replace(/>/g, '&gt;')
                            .replace(/"/g, '&quot;')
                            .replace(/'/g, '&#039;');

                        html += `<td class="border border-slate-200 px-2.5 py-1.5 whitespace-nowrap">${escaped}</td>`;

                    });

                    html += '</tr>';

                });

                html += '</tbody></table>';

                contentEl.innerHTML = html;

            } catch (err) {

                metaModalEl.textContent = '';

                contentEl.innerHTML =
                    '<div class="bg-red-50 border border-red-200 text-red-700 rounded-lg p-3 text-sm">Terjadi kesalahan saat memuat preview.</div>';

            }

        });

    });
</script>

</body>
</html>
```