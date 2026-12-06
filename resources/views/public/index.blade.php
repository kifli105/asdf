<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Transparansi Menu &amp; Gizi MBG - SPPG Ujung Lare Parepare</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: #F4F6FC;
            background-image:
                radial-gradient(circle at 12% 8%, rgba(80, 39, 239, 0.05), transparent 35%),
                radial-gradient(circle at 90% 15%, rgba(255, 189, 23, 0.08), transparent 32%);
        }
        .map-grid-bg {
            background-color: #F3F6FF;
            background-image:
                linear-gradient(to right, rgba(80, 39, 239, 0.05) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(80, 39, 239, 0.05) 1px, transparent 1px);
            background-size: 28px 28px;
        }
        @keyframes pulse-ring {
            0% { box-shadow: 0 0 0 0 rgba(80, 39, 239, 0.45); }
            70% { box-shadow: 0 0 0 10px rgba(80, 39, 239, 0); }
            100% { box-shadow: 0 0 0 0 rgba(80, 39, 239, 0); }
        }
        .timeline-pulse {
            animation: pulse-ring 2s infinite;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col justify-between antialiased text-[#0F172A]">
    <!-- Floating Pill Navbar -->
    <header class="sticky top-0 z-50 px-3 sm:px-6 pt-4">
        <div class="max-w-6xl mx-auto bg-white/95 backdrop-blur-md border border-slate-200/70 rounded-full px-4 sm:px-6 py-2.5 flex items-center justify-between gap-3 flex-wrap shadow-[0_10px_30px_-12px_rgba(15,23,42,0.10)]">
            <a href="{{ route('public.index') }}" class="flex items-center gap-3 min-w-0">
                <div class="w-10 h-10 rounded-2xl bg-[#4F2CF5] p-1.5 flex items-center justify-center shrink-0 shadow-md shadow-[#4F2CF5]/30">
                    <img src="{{ asset('images/logo-mbg.png') }}" alt="Logo Badan Gizi Nasional" class="w-full h-full object-contain">
                </div>
                <div class="min-w-0">
                    <h1 class="font-extrabold text-sm sm:text-base text-[#0F172A] tracking-tight truncate leading-tight">MBG NutriView</h1>
                    <p class="text-[11px] sm:text-xs text-[#64748B] truncate">Portal Keterbukaan Informasi Gizi &middot; SPPG Ujung Lare</p>
                </div>
            </a>

            <nav class="flex items-center gap-2 sm:gap-2.5 text-xs w-full sm:w-auto justify-end">
                <a href="{{ route('public.alur', $menu ? ['menu_id' => $menu->id] : []) }}"
                   class="flex-1 sm:flex-none text-center px-4 py-2 rounded-full bg-[#F1F5F9] hover:bg-slate-200 text-[#0F172A] font-bold transition whitespace-nowrap">
                    Alur Dapur
                </a>
                <a href="{{ route('login') }}"
                   class="flex-1 sm:flex-none text-center px-5 py-2 bg-[#FFBD17] hover:brightness-95 text-[#0F172A] font-extrabold rounded-full shadow-sm shadow-[#FFBD17]/40 transition whitespace-nowrap">
                    Masuk Petugas
                </a>
            </nav>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-4 sm:px-6 py-6 sm:py-8 w-full flex-1 space-y-6">
        @if($publishedMenus->count() > 1)
            <div class="bg-white border border-slate-200/80 px-5 py-3 rounded-2xl flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 text-xs shadow-sm">
                <div class="flex items-center gap-2.5 text-[#0F172A] font-bold">
                    <span class="w-2.5 h-2.5 rounded-full bg-[#4F2CF5] shrink-0"></span>
                    <span>Pilih menu terpublikasi lain:</span>
                </div>
                <form method="GET" action="{{ route('public.index') }}" class="w-full sm:w-auto">
                    <select name="menu_id" onchange="this.form.submit()" aria-label="Pilih menu terpublikasi"
                            class="w-full sm:w-80 px-4 py-2 bg-[#F8FAFC] border border-slate-200 rounded-full text-xs font-semibold text-[#0F172A] focus:outline-none focus:border-[#4F2CF5] transition">
                        @foreach($publishedMenus as $pm)
                            <option value="{{ $pm->id }}" {{ $menu && $menu->id === $pm->id ? 'selected' : '' }}>
                                {{ $pm->nama_menu }} &middot; {{ optional($pm->tanggal_penyajian)->format('d M Y') }}
                            </option>
                        @endforeach
                    </select>
                </form>
            </div>
        @endif

        @if(!$menu)
            <div class="bg-white border border-slate-200/80 p-8 sm:p-12 rounded-[28px] text-center space-y-4 shadow-sm">
                <div class="w-16 h-16 rounded-2xl bg-[#FFBD17]/20 border border-[#FFBD17] text-[#0F172A] text-3xl flex items-center justify-center mx-auto">
                    &#127857;
                </div>
                <h2 class="text-xl sm:text-2xl font-black text-[#0F172A]">Menu Hari Ini Belum Tersedia</h2>
                <p class="text-xs sm:text-sm text-[#64748B] max-w-md mx-auto leading-relaxed">
                    Tim SPPG Ujung Lare sedang menyusun dan memvalidasi menu hari ini. Cek lagi beberapa saat nanti.
                </p>
            </div>
        @else
            @php
                $alurTerima = $alurs->get('terima_bahan');
                $alurOlah = $alurs->get('pengolahan');
                $alurKemas = $alurs->get('pengemasan');
                $alurDist = $alurs->get('pengantaran');

                $waktuMatang = $alurOlah?->waktu_matang_terakhir ?? $alurKemas?->waktu_matang_terakhir ?? $alurOlah?->waktu_selesai_aktual;
                $matangCarbon = $waktuMatang ? \Carbon\Carbon::parse($waktuMatang) : null;
                $batasAman = $matangCarbon ? $matangCarbon->copy()->addHours(4) : null;

                // Siapkan daftar sekolah tujuan dari titik pengantaran aktual atau master kelompok penerima
                $sppgOriginQuery = '-4.0084138,119.6305002';
                $sppgEmbedUrl = 'https://maps.google.com/maps?q=' . rawurlencode($sppgOriginQuery) . '&z=15&output=embed';
                $sppgGmapsUrl = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($sppgOriginQuery);

                $titikAktual = $alurDist?->pengantaranTitiks ?? collect();
                $sekolahList = collect();

                if ($titikAktual->isNotEmpty()) {
                    foreach ($titikAktual as $idx => $t) {
                        $kel = $t->kelompokPenerima;
                        $q = $kel ? $kel->gmapsQuery() : 'Kota Parepare, Sulawesi Selatan';
                        $sekolahList->push([
                            'no' => $idx + 1,
                            'nama' => $kel?->nama_kelompok ?? 'Sekolah Sasaran #' . ($idx + 1),
                            'titik_antar' => $kel?->titik_antar ?? 'Kota Parepare, Sulawesi Selatan',
                            'subinfo' => trim(($kel?->kategori ?? 'Sekolah') . ($kel?->estimasi_waktu_tempuh_menit ? ' · ' . $kel->estimasi_waktu_tempuh_menit . ' menit' : '')),
                            'porsi_total' => (int) $t->porsi_dikirim,
                            'porsi_besar' => (int) $t->porsi_besar_dikirim,
                            'porsi_kecil' => (int) $t->porsi_kecil_dikirim,
                            'status' => $t->status_antar,
                            'waktu_tiba' => $t->waktu_tiba_aktual ? $t->waktu_tiba_aktual->format('H:i') : null,
                            'gmaps_query' => $q,
                            'gmaps_url' => $kel ? $kel->gmapsUrl() : ('https://www.google.com/maps/search/?api=1&query=' . rawurlencode($q)),
                            'gmaps_dir_url' => 'https://www.google.com/maps/dir/?api=1&origin=' . rawurlencode($sppgOriginQuery) . '&destination=' . rawurlencode($q),
                            'embed_url' => 'https://maps.google.com/maps?q=' . rawurlencode($q) . '&z=16&output=embed',
                        ]);
                    }
                } elseif (isset($kelompokList) && $kelompokList->isNotEmpty()) {
                    foreach ($kelompokList as $idx => $kel) {
                        $q = $kel->gmapsQuery();
                        $sekolahList->push([
                            'no' => $idx + 1,
                            'nama' => $kel->nama_kelompok,
                            'titik_antar' => $kel->titik_antar ?: 'Kota Parepare, Sulawesi Selatan',
                            'subinfo' => trim(($kel->kategori ?? 'Sekolah') . ($kel->estimasi_waktu_tempuh_menit ? ' · ' . $kel->estimasi_waktu_tempuh_menit . ' menit' : '')),
                            'porsi_total' => (int) $kel->jumlah_penerima,
                            'porsi_besar' => (int) $kel->penerima_porsi_besar,
                            'porsi_kecil' => (int) $kel->penerima_porsi_kecil,
                            'status' => null,
                            'waktu_tiba' => null,
                            'gmaps_query' => $q,
                            'gmaps_url' => $kel->gmapsUrl(),
                            'gmaps_dir_url' => 'https://www.google.com/maps/dir/?api=1&origin=' . rawurlencode($sppgOriginQuery) . '&destination=' . rawurlencode($q),
                            'embed_url' => 'https://maps.google.com/maps?q=' . rawurlencode($q) . '&z=16&output=embed',
                        ]);
                    }
                }

                $allStopsUrl = $sekolahList->isNotEmpty()
                    ? 'https://www.google.com/maps/dir/' . rawurlencode($sppgOriginQuery) . '/' . $sekolahList->pluck('gmaps_query')->map(fn ($q) => rawurlencode($q))->implode('/')
                    : $sppgGmapsUrl;
                $firstSchool = $sekolahList->first();

                $tujuanCount = max($sekolahList->count(), $menu->kelompokPenerima ? 1 : 0);

                // Rentang jam pengantaran untuk badge Lokasi Sekolah
                $jadwalDist = $jadwals->first(fn ($j) => str_contains(strtolower((string) $j->tahap), 'distribusi') || str_contains(strtolower((string) $j->tahap), 'antar'));
                if ($alurDist && $alurDist->waktu_mulai_aktual && $alurDist->waktu_selesai_aktual) {
                    $jamAntarLabel = $alurDist->waktu_mulai_aktual->format('H:i') . ' – ' . $alurDist->waktu_selesai_aktual->format('H:i');
                } elseif ($jadwalDist) {
                    $jamAntarLabel = substr((string) $jadwalDist->waktu_mulai_rencana, 0, 5) . ' – ' . substr((string) $jadwalDist->waktu_selesai_rencana, 0, 5);
                } else {
                    $jamAntarLabel = '07:00 – 08:00';
                }

                // Helper format angka koma ala Indonesia (misal 812,4)
                $fmtGizi = function ($val) {
                    if ($val === null) return '0';
                    $s = number_format((float) $val, 2, ',', '.');
                    return rtrim(rtrim($s, '0'), ',');
                };

                // Hitung progress timeline (4 tahap)
                $tahapStatuses = [
                    $alurTerima?->status_tahap ?? 'belum_mulai',
                    $alurOlah?->status_tahap ?? 'belum_mulai',
                    $alurKemas?->status_tahap ?? 'belum_mulai',
                    $alurDist?->status_tahap ?? 'belum_mulai',
                ];
                $doneStages = collect($tahapStatuses)->filter(fn ($s) => in_array($s, ['selesai', 'terlambat'], true))->count();
                $hasActiveStage = collect($tahapStatuses)->contains('berlangsung');
                $timelineFillPct = match (true) {
                    $doneStages >= 4 => 100,
                    $doneStages === 3 => $hasActiveStage ? 84 : 68,
                    $doneStages === 2 => $hasActiveStage ? 52 : 36,
                    $doneStages === 1 => $hasActiveStage ? 22 : 12,
                    $hasActiveStage => 8,
                    default => 0,
                };
            @endphp

            <!-- 1. ASYMMETRIC SPLIT HERO -->
            <section class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
                <!-- Hero Left: Info Menu -->
                <div class="lg:col-span-7 bg-white border border-slate-200/70 rounded-[28px] p-6 sm:p-8 shadow-[0_12px_35px_-15px_rgba(15,23,42,0.08)] flex flex-col justify-between relative overflow-hidden">
                    <!-- Soft yellow corner glow matching UXpilot -->
                    <div class="pointer-events-none absolute -top-14 -right-14 w-56 h-56 rounded-full bg-[#FEF3C7]/70"></div>

                    <div class="relative space-y-4">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 bg-[#4F2CF5] text-white text-xs font-bold rounded-full shadow-sm">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z" clip-rule="evenodd" /></svg>
                                Menu Resmi Terpublikasi
                            </span>
                            <span class="inline-flex items-center px-3.5 py-1.5 bg-[#FFBD17] text-[#0F172A] text-xs font-extrabold rounded-full">
                                Tervalidasi AKG
                            </span>
                        </div>

                        <h2 class="text-2xl sm:text-[34px] font-black text-[#0F172A] tracking-tight leading-[1.15]">
                            {{ $menu->nama_menu }}
                        </h2>

                        <p class="text-xs sm:text-sm text-[#64748B] leading-relaxed">
                            Disajikan <strong class="text-[#0F172A]">{{ $menu->tanggal_penyajian->translatedFormat('l, d F Y') }}</strong>
                            untuk <strong class="text-[#4F2CF5]">{{ $menu->kelompokPenerima ? $menu->kelompokPenerima->nama_kelompok : 'Siswa Sekolah' }}</strong>
                            ({{ strtolower((string) $menu->jenis_makanan) }}).
                        </p>

                        <!-- Component Menu Pills -->
                        @if($menu->menuBahans->isNotEmpty())
                            <div class="flex flex-wrap items-center gap-2 pt-1">
                                @foreach($menu->menuBahans as $idx => $mb)
                                    @php
                                        $kat = strtolower((string) ($mb->bahanBaku?->kategori ?? ''));
                                        $dotColor = match(true) {
                                            str_contains($kat, 'nasi') || str_contains($kat, 'karbo') => 'text-[#4F2CF5]',
                                            str_contains($kat, 'lauk') || str_contains($kat, 'protein') => 'text-[#EA580C]',
                                            str_contains($kat, 'sayur') => 'text-[#16A34A]',
                                            str_contains($kat, 'buah') => 'text-[#059669]',
                                            default => 'text-[#D97706]',
                                        };
                                    @endphp
                                    <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-[#F3F5FD] border border-indigo-100/80 text-xs font-bold text-[#1E293B]">
                                        <span class="w-2 h-2 rounded-full bg-current {{ $dotColor }}"></span>
                                        {{ $mb->komponen ?: ($mb->bahanBaku?->nama_bahan ?? 'Komponen') }}
                                    </span>
                                @endforeach
                            </div>
                        @endif

                        @if($menu->foto_menu && file_exists(public_path($menu->foto_menu)))
                            <div class="rounded-2xl overflow-hidden border border-slate-200/80 shadow-sm mt-2">
                                <img src="{{ asset($menu->foto_menu) }}" alt="{{ $menu->nama_menu }}" class="w-full h-44 sm:h-52 object-cover">
                            </div>
                        @endif
                    </div>

                    <!-- 3 Mini Stat Boxes -->
                    <div class="relative grid grid-cols-1 sm:grid-cols-3 gap-3 pt-6 mt-4">
                        <div class="p-4 rounded-2xl bg-[#F8FAFC] border border-slate-200/70">
                            <div class="text-[11px] text-[#64748B] font-semibold">Kategori Porsi</div>
                            <div class="text-base sm:text-lg font-black text-[#0F172A] mt-1">
                                Besar ({{ $menu->porsi_besar_rencana }})
                            </div>
                            <div class="text-xs font-bold text-[#4F2CF5] mt-0.5">
                                Kecil ({{ $menu->porsi_kecil_rencana }})
                            </div>
                        </div>

                        <div class="p-4 rounded-2xl bg-[#F8FAFC] border border-slate-200/70">
                            <div class="text-[11px] text-[#64748B] font-semibold">Target Produksi</div>
                            <div class="text-xl sm:text-2xl font-black text-[#4F2CF5] mt-1 tabular-nums leading-none">
                                {{ number_format($menu->jumlah_porsi_rencana, 0, ',', '.') }}
                            </div>
                            <div class="text-xs font-medium text-[#64748B] mt-1">porsi</div>
                        </div>

                        <div class="p-4 rounded-2xl bg-[#F8FAFC] border border-slate-200/70">
                            <div class="text-[11px] text-[#64748B] font-semibold">Tujuan</div>
                            <div class="text-xl sm:text-2xl font-black text-[#4F2CF5] mt-1 tabular-nums leading-none">
                                {{ $tujuanCount }}
                            </div>
                            <div class="text-xs font-medium text-[#64748B] mt-1">sekolah</div>
                        </div>
                    </div>
                </div>

                <!-- Hero Right: Batas Konsumsi Aman (Royal Purple Countdown Card) -->
                <div class="lg:col-span-5 rounded-[28px] bg-gradient-to-br from-[#4F2CF5] via-[#341DA8] to-[#171158] p-6 sm:p-7 text-white flex flex-col justify-between shadow-[0_22px_50px_-16px_rgba(79,44,245,0.45)] relative overflow-hidden">
                    <!-- Top Header -->
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[11px] font-bold uppercase tracking-[0.12em] text-white/75">BATAS KONSUMSI AMAN</span>
                        <span id="aman-status-badge" class="px-3.5 py-1 rounded-full bg-[#22C55E] text-[#052E16] text-[11px] font-extrabold tracking-wide shadow-sm">
                            {{ $matangCarbon ? 'MENGHITUNG...' : 'MENUNGGU' }}
                        </span>
                    </div>

                    <!-- Circular Countdown Ring -->
                    <div class="my-5 flex items-center justify-center">
                        <div class="relative w-52 h-52 flex items-center justify-center">
                            <svg class="w-full h-full -rotate-90" viewBox="0 0 180 180">
                                <circle cx="90" cy="90" r="76" fill="none" stroke="rgba(255,255,255,0.14)" stroke-width="11" />
                                <circle id="aman-ring-progress"
                                        cx="90" cy="90" r="76"
                                        fill="none"
                                        stroke="#22C55E"
                                        stroke-width="11"
                                        stroke-linecap="round"
                                        stroke-dasharray="477.52"
                                        stroke-dashoffset="120"
                                        style="transition: stroke-dashoffset 0.6s ease, stroke 0.4s ease;" />
                            </svg>
                            <div class="absolute inset-0 flex flex-col items-center justify-center text-center px-4">
                                <span id="aman-ring-caption" class="text-[11px] font-medium text-white/75">Sisa waktu aman</span>
                                <span id="aman-countdown-text" class="text-3xl sm:text-[34px] font-black tracking-tight tabular-nums leading-tight mt-0.5">
                                    {{ $matangCarbon ? '00:00:00' : '--:--:--' }}
                                </span>
                                <span class="text-[11px] text-white/65 mt-0.5">dari 4 jam</span>
                            </div>
                        </div>
                    </div>

                    <!-- Cook & Expiry Window Box -->
                    <div class="space-y-3">
                        <div class="bg-white/10 backdrop-blur-sm border border-white/10 rounded-2xl px-4 py-3.5 flex items-center justify-between gap-2">
                            <div>
                                <div class="text-[11px] text-white/70 font-medium">Selesai dimasak</div>
                                <div class="text-base sm:text-lg font-black text-white tabular-nums">
                                    {{ $matangCarbon ? $matangCarbon->format('H:i') : '--:--' }}
                                </div>
                            </div>
                            <span class="text-[#FFBD17] text-lg font-black" aria-hidden="true">&rarr;</span>
                            <div class="text-right">
                                <div class="text-[11px] text-white/70 font-medium">Habiskan sebelum</div>
                                <div class="text-base sm:text-lg font-black text-[#FFBD17] tabular-nums">
                                    {{ $batasAman ? $batasAman->format('H:i') . ' WITA' : 'Maks 4 jam' }}
                                </div>
                            </div>
                        </div>

                        <!-- 3 Safety Tier Boxes -->
                        <div class="grid grid-cols-3 gap-2 text-center text-[11px]">
                            <div class="rounded-xl bg-[#0F766E]/35 border border-[#22C55E]/30 px-2 py-2">
                                <div class="font-extrabold text-[#4ADE80]">0&ndash;2 jam</div>
                                <div class="text-white/90 font-semibold mt-0.5">Aman</div>
                            </div>
                            <div class="rounded-xl bg-[#92400E]/35 border border-[#FFBD17]/30 px-2 py-2">
                                <div class="font-extrabold text-[#FFBD17]">2&ndash;4 jam</div>
                                <div class="text-white/90 font-semibold mt-0.5">Segera makan</div>
                            </div>
                            <div class="rounded-xl bg-[#881337]/40 border border-rose-400/30 px-2 py-2">
                                <div class="font-extrabold text-rose-300">&gt; 4 jam</div>
                                <div class="text-white/90 font-semibold mt-0.5">Jangan dimakan</div>
                            </div>
                        </div>

                        <p class="text-[11px] text-white/65 text-center leading-snug pt-0.5">
                            Jika melewati batas, mohon tidak dikonsumsi dan laporkan ke guru.
                        </p>
                    </div>
                </div>
            </section>

            <!-- 2. LOKASI SEKOLAH TUJUAN PENGIRIMAN -->
            <section class="bg-white border border-slate-200/70 rounded-[28px] p-6 sm:p-8 shadow-[0_12px_35px_-15px_rgba(15,23,42,0.06)] space-y-5">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h3 class="text-lg sm:text-xl font-black text-[#0F172A] tracking-tight">Lokasi Sekolah Tujuan Pengiriman</h3>
                        <p class="text-xs sm:text-sm text-[#64748B] mt-0.5">
                            {{ $tujuanCount }} sekolah penerima di Kota Parepare dari dapur SPPG Ujung Lare
                        </p>
                    </div>
                    <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-[#EEF0FF] text-[#4F2CF5] text-xs font-extrabold self-start sm:self-auto shrink-0">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 17h4V5H2v12h3"/><path d="M20 17h2v-3.34a4 4 0 0 0-1.17-2.83L19 9h-5"/><path d="M14 17h1"/><circle cx="7.5" cy="17.5" r="2.5"/><circle cx="17.5" cy="17.5" r="2.5"/></svg>
                        <span>Pengantaran {{ $jamAntarLabel }}</span>
                    </span>
                </div>

                @if($sekolahList->isEmpty())
                    <div class="p-6 rounded-2xl bg-[#F8FAFC] border border-slate-200/70 text-xs text-[#64748B] text-center">
                        Data sekolah penerima sedang disiapkan oleh pengelola dapur SPPG.
                    </div>
                @else
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                        <!-- Google Maps Interactive Embed -->
                        <div class="lg:col-span-7 rounded-[22px] border border-slate-200/80 bg-[#F8FAFC] overflow-hidden shadow-sm flex flex-col">
                            <!-- Quick Selector Tabs -->
                            <div class="px-3.5 py-2.5 bg-white border-b border-slate-200/70 flex items-center gap-1.5 overflow-x-auto">
                                <button type="button"
                                        id="gmaps-pill-sppg"
                                        onclick='pilihLokasiSekolah(-1, "SPPG Ujung Lare (Dapur)", "Kel. Ujung Lare, Kec. Soreang, Kota Parepare", @json($sppgEmbedUrl), @json($sppgGmapsUrl), @json($allStopsUrl))'
                                        class="gmaps-pill px-3 py-1.5 rounded-full text-[11px] font-bold bg-[#F1F5F9] text-[#475569] hover:text-[#0F172A] transition whitespace-nowrap cursor-pointer border-0">
                                    Dapur SPPG
                                </button>
                                @foreach($sekolahList as $idx => $sk)
                                    <button type="button"
                                            id="gmaps-pill-{{ $idx }}"
                                            onclick='pilihLokasiSekolah({{ $idx }}, @json($sk["nama"]), @json($sk["titik_antar"]), @json($sk["embed_url"]), @json($sk["gmaps_url"]), @json($sk["gmaps_dir_url"]))'
                                            class="gmaps-pill px-3 py-1.5 rounded-full text-[11px] font-bold {{ $idx === 0 ? 'bg-[#4F2CF5] text-white shadow-sm' : 'bg-[#F1F5F9] text-[#475569] hover:text-[#0F172A]' }} transition whitespace-nowrap cursor-pointer border-0">
                                        {{ $sk['no'] }}. {{ \Illuminate\Support\Str::limit($sk['nama'], 18) }}
                                    </button>
                                @endforeach
                            </div>

                            <!-- Google Maps Iframe -->
                            <div class="relative w-full h-[280px] sm:h-[320px] bg-slate-100">
                                <iframe id="gmaps-school-iframe"
                                        title="Peta Google Maps Lokasi Sekolah Tujuan"
                                        src="{{ $firstSchool['embed_url'] ?? $sppgEmbedUrl }}"
                                        class="w-full h-full border-0"
                                        loading="lazy"
                                        referrerpolicy="no-referrer-when-downgrade"
                                        allowfullscreen></iframe>
                            </div>

                            <!-- Map Info & Direct Google Maps Actions -->
                            <div class="px-4 py-3 bg-white border-t border-slate-200/70 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
                                <div class="min-w-0">
                                    <div id="gmaps-active-name" class="text-xs font-extrabold text-[#0F172A] truncate">
                                        {{ $firstSchool['nama'] ?? 'SPPG Ujung Lare' }}
                                    </div>
                                    <div id="gmaps-active-address" class="text-[11px] text-[#64748B] truncate">
                                        {{ $firstSchool['titik_antar'] ?? 'Kel. Ujung Lare, Kota Parepare' }}
                                    </div>
                                </div>
                                <div class="flex items-center gap-2 shrink-0">
                                    <a id="gmaps-open-link"
                                       href="{{ $firstSchool['gmaps_url'] ?? $sppgGmapsUrl }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="px-3 py-1.5 rounded-full bg-[#EEF0FF] hover:bg-indigo-100 text-[#4F2CF5] text-[11px] font-extrabold transition whitespace-nowrap">
                                        Buka di Google Maps &nearr;
                                    </a>
                                    <a id="gmaps-route-link"
                                       href="{{ $firstSchool['gmaps_dir_url'] ?? $allStopsUrl }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="px-3 py-1.5 rounded-full bg-[#FFBD17] hover:brightness-95 text-[#0F172A] text-[11px] font-extrabold transition whitespace-nowrap">
                                        Rute dari SPPG &nearr;
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Ordered School Cards (Clickable to Focus Google Maps) -->
                        <div class="lg:col-span-5 space-y-2.5">
                            @foreach($sekolahList as $idx => $sk)
                                <div id="school-card-{{ $idx }}"
                                     onclick='pilihLokasiSekolah({{ $idx }}, @json($sk["nama"]), @json($sk["titik_antar"]), @json($sk["embed_url"]), @json($sk["gmaps_url"]), @json($sk["gmaps_dir_url"]))'
                                     class="school-card cursor-pointer p-3.5 rounded-2xl border transition flex items-center justify-between gap-3 {{ $idx === 0 ? 'bg-[#F3F5FD] border-[#4F2CF5]/40 shadow-sm' : 'bg-[#F8FAFC] hover:bg-[#F3F5FD] border-slate-200/60' }}">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <span class="w-8 h-8 rounded-full bg-[#4F2CF5] text-white text-xs font-extrabold flex items-center justify-center shrink-0 shadow-sm">
                                            {{ $sk['no'] }}
                                        </span>
                                        <div class="min-w-0">
                                            <div class="text-xs sm:text-sm font-extrabold text-[#0F172A] truncate">{{ $sk['nama'] }}</div>
                                            <div class="text-[11px] text-[#64748B] truncate">
                                                {{ $sk['subinfo'] }}
                                                @if($sk['waktu_tiba'])
                                                    &middot; Tiba {{ $sk['waktu_tiba'] }} WITA
                                                @endif
                                            </div>
                                            <a href="{{ $sk['gmaps_url'] }}"
                                               target="_blank"
                                               rel="noopener noreferrer"
                                               onclick="event.stopPropagation()"
                                               class="inline-flex items-center gap-1 text-[11px] font-bold text-[#4F2CF5] hover:underline mt-0.5">
                                                Google Maps &nearr;
                                            </a>
                                        </div>
                                    </div>
                                    <div class="text-right shrink-0">
                                        <div class="text-xs sm:text-sm font-black text-[#0F172A] tabular-nums">{{ number_format($sk['porsi_total'], 0, ',', '.') }} porsi</div>
                                        <div class="text-[11px] font-semibold text-[#64748B] tabular-nums">{{ $sk['porsi_besar'] }}B &middot; {{ $sk['porsi_kecil'] }}K</div>
                                    </div>
                                </div>
                            @endforeach

                            @if($sekolahList->count() > 1)
                                <a href="{{ $allStopsUrl }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="w-full mt-1 px-4 py-2.5 rounded-2xl bg-[#EEF0FF] hover:bg-indigo-100 text-[#4F2CF5] text-xs font-extrabold flex items-center justify-center gap-1.5 transition">
                                    <span>Lihat Rute Semua Sekolah di Google Maps</span>
                                    <span>&nearr;</span>
                                </a>
                            @endif
                        </div>
                    </div>
                @endif
            </section>

            <!-- 3. KANDUNGAN GIZI PER 1 SAJIAN -->
            @if($hasilGizi)
            <section class="bg-white border border-slate-200/70 rounded-[28px] p-6 sm:p-8 shadow-[0_12px_35px_-15px_rgba(15,23,42,0.06)] space-y-5">
                <div class="flex items-center justify-between flex-wrap gap-3">
                    <div>
                        <h3 class="text-lg sm:text-xl font-black text-[#0F172A] tracking-tight">Kandungan Gizi per 1 Sajian</h3>
                        <p class="text-xs sm:text-sm text-[#64748B]" id="gizi-porsi-subtitle">Porsi Besar &middot; Basis rujukan 100g TKPI</p>
                    </div>
                    <div class="inline-flex items-center bg-[#F1F5F9] p-1 rounded-full gap-1">
                        <button type="button" id="btn-porsi-besar" onclick="pilihPorsiPublik('besar')"
                                class="px-4 py-1.5 rounded-full text-xs font-extrabold bg-[#4F2CF5] text-white shadow-sm transition cursor-pointer border-0">
                            Porsi Besar
                        </button>
                        <button type="button" id="btn-porsi-kecil" onclick="pilihPorsiPublik('kecil')"
                                class="px-4 py-1.5 rounded-full text-xs font-bold bg-transparent text-[#475569] hover:text-[#0F172A] transition cursor-pointer border-0">
                            Porsi Kecil
                        </button>
                    </div>
                </div>

                @php
                    $giziCardSets = [
                        'besar' => ['id' => 'grid-gizi-besar', 'hidden' => false, 'data' => $hasilGizi],
                        'kecil' => ['id' => 'grid-gizi-kecil', 'hidden' => true, 'data' => $hasilGiziKecil],
                    ];
                @endphp

                @foreach($giziCardSets as $setKey => $setCfg)
                    @if(!empty($setCfg['data']))
                        @php $gz = $setCfg['data']; @endphp
                        <div id="{{ $setCfg['id'] }}" class="{{ $setCfg['hidden'] ? 'hidden ' : '' }}grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3.5">
                            <!-- Energi -->
                            <div class="bg-[#F4F3FF] border border-indigo-100/80 p-4 rounded-2xl flex flex-col justify-between gap-3">
                                <div class="flex items-center gap-1.5 text-[11px] font-extrabold uppercase tracking-wider text-[#64748B]">
                                    <svg class="w-3.5 h-3.5 text-[#4F2CF5]" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2c.3 3.4-1.8 5.4-3.3 7.1-1.3 1.5-2.2 2.9-2.2 4.9a5.5 5.5 0 0 0 11 0c0-2.8-1.8-5.3-3.5-7.4-.5-.6-.9-1.2-1.2-1.8-.3.9-.8 1.7-1.6 2.3.4-1.6.7-3.3.8-5.1z"/></svg>
                                    <span>ENERGI</span>
                                </div>
                                <div>
                                    <div class="text-2xl sm:text-[28px] font-black text-[#4F2CF5] tabular-nums leading-tight">{{ $fmtGizi($gz['energi_kkal']) }}</div>
                                    <div class="text-xs font-semibold text-[#64748B] mt-0.5">kkal</div>
                                </div>
                                <div class="w-full h-1.5 rounded-full bg-[#4F2CF5]/15 overflow-hidden">
                                    <div class="h-full bg-[#4F2CF5] rounded-full" style="width: {{ min(100, max(20, round(((float)$gz['energi_kkal'] / 900) * 100))) }}%;"></div>
                                </div>
                            </div>

                            <!-- Protein -->
                            <div class="bg-[#F0F7FF] border border-sky-100/90 p-4 rounded-2xl flex flex-col justify-between gap-3">
                                <div class="flex items-center gap-1.5 text-[11px] font-extrabold uppercase tracking-wider text-[#64748B]">
                                    <svg class="w-3.5 h-3.5 text-[#0E7490]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 7v10M18 7v10M3 9v6M21 9v6M6 12h12"/></svg>
                                    <span>PROTEIN</span>
                                </div>
                                <div>
                                    <div class="text-2xl sm:text-[28px] font-black text-[#0E7490] tabular-nums leading-tight">{{ $fmtGizi($gz['protein_g']) }}</div>
                                    <div class="text-xs font-semibold text-[#64748B] mt-0.5">gram</div>
                                </div>
                                <div class="w-full h-1.5 rounded-full bg-[#0E7490]/15 overflow-hidden">
                                    <div class="h-full bg-[#0E7490] rounded-full" style="width: {{ min(100, max(20, round(((float)$gz['protein_g'] / 40) * 100))) }}%;"></div>
                                </div>
                            </div>

                            <!-- Lemak Sehat -->
                            <div class="bg-[#FEFCE8] border border-[#FDE047] p-4 rounded-2xl flex flex-col justify-between gap-3">
                                <div class="flex items-center gap-1.5 text-[11px] font-extrabold uppercase tracking-wider text-[#64748B]">
                                    <svg class="w-3.5 h-3.5 text-[#D97706]" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.7l5.3 6.5a7 7 0 1 1-10.6 0L12 2.7z"/></svg>
                                    <span>LEMAK SEHAT</span>
                                </div>
                                <div>
                                    <div class="text-2xl sm:text-[28px] font-black text-[#CA8A04] tabular-nums leading-tight">{{ $fmtGizi($gz['lemak_g']) }}</div>
                                    <div class="text-xs font-semibold text-[#64748B] mt-0.5">gram</div>
                                </div>
                                <div class="w-full h-1.5 rounded-full bg-[#FACC15]/25 overflow-hidden">
                                    <div class="h-full bg-[#EAB308] rounded-full" style="width: {{ min(100, max(20, round(((float)$gz['lemak_g'] / 50) * 100))) }}%;"></div>
                                </div>
                            </div>

                            <!-- Karbohidrat -->
                            <div class="bg-[#F8FAFC] border border-slate-200/80 p-4 rounded-2xl flex flex-col justify-between gap-3">
                                <div class="flex items-center gap-1.5 text-[11px] font-extrabold uppercase tracking-wider text-[#64748B]">
                                    <svg class="w-3.5 h-3.5 text-[#334155]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 22 16 8"/><path d="M3.47 12.53 5 11l1.53 1.53a3.5 3.5 0 0 1 0 4.94L5 19l-1.53-1.53a3.5 3.5 0 0 1 0-4.94Z"/><path d="M7.47 8.53 9 7l1.53 1.53a3.5 3.5 0 0 1 0 4.94L9 15l-1.53-1.53a3.5 3.5 0 0 1 0-4.94Z"/><path d="M11.47 4.53 13 3l1.53 1.53a3.5 3.5 0 0 1 0 4.94L13 11l-1.53-1.53a3.5 3.5 0 0 1 0-4.94Z"/></svg>
                                    <span>KARBOHIDRAT</span>
                                </div>
                                <div>
                                    <div class="text-2xl sm:text-[28px] font-black text-[#0F172A] tabular-nums leading-tight">{{ $fmtGizi($gz['karbohidrat_g']) }}</div>
                                    <div class="text-xs font-semibold text-[#64748B] mt-0.5">gram</div>
                                </div>
                                <div class="w-full h-1.5 rounded-full bg-slate-200 overflow-hidden">
                                    <div class="h-full bg-[#0F172A] rounded-full" style="width: {{ min(100, max(20, round(((float)$gz['karbohidrat_g'] / 130) * 100))) }}%;"></div>
                                </div>
                            </div>

                            <!-- Serat -->
                            <div class="bg-[#ECFDF5] border border-emerald-100 p-4 rounded-2xl flex flex-col justify-between gap-3 col-span-2 sm:col-span-1">
                                <div class="flex items-center gap-1.5 text-[11px] font-extrabold uppercase tracking-wider text-[#64748B]">
                                    <svg class="w-3.5 h-3.5 text-[#059669]" viewBox="0 0 24 24" fill="currentColor"><path d="M17 3C10 3 5 8 5 15c0 1.4.3 2.7.9 3.9L4 20.8 5.4 22l1.9-1.9c1.2.6 2.5.9 3.9.9 7 0 12-5 12-12V3h-6z"/></svg>
                                    <span>SERAT</span>
                                </div>
                                <div>
                                    <div class="text-2xl sm:text-[28px] font-black text-[#059669] tabular-nums leading-tight">{{ $fmtGizi($gz['serat_g']) }}</div>
                                    <div class="text-xs font-semibold text-[#64748B] mt-0.5">gram</div>
                                </div>
                                <div class="w-full h-1.5 rounded-full bg-[#059669]/15 overflow-hidden">
                                    <div class="h-full bg-[#059669] rounded-full" style="width: {{ min(100, max(20, round(((float)$gz['serat_g'] / 10) * 100))) }}%;"></div>
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
            </section>
            @endif

            <!-- 4. BAHAN BAKU MAKANAN -->
            <section class="bg-white border border-slate-200/70 rounded-[28px] p-6 sm:p-8 shadow-[0_12px_35px_-15px_rgba(15,23,42,0.06)] space-y-5">
                <div>
                    <h3 class="text-lg sm:text-xl font-black text-[#0F172A] tracking-tight">Bahan Baku Makanan</h3>
                    <p class="text-xs sm:text-sm text-[#64748B] mt-0.5">Bahan, kode lot, dan pemasok yang dipakai dapur SPPG</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @forelse($menu->menuBahans as $mb)
                        <div class="p-4 bg-white border border-slate-200/80 rounded-2xl shadow-[0_2px_10px_rgba(15,23,42,0.03)] flex flex-col justify-between gap-3 hover:border-indigo-200 transition">
                            <div class="space-y-1.5">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="font-extrabold text-[#0F172A] text-sm leading-snug">{{ $mb->bahanBaku?->nama_bahan ?? 'Bahan baku' }}</div>
                                    <span class="px-2.5 py-0.5 rounded-full bg-[#4F2CF5] text-white text-[10px] font-bold shrink-0">
                                        {{ $mb->komponen }}
                                    </span>
                                </div>
                                <div class="text-xs text-[#64748B]">
                                    Lot <span class="font-bold text-[#4F2CF5]">{{ $mb->bahanBaku?->kode_lot ?? '-' }}</span>
                                </div>
                            </div>
                            <div class="text-xs text-[#64748B] border-t border-slate-100 pt-2.5">
                                {{ $mb->bahanBaku?->supplier ?? 'Penyedia Lokal' }}
                            </div>
                        </div>
                    @empty
                        <div class="p-4 bg-[#F8FAFC] border border-slate-200 rounded-2xl text-xs text-[#64748B] col-span-full">
                            Pengelola dapur sedang memperbarui daftar bahan baku.
                        </div>
                    @endforelse
                </div>
            </section>

            <!-- 5. STATUS PEMBUATAN & PENGANTARAN REAL-TIME (TIMELINE) -->
            @php
                $formatWaktuTahap = function ($alurItem, $fallbackText) {
                    if (!$alurItem) return $fallbackText;
                    $mulai = $alurItem->waktu_mulai_aktual ? $alurItem->waktu_mulai_aktual->format('H:i') : null;
                    $selesai = $alurItem->waktu_selesai_aktual ? $alurItem->waktu_selesai_aktual->format('H:i') : null;
                    if ($mulai && $selesai) return $mulai . ' – ' . $selesai . ' WITA';
                    if ($selesai) return $selesai . ' WITA';
                    if ($mulai) return 'Mulai ' . $mulai . ' WITA';
                    return $fallbackText;
                };

                $labelStatusTahap = function ($status) {
                    return match ($status) {
                        'selesai' => 'Selesai',
                        'terlambat' => 'Terlambat',
                        'berlangsung' => 'Berlangsung',
                        default => 'Menunggu',
                    };
                };

                $timelineSteps = [
                    [
                        'no' => '1',
                        'judul' => '1. Terima Bahan',
                        'waktu' => $formatWaktuTahap($alurTerima, 'Menunggu catatan'),
                        'status' => $alurTerima?->status_tahap ?? 'belum_mulai',
                        'status_label' => $labelStatusTahap($alurTerima?->status_tahap ?? 'belum_mulai'),
                        'detail' => $alurTerima?->petugas_aktual ? 'Petugas: ' . $alurTerima->petugas_aktual : 'Pemeriksaan mutu & lot bahan baku',
                        'is_milestone' => false,
                    ],
                    [
                        'no' => '2',
                        'judul' => '2. Pengolahan (Masak)',
                        'waktu' => $formatWaktuTahap($alurOlah, 'Belum selesai'),
                        'status' => $alurOlah?->status_tahap ?? 'belum_mulai',
                        'status_label' => $labelStatusTahap($alurOlah?->status_tahap ?? 'belum_mulai'),
                        'detail' => $matangCarbon
                            ? 'Matang terakhir ' . $matangCarbon->format('H:i') . ' WITA'
                            : ($alurOlah?->petugas_aktual ? 'Petugas: ' . $alurOlah->petugas_aktual : 'Pengolahan nasi, lauk & sayur'),
                        'is_milestone' => false,
                    ],
                    [
                        'no' => '3',
                        'judul' => '3. Selesai Kemas',
                        'waktu' => $formatWaktuTahap($alurKemas, 'Belum selesai'),
                        'status' => $alurKemas?->status_tahap ?? 'belum_mulai',
                        'status_label' => $labelStatusTahap($alurKemas?->status_tahap ?? 'belum_mulai'),
                        'detail' => $alurKemas?->porsi_terkemas
                            ? number_format((int) $alurKemas->porsi_terkemas, 0, ',', '.') . ' porsi terkemas'
                            : ($alurKemas?->petugas_aktual ? 'Petugas: ' . $alurKemas->petugas_aktual : 'Pemorsian Besar & Kecil'),
                        'is_milestone' => false,
                    ],
                    [
                        'no' => '4',
                        'judul' => '4. Pengantaran & Batas Aman',
                        'waktu' => $batasAman ? 'Konsumsi ≤ ' . $batasAman->format('H:i') . ' WITA' : 'Maks 4 jam pasca matang',
                        'status' => $alurDist?->status_tahap ?? 'belum_mulai',
                        'status_label' => $alurDist
                            ? 'Antar: ' . $labelStatusTahap($alurDist->status_tahap)
                            : 'Batas 4 Jam',
                        'detail' => $alurDist && $alurDist->waktu_selesai_aktual
                            ? 'Tiba ' . $alurDist->waktu_selesai_aktual->format('H:i') . ' WITA · ' . ($alurDist->petugas_aktual ?: 'Armada SPPG')
                            : 'Maks 4 jam pasca matang ke ' . $tujuanCount . ' sekolah',
                        'is_milestone' => true,
                    ],
                ];
            @endphp

            <section class="bg-[#0B1224] text-white rounded-[28px] p-6 sm:p-8 shadow-xl space-y-6 relative overflow-hidden">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <h3 class="text-sm sm:text-base font-extrabold text-white uppercase tracking-wider">
                            Status Pembuatan &amp; Pengantaran Real-Time
                        </h3>
                        <p class="text-xs text-slate-400 mt-1">
                            Timeline 4 tahap produksi &amp; pengantaran hingga batas aman konsumsi ({{ $doneStages }}/4 selesai)
                        </p>
                    </div>
                    <a href="{{ route('public.alur', ['menu_id' => $menu->id]) }}"
                       class="px-5 py-2.5 rounded-full bg-[#FFBD17] hover:brightness-95 text-[#0B1224] text-xs font-extrabold inline-flex items-center justify-center gap-1.5 transition shadow-lg shadow-[#FFBD17]/20 shrink-0">
                        <span>Lihat rincian ketertelusuran</span>
                        <span>&rarr;</span>
                    </a>
                </div>

                <!-- DESKTOP HORIZONTAL TIMELINE (lg+) -->
                <div class="hidden lg:block pt-2">
                    <div class="relative">
                        <!-- Continuous Connecting Rail -->
                        <div class="absolute top-5 left-[12.5%] right-[12.5%] h-1 bg-slate-800 rounded-full overflow-hidden">
                            <div class="h-full bg-gradient-to-r from-[#22C55E] via-[#4F2CF5] to-[#FFBD17] rounded-full transition-all duration-500"
                                 style="width: {{ $timelineFillPct }}%;"></div>
                        </div>

                        <div class="grid grid-cols-4 gap-4 relative z-10">
                            @foreach($timelineSteps as $step)
                                @php
                                    $st = $step['status'];
                                    $nodeClasses = match (true) {
                                        $step['is_milestone'] => 'bg-[#FFBD17] text-[#0B1224] ring-4 ring-[#FFBD17]/25',
                                        $st === 'selesai' => 'bg-[#22C55E] text-[#052E16] ring-4 ring-[#22C55E]/20',
                                        $st === 'terlambat' => 'bg-rose-500 text-white ring-4 ring-rose-500/25',
                                        $st === 'berlangsung' => 'bg-[#4F2CF5] text-white timeline-pulse ring-4 ring-[#4F2CF5]/30',
                                        default => 'bg-[#1E293B] text-slate-300 border border-slate-700',
                                    };
                                    $badgeClasses = match ($st) {
                                        'selesai' => $step['is_milestone'] ? 'bg-[#0B1224]/15 text-[#0B1224]' : 'bg-[#22C55E]/15 text-[#4ADE80] border border-[#22C55E]/30',
                                        'terlambat' => $step['is_milestone'] ? 'bg-rose-600 text-white' : 'bg-rose-500/20 text-rose-300 border border-rose-500/30',
                                        'berlangsung' => $step['is_milestone'] ? 'bg-[#4F2CF5] text-white' : 'bg-[#4F2CF5]/25 text-indigo-200 border border-indigo-400/30',
                                        default => $step['is_milestone'] ? 'bg-[#0B1224]/15 text-[#0B1224]' : 'bg-slate-800 text-slate-300 border border-slate-700',
                                    };
                                @endphp
                                <div class="flex flex-col items-center">
                                    <!-- Timeline Node -->
                                    <div class="w-10 h-10 rounded-full {{ $nodeClasses }} flex items-center justify-center font-black text-xs mb-4 shadow-md">
                                        @if($step['is_milestone'])
                                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 22h14"/><path d="M5 2h14"/><path d="M17 22v-4.172a2 2 0 0 0-.586-1.414L12 12l-4.414 4.414A2 2 0 0 0 7 17.828V22"/><path d="M7 2v4.172a2 2 0 0 0 .586 1.414L12 12l4.414-4.414A2 2 0 0 0 17 6.172V2"/></svg>
                                        @elseif($st === 'selesai')
                                            <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z" clip-rule="evenodd" /></svg>
                                        @else
                                            {{ $step['no'] }}
                                        @endif
                                    </div>

                                    <!-- Timeline Card -->
                                    <div class="w-full flex-1 rounded-2xl p-4 flex flex-col justify-between gap-2.5 {{ $step['is_milestone'] ? 'bg-[#FFBD17] text-[#0B1224] shadow-lg shadow-[#FFBD17]/15' : 'bg-[#161F38] border border-white/10 text-white' }}">
                                        <div class="flex items-start justify-between gap-2">
                                            <span class="text-xs font-extrabold leading-snug">{{ $step['judul'] }}</span>
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold shrink-0 {{ $badgeClasses }}">
                                                {{ $step['status_label'] }}
                                            </span>
                                        </div>

                                        <div class="text-sm font-black tabular-nums {{ $step['is_milestone'] ? 'text-[#0B1224]' : 'text-white' }}">
                                            {{ $step['waktu'] }}
                                        </div>

                                        <div class="text-[11px] leading-snug {{ $step['is_milestone'] ? 'text-[#0B1224]/80 font-semibold' : 'text-slate-400' }}">
                                            {{ $step['detail'] }}
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- MOBILE & TABLET VERTICAL TIMELINE (< lg) -->
                <div class="lg:hidden relative pl-7 space-y-4">
                    <div class="absolute left-[13px] top-3 bottom-3 w-0.5 bg-slate-800">
                        <div class="w-full bg-gradient-to-b from-[#22C55E] via-[#4F2CF5] to-[#FFBD17] transition-all duration-500"
                             style="height: {{ $timelineFillPct }}%;"></div>
                    </div>

                    @foreach($timelineSteps as $step)
                        @php
                            $st = $step['status'];
                            $dotClasses = match (true) {
                                $step['is_milestone'] => 'bg-[#FFBD17] text-[#0B1224] ring-4 ring-[#FFBD17]/25',
                                $st === 'selesai' => 'bg-[#22C55E] text-[#052E16]',
                                $st === 'terlambat' => 'bg-rose-500 text-white',
                                $st === 'berlangsung' => 'bg-[#4F2CF5] text-white timeline-pulse',
                                default => 'bg-[#1E293B] text-slate-300 border border-slate-600',
                            };
                            $badgeClasses = match ($st) {
                                'selesai' => $step['is_milestone'] ? 'bg-[#0B1224]/15 text-[#0B1224]' : 'bg-[#22C55E]/15 text-[#4ADE80] border border-[#22C55E]/30',
                                'terlambat' => $step['is_milestone'] ? 'bg-rose-600 text-white' : 'bg-rose-500/20 text-rose-300 border border-rose-500/30',
                                'berlangsung' => $step['is_milestone'] ? 'bg-[#4F2CF5] text-white' : 'bg-[#4F2CF5]/25 text-indigo-200 border border-indigo-400/30',
                                default => $step['is_milestone'] ? 'bg-[#0B1224]/15 text-[#0B1224]' : 'bg-slate-800 text-slate-300 border border-slate-700',
                            };
                        @endphp
                        <div class="relative">
                            <span class="absolute -left-7 top-4 w-7 h-7 rounded-full {{ $dotClasses }} flex items-center justify-center text-[11px] font-black shadow">
                                @if($st === 'selesai' && !$step['is_milestone'])
                                    ✓
                                @else
                                    {{ $step['no'] }}
                                @endif
                            </span>

                            <div class="rounded-2xl p-4 space-y-1.5 {{ $step['is_milestone'] ? 'bg-[#FFBD17] text-[#0B1224]' : 'bg-[#161F38] border border-white/10 text-white' }}">
                                <div class="flex items-center justify-between gap-2 flex-wrap">
                                    <span class="text-xs font-extrabold">{{ $step['judul'] }}</span>
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold {{ $badgeClasses }}">
                                        {{ $step['status_label'] }}
                                    </span>
                                </div>
                                <div class="text-sm font-black tabular-nums">{{ $step['waktu'] }}</div>
                                <div class="text-[11px] {{ $step['is_milestone'] ? 'text-[#0B1224]/80 font-semibold' : 'text-slate-400' }}">
                                    {{ $step['detail'] }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    </main>

    <!-- Footer Publik -->
    <footer class="border-t border-slate-200/80 bg-white py-6 px-4 text-center text-xs text-[#64748B]">
        <p class="font-bold text-[#0F172A]">Satuan Pelayanan Pemenuhan Gizi (SPPG) Ujung Lare &middot; Kota Parepare, Sulawesi Selatan</p>
        <p class="text-[11px] text-[#64748B] mt-1">Dikelola sejalan dengan UU Keterbukaan Informasi Publik (UU No. 14 Tahun 2008) &amp; Petunjuk Teknis Badan Gizi Nasional.</p>
    </footer>

    @if($menu)
    <script>
        function pilihLokasiSekolah(idx, nama, alamat, embedUrl, gmapsUrl, routeUrl) {
            const iframe = document.getElementById('gmaps-school-iframe');
            const nameEl = document.getElementById('gmaps-active-name');
            const addrEl = document.getElementById('gmaps-active-address');
            const openEl = document.getElementById('gmaps-open-link');
            const routeEl = document.getElementById('gmaps-route-link');

            if (iframe && embedUrl) iframe.src = embedUrl;
            if (nameEl) nameEl.textContent = nama || '';
            if (addrEl) addrEl.textContent = alamat || '';
            if (openEl && gmapsUrl) openEl.href = gmapsUrl;
            if (routeEl && routeUrl) routeEl.href = routeUrl;

            document.querySelectorAll('.gmaps-pill').forEach(btn => {
                btn.className = 'gmaps-pill px-3 py-1.5 rounded-full text-[11px] font-bold bg-[#F1F5F9] text-[#475569] hover:text-[#0F172A] transition whitespace-nowrap cursor-pointer border-0';
            });

            const activePill = idx === -1
                ? document.getElementById('gmaps-pill-sppg')
                : document.getElementById('gmaps-pill-' + idx);
            if (activePill) {
                activePill.className = 'gmaps-pill px-3 py-1.5 rounded-full text-[11px] font-bold bg-[#4F2CF5] text-white shadow-sm transition whitespace-nowrap cursor-pointer border-0';
            }

            document.querySelectorAll('.school-card').forEach(card => {
                card.className = 'school-card cursor-pointer p-3.5 rounded-2xl border transition flex items-center justify-between gap-3 bg-[#F8FAFC] hover:bg-[#F3F5FD] border-slate-200/60';
            });
            if (idx >= 0) {
                const activeCard = document.getElementById('school-card-' + idx);
                if (activeCard) {
                    activeCard.className = 'school-card cursor-pointer p-3.5 rounded-2xl border transition flex items-center justify-between gap-3 bg-[#F3F5FD] border-[#4F2CF5]/40 shadow-sm';
                }
            }
        }

        function pilihPorsiPublik(tipe) {
            const gBesar = document.getElementById('grid-gizi-besar');
            const gKecil = document.getElementById('grid-gizi-kecil');
            const bBesar = document.getElementById('btn-porsi-besar');
            const bKecil = document.getElementById('btn-porsi-kecil');
            const sub = document.getElementById('gizi-porsi-subtitle');
            if (!gBesar || !gKecil) return;

            const isKecil = tipe === 'kecil';
            gBesar.classList.toggle('hidden', isKecil);
            gKecil.classList.toggle('hidden', !isKecil);

            if (isKecil) {
                bKecil.className = 'px-4 py-1.5 rounded-full text-xs font-extrabold bg-[#4F2CF5] text-white shadow-sm transition cursor-pointer border-0';
                bBesar.className = 'px-4 py-1.5 rounded-full text-xs font-bold bg-transparent text-[#475569] hover:text-[#0F172A] transition cursor-pointer border-0';
                if (sub) sub.innerHTML = 'Porsi Kecil &middot; Basis rujukan 100g TKPI';
            } else {
                bBesar.className = 'px-4 py-1.5 rounded-full text-xs font-extrabold bg-[#4F2CF5] text-white shadow-sm transition cursor-pointer border-0';
                bKecil.className = 'px-4 py-1.5 rounded-full text-xs font-bold bg-transparent text-[#475569] hover:text-[#0F172A] transition cursor-pointer border-0';
                if (sub) sub.innerHTML = 'Porsi Besar &middot; Basis rujukan 100g TKPI';
            }
        }

        (function initCountdownAman() {
            const matangIso = @json($matangCarbon ? $matangCarbon->toIso8601String() : null);
            const batasIso = @json($batasAman ? $batasAman->toIso8601String() : null);
            const badgeEl = document.getElementById('aman-status-badge');
            const textEl = document.getElementById('aman-countdown-text');
            const captionEl = document.getElementById('aman-ring-caption');
            const ringEl = document.getElementById('aman-ring-progress');
            if (!badgeEl || !textEl || !ringEl) return;

            const circumference = 2 * Math.PI * 76; // 477.52

            if (!matangIso || !batasIso) {
                badgeEl.textContent = 'MENUNGGU';
                badgeEl.className = 'px-3.5 py-1 rounded-full bg-white/15 text-white text-[11px] font-extrabold tracking-wide';
                textEl.textContent = '--:--:--';
                ringEl.style.strokeDashoffset = circumference * 0.75;
                ringEl.style.stroke = '#FFBD17';
                return;
            }

            const matangMs = new Date(matangIso).getTime();
            const batasMs = new Date(batasIso).getTime();
            const totalWindowMs = 4 * 3600 * 1000;

            function pad(n) {
                return String(Math.floor(n)).padStart(2, '0');
            }

            function tick() {
                const nowMs = Date.now();
                const remainingMs = batasMs - nowMs;
                const elapsedMs = nowMs - matangMs;

                if (remainingMs <= 0) {
                    textEl.textContent = '00:00:00';
                    if (captionEl) captionEl.textContent = 'Batas aman terlewati';
                    badgeEl.textContent = 'LEWAT BATAS';
                    badgeEl.className = 'px-3.5 py-1 rounded-full bg-rose-500 text-white text-[11px] font-extrabold tracking-wide shadow-sm';
                    ringEl.style.stroke = '#F43F5E';
                    ringEl.style.strokeDashoffset = circumference;
                    return;
                }

                const totalSec = Math.floor(remainingMs / 1000);
                const hrs = Math.floor(totalSec / 3600);
                const mins = Math.floor((totalSec % 3600) / 60);
                const secs = totalSec % 60;
                textEl.textContent = `${pad(hrs)}:${pad(mins)}:${pad(secs)}`;

                const ratio = Math.max(0, Math.min(1, remainingMs / totalWindowMs));
                ringEl.style.strokeDashoffset = (circumference * (1 - ratio)).toFixed(2);

                if (elapsedMs > 2 * 3600 * 1000) {
                    badgeEl.textContent = 'SEGERA MAKAN';
                    badgeEl.className = 'px-3.5 py-1 rounded-full bg-[#FFBD17] text-[#0B1224] text-[11px] font-extrabold tracking-wide shadow-sm';
                    ringEl.style.stroke = '#FFBD17';
                } else {
                    badgeEl.textContent = 'AMAN';
                    badgeEl.className = 'px-3.5 py-1 rounded-full bg-[#22C55E] text-[#052E16] text-[11px] font-extrabold tracking-wide shadow-sm';
                    ringEl.style.stroke = '#22C55E';
                }
            }

            tick();
            setInterval(tick, 1000);
        })();
    </script>
    @endif
</body>
</html>
