<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Warung Rasa Nusantara | Menu Restoran</title>
    <meta name="description" content="Daftar menu Warung Rasa Nusantara lengkap dengan harga dan level pedas.">
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,700&family=Figtree:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <style>
        .site-nav{background:var(--chili);}
        .site-nav .navbar-brand{font-family:'Bricolage Grotesque',sans-serif;font-weight:700;color:#fff;font-size:1.3rem}
        .site-nav .nav-link{color:rgba(255,255,255,.88)}
        .site-nav .nav-link:hover{color:#fff}
        .hero{background:var(--chili);color:#fff;padding:3rem 0 4.5rem;
            background-image:repeating-linear-gradient(135deg,rgba(255,255,255,.05) 0 2px,transparent 2px 22px)}
        .hero h1{font-size:clamp(2.4rem,6vw,4.6rem);line-height:1.02;font-weight:700;max-width:13ch}
        .hero p.lead{max-width:46ch;opacity:.9}
        .heat-meter{display:flex;gap:.4rem;flex-wrap:wrap;margin-top:1.8rem}
        .heat-meter button{border:2px solid rgba(255,255,255,.55);background:transparent;color:#fff;border-radius:.6rem;
            padding:.55rem .95rem;font-weight:600;display:flex;align-items:center;gap:.5rem;transition:background .15s,color .15s}
        .heat-meter button:hover{background:rgba(255,255,255,.15)}
        .heat-meter button.active{background:#fff;color:var(--chili-dark);border-color:#fff}
        .heat-meter .bar{display:inline-flex;gap:2px;align-items:flex-end;height:14px}
        .heat-meter .bar i{display:block;width:4px;background:currentColor;border-radius:1px;opacity:.28}
        .heat-meter .bar i.on{opacity:1}
        .hero-card{background:#fff;color:var(--ink);border-radius:1rem;overflow:hidden;box-shadow:0 20px 40px -20px rgba(0,0,0,.45);transform:rotate(1.5deg)}
        .hero-card img{width:100%;aspect-ratio:4/3;object-fit:cover;display:block}
        .hero-card .body{padding:1rem 1.2rem 1.2rem}
        .section-menu{padding:3.5rem 0}
        .toolbar{display:flex;gap:1rem;flex-wrap:wrap;align-items:center;justify-content:space-between;margin-bottom:1.6rem}
        .cat-tabs{display:flex;gap:.4rem;flex-wrap:wrap}
        .cat-tabs button{border:1px solid var(--line);background:#fff;border-radius:999px;padding:.4rem 1rem;font-weight:500;color:var(--ink)}
        .cat-tabs button.active{background:var(--ink);border-color:var(--ink);color:#fff}
        .menu-card{background:#fff;border:1px solid var(--line);border-radius:.9rem;overflow:hidden;height:100%;display:flex;flex-direction:column;cursor:pointer;text-align:left;width:100%;padding:0}
        .menu-card:hover{border-color:var(--chili)}
        .menu-card img{width:100%;aspect-ratio:4/3;object-fit:cover}
        .menu-card .body{padding:1rem 1.1rem 1.2rem;display:flex;flex-direction:column;gap:.45rem;flex:1}
        .menu-card .kat{font-size:.82rem;color:var(--muted)}
        .menu-card .nama{font-family:'Bricolage Grotesque',sans-serif;font-size:1.15rem;font-weight:600;line-height:1.2}
        .menu-card .desk{color:var(--muted);font-size:.92rem;flex:1}
        .menu-card .harga{font-weight:700;font-size:1.05rem}
        .about{background:var(--sand);padding:3rem 0}
        footer.site-foot{background:#241c17;color:#b9ada0;padding:2rem 0;font-size:.9rem}
        .hidden-card{display:none!important}
        @media (prefers-reduced-motion:no-preference){.hero-card{transition:transform .25s}.hero-card:hover{transform:rotate(0)}}
    </style>
</head>
<body>

<nav class="navbar navbar-expand-md site-nav navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="#">Warung Rasa Nusantara</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-label="Menu navigasi"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav ms-auto align-items-md-center gap-md-2">
                <li class="nav-item"><a class="nav-link" href="#menu">Menu</a></li>
                <li class="nav-item"><a class="nav-link" href="#tentang">Tentang</a></li>
                <li class="nav-item"><a class="btn btn-light btn-sm ms-md-2" href="{{ route('login') }}"><i class="bi bi-person"></i> Masuk admin</a></li>
            </ul>
        </div>
    </div>
</nav>

@php
    $unggulan = $menus->sortByDesc('level_index')->first();
@endphp

<header class="hero">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <h1>Seberapa pedas hari ini?</h1>
                <p class="lead mt-3">Pilih level pedasmu, kami tampilkan menu yang cocok. Dari yang menenangkan sampai yang bikin berkeringat.</p>
                <div class="heat-meter" id="heatMeter" role="group" aria-label="Filter level pedas">
                    <button type="button" class="active" data-level="Semua">Semua</button>
                    @foreach ($levels as $i => $l)
                        <button type="button" data-level="{{ $l }}">
                            <span class="bar" aria-hidden="true">
                                @for ($b = 0; $b < 3; $b++)<i class="{{ $b < $i ? 'on' : '' }}" style="height:{{ 6 + $b * 4 }}px"></i>@endfor
                            </span>
                            {{ $l }}
                        </button>
                    @endforeach
                </div>
                <a href="#menu" class="btn btn-light btn-lg mt-4 fw-semibold">Lihat menu</a>
            </div>
            <div class="col-lg-5">
                @if ($unggulan)
                <div class="hero-card">
                    <img src="{{ $unggulan->gambar_url }}" alt="{{ $unggulan->nama_menu }}">
                    <div class="body">
                        <div class="small text-muted">Paling berani minggu ini</div>
                        <div class="display-font fs-4 fw-semibold">{{ $unggulan->nama_menu }}</div>
                        <div class="d-flex justify-content-between align-items-center mt-1">
                            <span class="heat heat-{{ $unggulan->level_index }}">{{ $unggulan->level_pedas }}</span>
                            <strong>{{ $unggulan->harga_rupiah }}</strong>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</header>

<section class="section-menu" id="menu">
    <div class="container">
        <div class="toolbar">
            <div>
                <h2 class="mb-0">Daftar menu</h2>
                <div class="text-muted" id="hasilInfo">{{ $total }} menu tersedia</div>
            </div>
            <div class="input-group" style="max-width:300px">
                <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                <input type="search" id="cari" class="form-control" placeholder="Cari nama menu" aria-label="Cari nama menu">
            </div>
        </div>

        <div class="cat-tabs mb-4" id="catTabs">
            <button type="button" class="active" data-kat="Semua">Semua</button>
            @foreach ($kategori as $k)
                <button type="button" data-kat="{{ $k }}">{{ $k }}</button>
            @endforeach
        </div>

        <div class="row g-4" id="grid">
            @foreach ($menus as $m)
            <div class="col-sm-6 col-lg-4 col-xl-3 item" data-kat="{{ $m->kategori }}" data-level="{{ $m->level_pedas }}" data-nama="{{ strtolower($m->nama_menu) }}">
                <button type="button" class="menu-card btn-detail"
                        data-bs-toggle="modal" data-bs-target="#detailModal"
                        data-nama="{{ $m->nama_menu }}" data-kat="{{ $m->kategori }}" data-harga="{{ $m->harga_rupiah }}"
                        data-desk="{{ $m->deskripsi }}" data-gambar="{{ $m->gambar_url }}"
                        data-level="{{ $m->level_pedas }}" data-idx="{{ $m->level_index }}">
                    <img src="{{ $m->gambar_url }}" alt="{{ $m->nama_menu }}" loading="lazy">
                    <span class="body">
                        <span class="kat">{{ $m->kategori }}</span>
                        <span class="nama">{{ $m->nama_menu }}</span>
                        <span class="desk">{{ \Illuminate\Support\Str::limit($m->deskripsi, 80) }}</span>
                        <span class="d-flex justify-content-between align-items-center">
                            <span class="harga">{{ $m->harga_rupiah }}</span>
                            <span class="heat heat-{{ $m->level_index }}">{{ $m->level_pedas }}</span>
                        </span>
                    </span>
                </button>
            </div>
            @endforeach
        </div>

        <div id="kosong" class="text-center py-5 d-none">
            <h3 class="h5">Tidak ada menu yang cocok</h3>
            <p class="text-muted">Coba ganti kategori, level pedas, atau kata kunci pencarian.</p>
            <button class="btn btn-outline-chili" id="reset">Tampilkan semua menu</button>
        </div>
        @if ($total === 0)
            <div class="text-center py-5"><p class="text-muted">Menu belum tersedia. Silakan kembali lagi nanti.</p></div>
        @endif
    </div>
</section>

<section class="about" id="tentang">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-lg-6">
                <h2>Masakan rumahan, bumbu dari dapur sendiri</h2>
            </div>
            <div class="col-lg-6">
                <p class="mb-0">Setiap menu dimasak saat dipesan dengan bumbu yang diracik setiap pagi. Tidak yakin dengan level pedasnya? Pilih satu tingkat di bawah dulu, tambah sambal sesuai selera.</p>
            </div>
        </div>
    </div>
</section>

<footer class="site-foot">
    <div class="container d-flex flex-wrap justify-content-between gap-2">
        <span>&copy; {{ date('Y') }} Warung Rasa Nusantara</span>
        <span>Rekayasa Web | Sistem Informasi UNPAM</span>
    </div>
</footer>

<!-- Modal detail -->
<div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="mNama" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content overflow-hidden">
            <div class="row g-0">
                <div class="col-md-6"><img id="mGambar" src="" alt="" style="width:100%;height:100%;min-height:240px;object-fit:cover"></div>
                <div class="col-md-6 p-4 d-flex flex-column">
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    <div class="text-muted small" id="mKat"></div>
                    <h3 id="mNama" class="mb-2"></h3>
                    <p id="mDesk" class="text-muted flex-grow-1"></p>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fs-4 fw-bold" id="mHarga"></span>
                        <span class="heat" id="mLevel"></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
(function () {
    const state = { kat: 'Semua', level: 'Semua', q: '' };
    const items = Array.from(document.querySelectorAll('#grid .item'));
    const info = document.getElementById('hasilInfo');
    const kosong = document.getElementById('kosong');

    function render() {
        let n = 0;
        items.forEach(el => {
            const ok = (state.kat === 'Semua' || el.dataset.kat === state.kat)
                    && (state.level === 'Semua' || el.dataset.level === state.level)
                    && el.dataset.nama.includes(state.q);
            el.classList.toggle('hidden-card', !ok);
            if (ok) n++;
        });
        info.textContent = n + ' menu ditampilkan';
        kosong.classList.toggle('d-none', n !== 0 || items.length === 0);
    }

    function bind(groupId, key, attr) {
        const group = document.getElementById(groupId);
        group.addEventListener('click', e => {
            const btn = e.target.closest('button');
            if (!btn) return;
            group.querySelectorAll('button').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            state[key] = btn.dataset[attr];
            render();
        });
    }
    bind('catTabs', 'kat', 'kat');
    bind('heatMeter', 'level', 'level');

    document.getElementById('heatMeter').addEventListener('click', e => {
        if (e.target.closest('button')) document.getElementById('menu').scrollIntoView({ behavior: 'smooth' });
    });
    document.getElementById('cari').addEventListener('input', e => { state.q = e.target.value.trim().toLowerCase(); render(); });
    document.getElementById('reset').addEventListener('click', () => {
        state.kat = 'Semua'; state.level = 'Semua'; state.q = '';
        document.getElementById('cari').value = '';
        document.querySelectorAll('#catTabs button, #heatMeter button').forEach(b => b.classList.toggle('active', b.dataset.kat === 'Semua' || b.dataset.level === 'Semua'));
        render();
    });

    document.getElementById('detailModal').addEventListener('show.bs.modal', e => {
        const d = e.relatedTarget.dataset;
        document.getElementById('mGambar').src = d.gambar;
        document.getElementById('mGambar').alt = d.nama;
        document.getElementById('mKat').textContent = d.kat;
        document.getElementById('mNama').textContent = d.nama;
        document.getElementById('mDesk').textContent = d.desk;
        document.getElementById('mHarga').textContent = d.harga;
        const lv = document.getElementById('mLevel');
        lv.textContent = d.level;
        lv.className = 'heat heat-' + d.idx;
    });
})();
</script>
</body>
</html>
