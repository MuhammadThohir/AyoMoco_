<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AYOMOCO - Inventory Perpustakaan</title>
    <link rel="stylesheet" href="css/style.css">


    
</head>

<style>
    /* Perkecil tabel khusus menu Data Buku agar muat 1 layar */
    .books-compact-card {
        padding: 18px 16px !important;
    }

    .books-compact-wrap {
        width: 100% !important;
        overflow-x: auto !important;
    }

    table.books-compact-table {
        width: 100% !important;
        min-width: 0 !important;
        table-layout: auto !important;
        border-collapse: collapse !important;
    }

    table.books-compact-table th,
    table.books-compact-table td {
        font-size: 12px !important;
        line-height: 1.35 !important;
        padding: 8px 6px !important;
        white-space: normal !important;
        overflow-wrap: break-word !important;
        vertical-align: middle !important;
    }

    table.books-compact-table th {
        font-size: 11.5px !important;
        line-height: 1.25 !important;
        font-weight: 600 !important;
    }

    /* Kolom No. tetap ramping */
    table.books-compact-table th:first-child,
    table.books-compact-table td:first-child:not([colspan]) {
        width: 34px !important;
        text-align: center !important;
        padding-left: 4px !important;
        padding-right: 4px !important;
    }

    /* Kolom terakhir (Aksi) rapi dan tidak terpotong */
    table.books-compact-table th:last-child,
    table.books-compact-table td:last-child:not([colspan]) {
        text-align: center !important;
        white-space: nowrap !important;
    }

    /* Perkecil badge stok dan tombol aksi di dalam tabel buku */
    table.books-compact-table .stock-badge {
        font-size: 11px !important;
        padding: 3px 7px !important;
        white-space: nowrap !important;
    }

    table.books-compact-table button,
    table.books-compact-table a {
        font-size: 11px !important;
        padding: 4px 8px !important;
        margin: 1px 2px !important;
        white-space: nowrap !important;
    }
</style>

<style>
    /* Rapikan padding kartu khusus tabel Buku & Peminjaman */
    .books-compact-card {
        padding: 16px 14px !important;
    }

    .books-compact-wrap {
        width: 100% !important;
        max-width: 100% !important;
        overflow-x: auto !important;
    }

    /* Gaya ringkas bersama untuk Data Buku & Peminjaman */
    body table.books-compact-table,
    body table.loans-compact-table {
        width: 100% !important;
        min-width: 0 !important;
        max-width: 100% !important;
        table-layout: auto !important;
        border-collapse: collapse !important;
    }

    body table.books-compact-table th,
    body table.books-compact-table td,
    body table.loans-compact-table th,
    body table.loans-compact-table td {
        font-size: 11.5px !important;
        line-height: 1.3 !important;
        padding: 7px 5px !important;
        white-space: normal !important;
        overflow-wrap: break-word !important;
        vertical-align: middle !important;
    }

    body table.books-compact-table th,
    body table.loans-compact-table th {
        font-size: 11px !important;
        line-height: 1.25 !important;
        font-weight: 600 !important;
    }

    /* Kolom No. ramping dan rata tengah */
    body table.books-compact-table th:first-child,
    body table.books-compact-table td:first-child:not([colspan]),
    body table.loans-compact-table th:first-child,
    body table.loans-compact-table td:first-child:not([colspan]) {
        width: 32px !important;
        text-align: center !important;
        padding-left: 3px !important;
        padding-right: 3px !important;
    }

    /* Kolom Aksi rata tengah */
    body table.books-compact-table th:last-child,
    body table.books-compact-table td:last-child:not([colspan]),
    body table.loans-compact-table th:last-child,
    body table.loans-compact-table td:last-child:not([colspan]) {
        text-align: center !important;
        white-space: nowrap !important;
    }

    body table.books-compact-table .stock-badge {
        font-size: 10.5px !important;
        padding: 3px 6px !important;
        white-space: nowrap !important;
    }

    body table.books-compact-table button,
    body table.books-compact-table a {
        font-size: 11px !important;
        padding: 4px 6px !important;
        margin: 1px 2px !important;
        line-height: 1.2 !important;
        white-space: nowrap !important;
    }

    /* Penyesuaian ekstra khusus menu Peminjaman supaya Hapus muat lega */
    body table.loans-compact-table th:nth-child(2),
    body table.loans-compact-table td:nth-child(2) {
        max-width: 110px !important;
    }

    body table.loans-compact-table th:nth-child(3),
    body table.loans-compact-table td:nth-child(3) {
        max-width: 165px !important;
    }

    body table.loans-compact-table th:nth-child(4),
    body table.loans-compact-table td:nth-child(4),
    body table.loans-compact-table th:nth-child(5),
    body table.loans-compact-table td:nth-child(5) {
        font-size: 10.5px !important;
        white-space: nowrap !important;
        padding-left: 4px !important;
        padding-right: 4px !important;
    }

    body table.loans-compact-table th:nth-child(6),
    body table.loans-compact-table td:nth-child(6) {
        text-align: center !important;
        padding-left: 4px !important;
        padding-right: 4px !important;
    }

    body table.loans-compact-table td:nth-child(6) span {
        font-size: 10.5px !important;
        padding: 3px 7px !important;
        white-space: nowrap !important;
    }

    body table.loans-compact-table th:last-child,
    body table.loans-compact-table td:last-child:not([colspan]) {
        width: 1% !important;
        padding-left: 4px !important;
        padding-right: 4px !important;
    }

    body table.loans-compact-table td:last-child button {
        font-size: 10.5px !important;
        padding: 4px 6px !important;
        margin: 0 2px 0 0 !important;
        line-height: 1.2 !important;
        white-space: nowrap !important;
    }

    body table.loans-compact-table td:last-child button:last-child {
        margin-right: 0 !important;
    }
</style>

<script>
    (function () {
        function compactTables() {
            document.querySelectorAll("table").forEach((table) => {
                const headerText = (table.querySelector("thead")?.textContent || "")
                    .replace(/\s+/g, " ")
                    .trim()
                    .toLowerCase();

                const isBooksTable =
                    headerText.includes("judul buku") &&
                    headerText.includes("penulis");

                const isLoansTable =
                    Boolean(table.querySelector("#loansTableBody")) ||
                    (headerText.includes("anggota") && headerText.includes("tgl pinjam"));

                if (!isBooksTable && !isLoansTable) return;

                if (isBooksTable && !table.classList.contains("books-compact-table")) {
                    table.classList.add("books-compact-table");
                }

                if (isLoansTable && !table.classList.contains("loans-compact-table")) {
                    table.classList.add("loans-compact-table");
                }

                const wrap = table.parentElement;
                if (wrap && !wrap.classList.contains("books-compact-wrap")) {
                    wrap.classList.add("books-compact-wrap");
                }

                const card = table.closest(".card, .table-card, .section-card, .panel");
                if (card && !card.classList.contains("books-compact-card")) {
                    card.classList.add("books-compact-card");
                }
            });
        }

        document.addEventListener("DOMContentLoaded", compactTables);
        window.addEventListener("hashchange", () => setTimeout(compactTables, 80));

        if (document.body) {
            const observer = new MutationObserver(() => compactTables());
            observer.observe(document.body, { childList: true, subtree: true });
        }

        compactTables();
    })();
</script>

<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="brand">
            <span class="brand-icon"></span>
            <div class="ayomoco-brand">
    <div class="ayomoco-logo" aria-hidden="true">
        <svg viewBox="0 0 64 48" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round">
            <path d="M32 10C26 6 16 6 8 9v30c8-3 18-3 24 1 6-4 16-4 24-1V9c-8-3-18-3-24 1z"/>
            <line x1="32" y1="10" x2="32" y2="40"/>
        </svg>
    </div>
    <div class="ayomoco-brand-text">
        <div class="ayomoco-title">AYO<span>MOCO</span></div>
        <div class="ayomoco-subtitle">
            <span class="ayomoco-dot"></span>
            Library Inventory
        </div>
    </div>
</div>

<style>
    .ayomoco-brand {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 4px 2px 18px;
        margin-bottom: 18px;
        border-bottom: 1px solid rgba(148, 163, 184, 0.16);
        cursor: default;
    }

    .ayomoco-logo {
        width: 42px;
        height: 42px;
        flex-shrink: 0;
        border-radius: 12px;
        display: grid;
        place-items: center;
        color: #ffffff;
        background: linear-gradient(135deg, #2f5bea 0%, #38bdf8 100%);
        box-shadow: 0 8px 18px rgba(47, 91, 234, 0.42), inset 0 1px 0 rgba(255, 255, 255, 0.3);
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }

    .ayomoco-logo svg {
        width: 24px;
        height: 19px;
        display: block;
    }

    .ayomoco-brand:hover .ayomoco-logo {
        transform: translateY(-2px) rotate(-4deg);
        box-shadow: 0 10px 22px rgba(56, 189, 248, 0.45), inset 0 1px 0 rgba(255, 255, 255, 0.35);
    }

    .ayomoco-brand-text {
        display: flex;
        flex-direction: column;
        gap: 3px;
        min-width: 0;
    }

    .ayomoco-title {
        font-size: 20px;
        font-weight: 800;
        line-height: 1.05;
        letter-spacing: 0.8px;
        color: #ffffff;
    }

    .ayomoco-title span {
        background: linear-gradient(90deg, #60a5fa 0%, #38bdf8 100%);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }

    .ayomoco-subtitle {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 10px;
        font-weight: 600;
        letter-spacing: 1.2px;
        text-transform: uppercase;
        color: #93c5fd;
        white-space: nowrap;
    }

    .ayomoco-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #38bdf8;
        box-shadow: 0 0 8px #38bdf8;
        animation: ayomocoPulse 2.4s ease-in-out infinite;
        flex-shrink: 0;
    }

    @keyframes ayomocoPulse {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.45; transform: scale(0.8); }
    }

    @media (prefers-reduced-motion: reduce) {
        .ayomoco-dot {
            animation: none !important;
        }
    }
</style>
        </div>

        <nav class="navigation">
            <p class="nav-label">MENU UTAMA</p>

            <a href="#" class="nav-link active">
                <span>▦</span> Dashboard
            </a>

            <a href="#books" class="nav-link">
                <span>📖</span> Data Buku
            </a>

            <a href="#" class="nav-link">
                <span>🏷️</span> Kategori
            </a>

            <a href="#" class="nav-link">
                <span>👥</span> Anggota
            </a>

            <a href="#" class="nav-link">
                <span>📋</span> Peminjaman
            </a>

           <a href="#returns" class="nav-link" data-route="returns">
    <span>↩️</span> Pengembalian
</a>
        </nav>

        <div class="sidebar-footer">
            <p>AYOMOCO</p>
            <small>Sistem Inventory Perpustakaan</small>
        </div>
     
    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">

    <header class="topbar">
        <div>
            <h2 id="pageTitle">Dashboard</h2>
            <p id="pageDescription">
                Selamat datang di sistem inventory perpustakaan.
            </p>
        </div>

       @php
            $userName = session('user.name') ?: 'Administrator';
            $userEmail = session('user.email');
            $userRole = ucfirst(session('user.role') ?: 'Admin');
            $userInitial = mb_strtoupper(mb_substr(trim($userName), 0, 1)) ?: 'A';
        @endphp

        <div class="admin-menu-wrapper" id="adminProfileMenu">
            <div
                class="user-profile admin-menu-trigger"
                id="adminProfileToggle"
                role="button"
                tabindex="0"
                aria-expanded="false">
                <div class="avatar">{{ $userInitial }}</div>
                <div>
                    <strong>{{ $userName }}</strong>
                    <small>{{ $userRole }}</small>
                </div>
                <span class="admin-menu-caret">▾</span>
            </div>

            <div class="admin-menu-dropdown" id="adminProfileDropdown" style="min-width:230px;max-width:280px;">
                <div style="padding:8px 10px 10px;margin-bottom:6px;border-bottom:1px solid #e2e8f0;">
                    <div style="font-size:11px;color:#64748b;margin-bottom:2px;">Masuk sebagai</div>
                    <div style="font-size:14px;font-weight:700;color:#0f172a;line-height:1.3;overflow-wrap:anywhere;">{{ $userName }}</div>
                    @if ($userEmail)
                        <div style="font-size:12px;color:#64748b;margin-top:2px;overflow-wrap:anywhere;">{{ $userEmail }}</div>
                    @endif
                </div>

                <form method="POST" action="/logout">
                    @csrf
                    <button type="submit">Keluar</button>
                </form>
            </div>
        </div>
    </header>

    <style>
    /* Sembunyikan judul "Dashboard" & "Selamat datang..." lalu rapatkan header ke atas */
    header:has(#adminProfileMenu) {
        display: flex !important;
        justify-content: flex-end !important;
        align-items: center !important;
        margin-top: -12px !important;
        margin-bottom: 10px !important;
        padding: 0 !important;
        min-height: 0 !important;
        border-bottom: none !important;
        overflow: visible !important;
    }

    header:has(#adminProfileMenu) > :not(#adminProfileMenu):not(:has(#adminProfileMenu)):not(style):not(script) {
        display: none !important;
    }
</style>

    <style>
        .admin-menu-wrapper {
            position: relative;
            display: inline-block;
        }

        .admin-menu-trigger {
            display: flex;
            align-items: center;
            cursor: pointer;
            padding: 6px 10px;
            border-radius: 10px;
            transition: background-color 0.15s ease;
            user-select: none;
        }

        .admin-menu-trigger:hover {
            background-color: #f1f5f9;
        }

        .admin-menu-caret {
            font-size: 12px;
            color: #64748b;
            margin-left: 6px;
            transition: transform 0.15s ease;
        }

        .admin-menu-wrapper.open .admin-menu-caret {
            transform: rotate(180deg);
        }

        .admin-menu-dropdown {
            display: none;
            position: absolute;
            top: calc(100% + 8px);
            right: 0;
            min-width: 220px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.12);
            padding: 8px;
            z-index: 1000;
        }

        .admin-menu-wrapper.open .admin-menu-dropdown {
            display: block;
        }

        .admin-menu-dropdown form {
            margin: 0;
        }

        .admin-menu-dropdown button {
            width: 100%;
            display: block;
            text-align: left;
            padding: 9px 12px;
            border: none;
            border-radius: 8px;
            background: transparent;
            color: #dc2626;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.15s ease;
        }

        .admin-menu-dropdown button:hover {
            background: #fef2f2;
        }
    </style>

    <script>
        if (!window.__adminProfileMenuBound) {
            window.__adminProfileMenuBound = true;

            document.addEventListener("click", (event) => {
                const menu = document.getElementById("adminProfileMenu");
                const toggle = document.getElementById("adminProfileToggle");
                if (!menu || !toggle) return;

                if (toggle.contains(event.target)) {
                    const isOpen = menu.classList.toggle("open");
                    toggle.setAttribute("aria-expanded", String(isOpen));
                    return;
                }

                if (!menu.contains(event.target)) {
                    menu.classList.remove("open");
                    toggle.setAttribute("aria-expanded", "false");
                }
            });

            document.addEventListener("keydown", (event) => {
                const menu = document.getElementById("adminProfileMenu");
                const toggle = document.getElementById("adminProfileToggle");
                if (!menu || !toggle) return;

                if (event.key === "Escape") {
                    menu.classList.remove("open");
                    toggle.setAttribute("aria-expanded", "false");
                } else if (
                    (event.key === "Enter" || event.key === " ") &&
                    document.activeElement === toggle
                ) {
                    event.preventDefault();
                    const isOpen = menu.classList.toggle("open");
                    toggle.setAttribute("aria-expanded", String(isOpen));
                }
            });
        }
    </script>

    <div id="pageContent">

        <header class="topbar">
           

          
        </header>

        <div class="ayomoco-hero">
    <div class="ayomoco-hero-content">
        <span class="ayomoco-hero-badge">
            <span class="ayomoco-hero-dot"></span>
            AYOMOCO &bull; Library Inventory
        </span>

      <h2 class="ayomoco-hero-title">
         Dashboard <span>AyoMoco</span>
     </h2>

        <p class="ayomoco-hero-desc">
            Pantau stok buku, catat peminjaman, dan kelola pengembalian dalam satu dashboard yang cepat dan rapi.
        </p>

        <div class="ayomoco-hero-chips">
            <span>Katalog Terpusat</span>
            <span>Sirkulasi Cepat</span>
            <span>Stok Terpantau</span>
        </div>
    </div>

    <div class="ayomoco-hero-visual" aria-hidden="true">
        <div class="ayomoco-hero-iconbox">
            <svg viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                <!-- Buku bawah (biru muda) -->
                <rect x="14" y="49" width="52" height="15" rx="4" fill="#38bdf8"/>
                <rect x="20" y="53" width="44" height="7" rx="2" fill="#e0f2fe"/>
                <path d="M18 49v15" stroke="#0284c7" stroke-width="2"/>
                <!-- Buku tengah (hijau segar) -->
                <rect x="18" y="33" width="46" height="15" rx="4" fill="#34d399"/>
                <rect x="24" y="37" width="38" height="7" rx="2" fill="#d1fae5"/>
                <path d="M22 33v15" stroke="#059669" stroke-width="2"/>
                <!-- Buku atas (oranye/emas hangat) -->
                <rect x="12" y="17" width="48" height="15" rx="4" fill="#fbbf24"/>
                <rect x="18" y="21" width="40" height="7" rx="2" fill="#fef3c7"/>
                <path d="M16 17v15" stroke="#d97706" stroke-width="2"/>
                <!-- Pita pembatas buku -->
                <path d="M48 21v12l3-2.5 3 2.5V21" fill="#ef4444"/>
            </svg>
        </div>
    </div>
</div>

<style>
    .ayomoco-hero,
    .ayomoco-hero * {
        box-sizing: border-box;
    }

    .ayomoco-hero {
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        padding: 26px 30px;
        margin-bottom: 22px;
        border-radius: 18px;
        color: #ffffff;
        background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 58%, #0ea5e9 100%);
        box-shadow: 0 14px 30px rgba(37, 99, 235, 0.24);
    }

    /* Aksen cahaya halus di background banner */
    .ayomoco-hero::before,
    .ayomoco-hero::after {
        content: "";
        position: absolute;
        border-radius: 50%;
        pointer-events: none;
    }

    .ayomoco-hero::before {
        width: 240px;
        height: 240px;
        top: -90px;
        right: -50px;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.2) 0%, rgba(255, 255, 255, 0) 70%);
    }

    .ayomoco-hero::after {
        width: 180px;
        height: 180px;
        bottom: -95px;
        left: 35%;
        background: radial-gradient(circle, rgba(125, 211, 252, 0.28) 0%, rgba(125, 211, 252, 0) 70%);
    }

    .ayomoco-hero-content {
        position: relative;
        z-index: 1;
        max-width: 580px;
    }

    .ayomoco-hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 5px 12px;
        margin-bottom: 12px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.22);
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.6px;
        text-transform: uppercase;
        color: #e0f2fe;
        backdrop-filter: blur(4px);
    }

    .ayomoco-hero-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #7dd3fc;
        box-shadow: 0 0 8px #7dd3fc;
    }

    .ayomoco-hero-title {
        margin: 0 0 8px;
        font-size: 26px;
        font-weight: 800;
        line-height: 1.2;
        letter-spacing: -0.3px;
        color: #ffffff;
    }

    .ayomoco-hero-title span {
        color: #bae6fd;
    }

    .ayomoco-hero-desc {
        margin: 0;
        font-size: 14px;
        line-height: 1.55;
        color: rgba(241, 245, 249, 0.92);
    }

    .ayomoco-hero-chips {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 15px;
    }

    .ayomoco-hero-chips span {
        padding: 4px 10px;
        border-radius: 8px;
        background: rgba(15, 23, 42, 0.18);
        border: 1px solid rgba(255, 255, 255, 0.16);
        font-size: 11.5px;
        font-weight: 500;
        color: #f0f9ff;
    }

    .ayomoco-hero-visual {
        position: relative;
        z-index: 1;
        flex-shrink: 0;
    }

    .ayomoco-hero-iconbox {
        width: 92px;
        height: 92px;
        border-radius: 22px;
        display: grid;
        place-items: center;
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.24);
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.18);
        animation: ayomocoHeroFloat 4s ease-in-out infinite;
    }

    .ayomoco-hero-iconbox svg {
        width: 64px;
        height: 64px;
        display: block;
    }

    @keyframes ayomocoHeroFloat {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-6px); }
    }

    @media (max-width: 640px) {
        .ayomoco-hero {
            flex-direction: column;
            align-items: flex-start;
            padding: 22px;
        }
        .ayomoco-hero-title {
            font-size: 22px;
        }
        .ayomoco-hero-visual {
            display: none;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .ayomoco-hero-iconbox {
            animation: none !important;
        }
    }
</style>

        <!-- STATISTICS -->
        <section class="statistics">
            <div class="stat-card">
                <div>
                    <p>Total Judul Buku</p>
                    <h2 id="totalBooks">0</h2>
                </div>
                <span class="stat-icon blue">📚</span>
            </div>

            <div class="stat-card">
                <div>
                    <p>Total Stok Buku</p>
                    <h2 id="totalStock">0</h2>
                </div>
                <span class="stat-icon green">📦</span>
            </div>

            <div class="stat-card">
                <div>
                    <p>Buku Tersedia</p>
                    <h2 id="availableStock">0</h2>
                </div>
                <span class="stat-icon orange">✓</span>
            </div>
        </section>

        <!-- DATA BUKU -->
        <section class="book-section" id="books">

           <div class="ayomoco-page-head">
    <div class="ayomoco-page-head-icon" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
            <line x1="8" y1="7" x2="16" y2="7"/>
            <line x1="8" y1="11" x2="14" y2="11"/>
        </svg>
    </div>

    <div class="ayomoco-page-head-text">
        <span class="ayomoco-page-head-badge">
            <span class="ayomoco-page-head-dot"></span>
            Katalog &bull; AYOMOCO
        </span>
        <h2 class="ayomoco-page-head-title">
            Data <span>Buku</span>
        </h2>
        <p class="ayomoco-page-head-desc">
            Kelola, cari, dan perbarui seluruh koleksi perpustakaan dalam satu katalog yang rapi dan terstruktur.
        </p>
    </div>
</div>

<style>
    .ayomoco-page-head,
    .ayomoco-page-head * {
        box-sizing: border-box;
    }

    .ayomoco-page-head {
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        gap: 15px;
        margin: 0 0 18px 0;
        padding: 15px 18px;
        border-radius: 14px;
        border: 1px solid #dbeafe;
        border-left: 4px solid #2563eb;
        background: linear-gradient(135deg, #eff6ff 0%, #f8fafc 65%, #f0f9ff 100%);
    }

    .ayomoco-page-head::after {
        content: "";
        position: absolute;
        width: 140px;
        height: 140px;
        right: -40px;
        top: -55px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(56, 189, 248, 0.2) 0%, rgba(56, 189, 248, 0) 70%);
        pointer-events: none;
    }

    .ayomoco-page-head-icon {
        position: relative;
        z-index: 1;
        width: 48px;
        height: 48px;
        flex-shrink: 0;
        border-radius: 13px;
        display: grid;
        place-items: center;
        color: #ffffff;
        background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 55%, #38bdf8 100%);
        box-shadow: 0 8px 18px rgba(37, 99, 235, 0.28), inset 0 1px 0 rgba(255, 255, 255, 0.3);
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }

    .ayomoco-page-head-icon svg {
        width: 24px;
        height: 24px;
        display: block;
    }

    .ayomoco-page-head:hover .ayomoco-page-head-icon {
        transform: translateY(-2px) rotate(-3deg);
        box-shadow: 0 10px 22px rgba(37, 99, 235, 0.35), inset 0 1px 0 rgba(255, 255, 255, 0.35);
    }

    .ayomoco-page-head-text {
        position: relative;
        z-index: 1;
        min-width: 0;
    }

    .ayomoco-page-head-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 2px 9px;
        margin-bottom: 5px;
        border-radius: 999px;
        background: #dbeafe;
        color: #1d4ed8;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.7px;
        text-transform: uppercase;
    }

    .ayomoco-page-head-dot {
        width: 5px;
        height: 5px;
        border-radius: 50%;
        background: #2563eb;
        box-shadow: 0 0 6px #38bdf8;
    }

    .ayomoco-page-head-title {
        margin: 0 0 3px 0;
        font-size: 22px;
        font-weight: 800;
        line-height: 1.15;
        letter-spacing: -0.2px;
        color: #0f172a;
    }

    .ayomoco-page-head-title span {
        background: linear-gradient(90deg, #2563eb 0%, #0284c7 100%);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }

    .ayomoco-page-head-desc {
        margin: 0;
        font-size: 13px;
        line-height: 1.45;
        color: #475569;
    }

    @media (max-width: 640px) {
        .ayomoco-page-head {
            align-items: flex-start;
            padding: 13px 14px;
            gap: 12px;
        }
        .ayomoco-page-head-icon {
            width: 42px;
            height: 42px;
        }
        .ayomoco-page-head-title {
            font-size: 19px;
        }
    }
</style>
            <!-- TOOLBAR -->
            <div class="table-toolbar">
                <input
                    type="search"
                    id="searchInput"
                    placeholder="Cari judul, penulis, atau ISBN..."
                >

                <div class="toolbar-actions">
                    <button type="button" id="refreshButton" class="btn-refresh">
                        ↻ Muat Ulang
                    </button>

                    <button type="button" id="addBookButton" class="btn-add">
                        + Tambah Buku
                    </button>
                </div>
            </div>

            <div id="loading" class="status-message">
                Memuat data buku...
            </div>

            <div id="errorMessage" class="status-message error" hidden></div>

            <!-- TABLE -->
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Judul Buku</th>
                            <th>Penulis</th>
                            <th>Kategori</th>
                            <th>Penerbit</th>
                            <th>Tahun</th>
                            <th>Stok</th>
                            <th>Lokasi Rak</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody id="bookTableBody"></tbody>
                </table>
            </div>

            <div id="pagination" class="pagination"></div>

        </section>

        <!-- MODAL FORM BUKU -->
        <div id="bookModal" class="modal" hidden>
            <div class="modal-content">

                <div class="modal-header">
                    <div>
                        <h2 id="modalTitle">Tambah Buku</h2>
                        <p>Lengkapi informasi buku berikut.</p>
                    </div>

                    <button type="button" id="closeModal" class="close-button">
                        &times;
                    </button>
                </div>

                <form id="bookForm">

                    <input type="hidden" id="bookId">

                    <div class="form-grid">

                        <div class="form-group">
                            <label for="title">Judul Buku *</label>
                            <input type="text" id="title" maxlength="255" required>
                        </div>

                        <div class="form-group">
                            <label for="isbn">ISBN *</label>
                            <input type="text" id="isbn" maxlength="30" required>
                        </div>

                        <div class="form-group">
                            <label for="author">Penulis *</label>
                            <input type="text" id="author" maxlength="255" required>
                        </div>

                        <div class="form-group">
                            <label for="category_id">Kategori *</label>
                            <select id="category_id" required>
                                <option value="">Memuat kategori...</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="publisher">Penerbit</label>
                            <input type="text" id="publisher" maxlength="255">
                        </div>

                        <div class="form-group">
                            <label for="publication_year">Tahun Terbit</label>
                            <input type="number" id="publication_year"
                                   min="1000" max="2100">
                        </div>

                        <div class="form-group">
                            <label for="stock">Jumlah Stok *</label>
                            <input type="number" id="stock" min="0" required>
                        </div>

                        <div class="form-group">
                            <label for="shelf_location">Lokasi Rak</label>
                            <input type="text" id="shelf_location" maxlength="255">
                        </div>

                        <div class="form-group full-width">
                            <label for="description">Deskripsi</label>
                            <textarea id="description" rows="4"></textarea>
                        </div>

                    </div>

                    <div id="formError" class="form-error" hidden></div>

                    <div class="form-actions">
                        <button type="button" id="cancelModal" class="btn-cancel">
                            Batal
                        </button>

                        <button type="submit" id="saveBookButton" class="btn-add">
                            Simpan Buku
                        </button>
                    </div>

                </form>
            </div>
        </div>

          </div>

    <footer class="footer">
        © 2027 AYOMOCO - Sistem Inventory Perpustakaan
    </footer>

    </main>

   <script>
        window.API_TOKEN = @json(session('token'));
    </script>
    <script src="{{ asset('js/app.js') }}"></script>
<script>
    (function () {
        function moveHeroToTop() {
            const hero = document.querySelector(".ayomoco-hero");
            if (!hero) return;

            const blocks = Array.from(document.querySelectorAll("div, section, main"));
            const statsRow = blocks.reverse().find((el) => {
                if (hero.contains(el) || el === hero) return false;
                const text = (el.textContent || "").toLowerCase();
                return (
                    text.includes("total judul buku") &&
                    text.includes("total stok buku") &&
                    text.includes("buku tersedia") &&
                    el.children.length >= 2
                );
            });

            if (statsRow && statsRow.parentElement && hero.nextElementSibling !== statsRow) {
                statsRow.parentElement.insertBefore(hero, statsRow);
            }
        }

        if (document.readyState === "loading") {
            document.addEventListener("DOMContentLoaded", moveHeroToTop);
        } else {
            moveHeroToTop();
        }
        setTimeout(moveHeroToTop, 150);
    })();
</script>

<style>
    /* Rapikan area atas dan header menu Administrator */
    header:has(#adminProfileMenu) {
        display: flex !important;
        justify-content: flex-end !important;
        align-items: center !important;
        height: auto !important;
        min-height: 0 !important;
        margin-top: 0 !important;
        margin-bottom: 0 !important;
        padding: 0 0 8px 0 !important;
        border-bottom: none !important;
        background: transparent !important;
        overflow: visible !important;
        position: relative !important;
        z-index: 50 !important;
        pointer-events: none !important;
    }

    header:has(#adminProfileMenu) #adminProfileMenu,
    header:has(#adminProfileMenu) #adminProfileMenu * {
        pointer-events: auto !important;
    }

    .ayomoco-tight-wrap {
        padding-top: 0 !important;
        margin-top: 0 !important;
    }

    .ayomoco-pulled-card {
        padding-top: 16px !important;
    }

    .ayomoco-tight-title {
        margin-top: 0 !important;
    }
</style>

<script>
    (function () {
        const TARGET_KEYWORDS = [
            "data buku",
            "kategori",
            "anggota",
            "peminjaman",
            "pengembalian"
        ];

        const TARGET_HASHES = [
            "#books",
            "#buku",
            "#categories",
            "#category",
            "#kategori",
            "#members",
            "#anggota",
            "#loans",
            "#peminjaman",
            "#returns",
            "#pengembalian"
        ];

        function isNearWhite(bg) {
            const m = bg.match(/rgba?\((\d+),\s*(\d+),\s*(\d+)(?:,\s*([\d.]+))?\)/);
            if (!m) return false;
            const r = Number(m[1]), g = Number(m[2]), b = Number(m[3]);
            const a = m[4] === undefined ? 1 : Number(m[4]);
            return a >= 0.9 && r >= 250 && g >= 250 && b >= 250;
        }

        function resetTighten() {
            document.querySelectorAll(".ayomoco-pulled-card").forEach((el) => {
                el.classList.remove("ayomoco-pulled-card");
                el.style.removeProperty("margin-top");
            });
            document.querySelectorAll(".ayomoco-tight-wrap").forEach((el) => {
                el.classList.remove("ayomoco-tight-wrap");
            });
            document.querySelectorAll(".ayomoco-tight-title").forEach((el) => {
                el.classList.remove("ayomoco-tight-title");
            });
        }

        function findActiveMenuCard(header) {
            const headings = Array.from(document.querySelectorAll("h1, h2, h3")).filter((h) => {
                if (header.contains(h)) return false;
                if (h.closest("aside, nav, header, .sidebar")) return false;
                const st = window.getComputedStyle(h);
                if (st.display === "none" || st.visibility === "hidden") return false;
                const r = h.getBoundingClientRect();
                return r.width > 0 && r.height > 0;
            });

            if (!headings.length) return null;

            headings.sort((a, b) => a.getBoundingClientRect().top - b.getBoundingClientRect().top);
            const mainHeading = headings[0];
            const title = (mainHeading.textContent || "").toLowerCase().trim();
            const hash = (window.location.hash || "").toLowerCase();

            const isTargetTitle = TARGET_KEYWORDS.some((kw) => title.includes(kw));
            const isTargetHash = TARGET_HASHES.includes(hash);

            if (!isTargetTitle && !isTargetHash) return null;

            // Cari kartu putih terluar yang membungkus judul menu (tanpa membungkus header)
            let card = null;
            let el = mainHeading;
            while (el && el !== document.body) {
                if (el.contains(header)) break;
                const bg = window.getComputedStyle(el).backgroundColor;
                if (isNearWhite(bg) && el.getBoundingClientRect().width > 300 && el.tagName !== "MAIN") {
                    card = el;
                }
                el = el.parentElement;
            }

            if (!card) {
                card = mainHeading.closest("section, .card, .panel, .table-card") || mainHeading.parentElement;
            }

            return { card, mainHeading };
        }

        function tightenPageTop() {
            const profile = document.getElementById("adminProfileMenu");
            if (!profile) return;
            const header = profile.closest("header") || profile.parentElement;
            if (!header) return;

            const headerPos = window.getComputedStyle(header).position;
            if (window.scrollY > 5 && (headerPos === "fixed" || headerPos === "sticky")) {
                return;
            }

            // Rapatkan jarak atas area konten agar posisi Administrator konsisten di semua menu
            const container = header.parentElement;
            if (container && container.tagName !== "BODY") {
                container.style.setProperty("padding-top", "10px", "important");
            }

            header.style.setProperty("height", "auto", "important");
            header.style.setProperty("min-height", "0", "important");
            header.style.setProperty("margin-top", "0", "important");
            header.style.setProperty("margin-bottom", "0", "important");
            header.style.setProperty("padding-top", "0", "important");
            header.style.setProperty("padding-bottom", "8px", "important");

            resetTighten();

            const found = findActiveMenuCard(header);
            if (!found || !found.card) return;

            const { card, mainHeading } = found;

            // Hilangkan padding-top / margin-top pada pembungkus di antara header dan kartu
            let wrap = card.parentElement;
            while (wrap && wrap !== container && wrap !== document.body && !wrap.contains(header)) {
                wrap.classList.add("ayomoco-tight-wrap");
                wrap = wrap.parentElement;
            }

            card.classList.add("ayomoco-pulled-card");
            mainHeading.classList.add("ayomoco-tight-title");

            // Ukur jarak aktual antara bagian bawah tombol Administrator dan tepi atas kartu
            const desiredGap = 8; // jarak bersih di bawah Administrator (px)
            const currentGap = card.getBoundingClientRect().top - profile.getBoundingClientRect().bottom;

            if (currentGap > desiredGap + 1) {
                const baseMarginTop = parseFloat(window.getComputedStyle(card).marginTop) || 0;
                card.style.setProperty(
                    "margin-top",
                    `${Math.round(baseMarginTop - (currentGap - desiredGap))}px`,
                    "important"
                );
            }
        }

        function scheduleTighten() {
            setTimeout(tightenPageTop, 20);
            setTimeout(tightenPageTop, 120);
            setTimeout(tightenPageTop, 300);
        }

        if (document.readyState === "loading") {
            document.addEventListener("DOMContentLoaded", scheduleTighten);
        } else {
            scheduleTighten();
        }

        window.addEventListener("load", scheduleTighten);
        window.addEventListener("hashchange", scheduleTighten);
        window.addEventListener("popstate", scheduleTighten);
        window.addEventListener("resize", scheduleTighten);
        document.addEventListener("click", (e) => {
            if (e.target.closest("aside a, nav a, aside button, nav button")) {
                scheduleTighten();
            }
        });
    })();
</script>

<style id="ayomoco-sidebar-nav-style">
    .ayomoco-nav-item,
    .ayomoco-nav-item * {
        box-sizing: border-box;
    }

    html body .ayomoco-nav-item {
        position: relative !important;
        display: flex !important;
        align-items: center !important;
        justify-content: flex-start !important;
        gap: 9px !important;
        width: 100% !important;
        height: auto !important;
        min-height: 0 !important;
        padding: 8px 9px !important;
        margin: 0 0 6px 0 !important;
        border-radius: 12px !important;
        border: 1px solid transparent !important;
        background: transparent !important;
        box-shadow: none !important;
        color: #e2e8f0 !important;
        text-decoration: none !important;
        text-align: left !important;
        cursor: pointer !important;
        overflow: hidden !important;
        transition: background-color 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease !important;
    }

    html body .ayomoco-nav-item::before {
        content: "" !important;
        position: absolute !important;
        left: 0 !important;
        top: 50% !important;
        transform: translateY(-50%) scaleY(0.3) !important;
        width: 3.5px !important;
        height: 58% !important;
        border-radius: 0 4px 4px 0 !important;
        background: linear-gradient(180deg, #60a5fa 0%, #38bdf8 100%) !important;
        box-shadow: 0 0 10px rgba(56, 189, 248, 0.75) !important;
        opacity: 0 !important;
        transition: opacity 0.2s ease, transform 0.2s ease !important;
    }

    html body .ayomoco-nav-item:hover {
        background: rgba(56, 189, 248, 0.1) !important;
        border-color: rgba(147, 197, 253, 0.18) !important;
    }

    html body .ayomoco-nav-item:hover .ayomoco-nav-text {
        transform: translateX(2px) !important;
    }

    html body .ayomoco-nav-item.ayomoco-nav-active {
        background: linear-gradient(135deg, rgba(37, 99, 235, 0.44) 0%, rgba(14, 165, 233, 0.22) 100%) !important;
        border-color: rgba(96, 165, 250, 0.36) !important;
        box-shadow: 0 6px 18px rgba(15, 23, 42, 0.26), inset 0 1px 0 rgba(255, 255, 255, 0.1) !important;
    }

    html body .ayomoco-nav-item.ayomoco-nav-active::before {
        opacity: 1 !important;
        transform: translateY(-50%) scaleY(1) !important;
    }

    html body .ayomoco-nav-item .ayomoco-nav-icon {
        width: 32px !important;
        min-width: 32px !important;
        max-width: 32px !important;
        height: 32px !important;
        flex: 0 0 32px !important;
        display: grid !important;
        place-items: center !important;
        margin: 0 !important;
        padding: 0 !important;
        border-radius: 9px !important;
        background: rgba(255, 255, 255, 0.06) !important;
        border: 1px solid rgba(148, 163, 184, 0.14) !important;
        color: #93c5fd !important;
        transition: all 0.22s ease !important;
    }

    html body .ayomoco-nav-item .ayomoco-nav-icon svg {
        width: 16px !important;
        height: 16px !important;
        display: block !important;
    }

    html body .ayomoco-nav-item:hover .ayomoco-nav-icon {
        background: rgba(56, 189, 248, 0.16) !important;
        border-color: rgba(125, 211, 252, 0.32) !important;
        color: #e0f2fe !important;
    }

    html body .ayomoco-nav-item.ayomoco-nav-active .ayomoco-nav-icon {
        background: linear-gradient(135deg, #2563eb 0%, #38bdf8 100%) !important;
        border-color: rgba(186, 230, 253, 0.45) !important;
        color: #ffffff !important;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.45) !important;
    }

    html body .ayomoco-nav-item .ayomoco-nav-text {
        display: flex !important;
        flex-direction: column !important;
        align-items: flex-start !important;
        justify-content: center !important;
        gap: 1px !important;
        width: auto !important;
        min-width: 0 !important;
        max-width: none !important;
        height: auto !important;
        flex: 1 1 auto !important;
        margin: 0 !important;
        padding: 0 !important;
        text-align: left !important;
        overflow: hidden !important;
        transition: transform 0.2s ease !important;
    }

    html body .ayomoco-nav-item .ayomoco-nav-title {
        display: block !important;
        width: 100% !important;
        min-width: 0 !important;
        max-width: none !important;
        height: auto !important;
        flex: none !important;
        margin: 0 !important;
        padding: 0 !important;
        border: none !important;
        background: transparent !important;
        box-shadow: none !important;
        font-size: 12.5px !important;
        font-weight: 600 !important;
        font-style: normal !important;
        line-height: 1.25 !important;
        letter-spacing: 0.1px !important;
        text-align: left !important;
        text-transform: none !important;
        color: #dbeafe !important;
        white-space: nowrap !important;
        overflow: hidden !important;
        text-overflow: ellipsis !important;
    }

    html body .ayomoco-nav-item:hover .ayomoco-nav-title,
    html body .ayomoco-nav-item.ayomoco-nav-active .ayomoco-nav-title {
        color: #ffffff !important;
    }

    html body .ayomoco-nav-item .ayomoco-nav-sub {
        display: block !important;
        width: 100% !important;
        min-width: 0 !important;
        max-width: none !important;
        height: auto !important;
        flex: none !important;
        margin: 0 !important;
        padding: 0 !important;
        border: none !important;
        background: transparent !important;
        box-shadow: none !important;
        font-size: 10px !important;
        font-weight: 400 !important;
        font-style: normal !important;
        line-height: 1.2 !important;
        text-align: left !important;
        text-transform: none !important;
        color: #7c96b8 !important;
        white-space: nowrap !important;
        overflow: hidden !important;
        text-overflow: ellipsis !important;
    }

    html body .ayomoco-nav-item:hover .ayomoco-nav-sub {
        color: #93c5fd !important;
    }

    html body .ayomoco-nav-item.ayomoco-nav-active .ayomoco-nav-sub {
        color: #bae6fd !important;
    }

    html body .ayomoco-nav-item .ayomoco-nav-chevron {
        width: 13px !important;
        min-width: 13px !important;
        height: 13px !important;
        flex: 0 0 13px !important;
        margin: 0 !important;
        color: #7dd3fc !important;
        opacity: 0 !important;
        transform: translateX(-4px) !important;
        transition: opacity 0.2s ease, transform 0.2s ease !important;
    }

    html body .ayomoco-nav-item:hover .ayomoco-nav-chevron,
    html body .ayomoco-nav-item.ayomoco-nav-active .ayomoco-nav-chevron {
        opacity: 0.9 !important;
        transform: translateX(0) !important;
    }

    @media (prefers-reduced-motion: reduce) {
        .ayomoco-nav-item,
        .ayomoco-nav-item::before,
        .ayomoco-nav-icon,
        .ayomoco-nav-text,
        .ayomoco-nav-chevron {
            transition: none !important;
        }
    }
</style>

<script>
    (function () {
        const NAV_CONFIG = {
            dashboard: {
                title: "Dashboard",
                sub: "Ringkasan utama",
                icon: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/></svg>`
            },
            books: {
                title: "Katalog Buku",
                sub: "Koleksi & stok rak",
                icon: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>`
            },
            categories: {
                title: "Kategori Buku",
                sub: "Genre & klasifikasi",
                icon: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>`
            },
            members: {
                title: "Keanggotaan",
                sub: "Daftar peminjam",
                icon: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>`
            },
            loans: {
                title: "Peminjaman",
                sub: "Pinjam & jatuh tempo",
                icon: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/><line x1="9" y1="12" x2="15" y2="12"/><line x1="9" y1="16" x2="13" y2="16"/></svg>`
            },
            returns: {
                title: "Pengembalian",
                sub: "Cek & stok kembali",
                icon: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 14 4 9 9 4"/><path d="M20 20v-7a4 4 0 0 0-4-4H4"/></svg>`
            }
        };

        const HASH_TO_KEY = {
            "#dashboard": "dashboard",
            "#books": "books",
            "#buku": "books",
            "#categories": "categories",
            "#category": "categories",
            "#kategori": "categories",
            "#members": "members",
            "#anggota": "members",
            "#loans": "loans",
            "#peminjaman": "loans",
            "#returns": "returns",
            "#pengembalian": "returns"
        };

        const TEXT_TO_KEY = {
            "dashboard": "dashboard",
            "data buku": "books",
            "katalog buku": "books",
            "buku": "books",
            "kategori": "categories",
            "data kategori": "categories",
            "kategori buku": "categories",
            "anggota": "members",
            "data anggota": "members",
            "keanggotaan": "members",
            "peminjaman": "loans",
            "data peminjaman": "loans",
            "sirkulasi pinjam": "loans",
            "pengembalian": "returns",
            "data pengembalian": "returns"
        };

        const CHEVRON_SVG = `<svg class="ayomoco-nav-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>`;

        function detectKey(el) {
            const href = el.getAttribute("href");
            if (href) {
                try {
                    const hash = new URL(href, window.location.origin).hash.toLowerCase();
                    if (HASH_TO_KEY[hash]) return HASH_TO_KEY[hash];
                } catch (_) {}
            }

            const attr = (
                el.getAttribute("data-page") ||
                el.getAttribute("data-view") ||
                el.getAttribute("data-target") ||
                el.getAttribute("data-section") ||
                ""
            ).toLowerCase().trim();
            if (HASH_TO_KEY[attr]) return HASH_TO_KEY[attr];
            if (HASH_TO_KEY["#" + attr]) return HASH_TO_KEY["#" + attr];

            const cleanText = (el.textContent || "")
                .toLowerCase()
                .replace(/[^a-z\s]/g, " ")
                .replace(/\s+/g, " ")
                .trim();

            return TEXT_TO_KEY[cleanText] || null;
        }

        function upgradeSidebarNav() {
            const candidates = Array.from(
                document.querySelectorAll("aside a, aside button, nav a, nav button, .sidebar a, .sidebar button")
            );
            let count = 0;

            function process(elements, checkLeftBound) {
                elements.forEach((el) => {
                    if (el.dataset.ayomocoNavDone === "1") {
                        count++;
                        return;
                    }
                    if (el.closest(".ayomoco-brand, .ayomoco-hero, .ayomoco-page-head, header, main, table, form, .card")) {
                        return;
                    }
                    if (checkLeftBound && el.getBoundingClientRect().left > 280) {
                        return;
                    }

                    const key = detectKey(el);
                    if (!key || !NAV_CONFIG[key]) return;

                    const cfg = NAV_CONFIG[key];
                    el.classList.add("ayomoco-nav-item");
                    el.dataset.ayomocoNavKey = key;
                    el.dataset.ayomocoNavDone = "1";
                    el.innerHTML = `
                        <span class="ayomoco-nav-icon" aria-hidden="true">${cfg.icon}</span>
                        <span class="ayomoco-nav-text">
                            <strong class="ayomoco-nav-title">${cfg.title}</strong>
                            <small class="ayomoco-nav-sub">${cfg.sub}</small>
                        </span>
                        ${CHEVRON_SVG}
                    `;
                    count++;
                });
            }

            process(candidates, false);

            if (count === 0) {
                process(Array.from(document.querySelectorAll("a, button")), true);
            }

            syncActiveNav();
        }

        function syncActiveNav() {
            const items = Array.from(document.querySelectorAll(".ayomoco-nav-item"));
            if (!items.length) return;

            const hash = (window.location.hash || "").toLowerCase();
            let activeKey = HASH_TO_KEY[hash] || null;

            if (!activeKey) {
                const preActive = items.find(
                    (el) =>
                        el.classList.contains("active") ||
                        el.getAttribute("aria-current") === "page" ||
                        (el.closest("li") && el.closest("li").classList.contains("active"))
                );
                if (preActive) activeKey = preActive.dataset.ayomocoNavKey;
            }

            if (!activeKey && (!hash || hash === "#")) {
                activeKey = "dashboard";
            }

            items.forEach((el) => {
                el.classList.toggle("ayomoco-nav-active", activeKey ? el.dataset.ayomocoNavKey === activeKey : false);
            });
        }

        if (document.readyState === "loading") {
            document.addEventListener("DOMContentLoaded", upgradeSidebarNav);
        } else {
            upgradeSidebarNav();
        }

        setTimeout(upgradeSidebarNav, 120);
        window.addEventListener("hashchange", syncActiveNav);

        document.addEventListener("click", (e) => {
            const clicked = e.target.closest(".ayomoco-nav-item");
            if (!clicked) return;
            document.querySelectorAll(".ayomoco-nav-item").forEach((el) => {
                el.classList.toggle("ayomoco-nav-active", el === clicked);
            });
            setTimeout(syncActiveNav, 80);
        });
    })();
</script>

<style>
    html body .ayomoco-brand,
    html body .ayomoco-brand * {
        box-sizing: border-box;
    }

    html body .ayomoco-brand {
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 9px !important;
        padding: 10px 4px 16px !important;
        margin: 0 0 14px 0 !important;
        text-align: center !important;
        border-radius: 16px !important;
        border-bottom: 1px solid rgba(96, 165, 250, 0.24) !important;
        background: radial-gradient(
            circle at 50% 25%,
            rgba(56, 189, 248, 0.16) 0%,
            rgba(15, 23, 42, 0) 72%
        ) !important;
        cursor: default;
    }

    html body .ayomoco-logo {
        width: 50px !important;
        height: 50px !important;
        flex-shrink: 0 !important;
        border-radius: 14px !important;
        display: grid !important;
        place-items: center !important;
        color: #ffffff !important;
        background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 45%, #38bdf8 100%) !important;
        box-shadow: 0 10px 24px rgba(37, 99, 235, 0.5), inset 0 1px 0 rgba(255, 255, 255, 0.35) !important;
        transition: transform 0.25s ease, box-shadow 0.25s ease !important;
    }

    html body .ayomoco-logo svg {
        width: 28px !important;
        height: 22px !important;
        display: block !important;
    }

    html body .ayomoco-brand:hover .ayomoco-logo {
        transform: translateY(-3px) scale(1.04) !important;
        box-shadow: 0 14px 28px rgba(56, 189, 248, 0.52), inset 0 1px 0 rgba(255, 255, 255, 0.4) !important;
    }

    html body .ayomoco-brand-text {
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
        gap: 6px !important;
        width: 100% !important;
        min-width: 0 !important;
    }

    html body .ayomoco-title {
        font-size: 27px !important;
        font-weight: 900 !important;
        line-height: 1.05 !important;
        letter-spacing: 1.2px !important;
        color: #ffffff !important;
        white-space: nowrap !important;
        filter: drop-shadow(0 3px 12px rgba(56, 189, 248, 0.32)) !important;
    }

    html body .ayomoco-title span {
        background: linear-gradient(90deg, #60a5fa 0%, #38bdf8 55%, #7dd3fc 100%) !important;
        -webkit-background-clip: text !important;
        background-clip: text !important;
        color: transparent !important;
    }

    html body .ayomoco-subtitle {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 6px !important;
        max-width: 100% !important;
        padding: 3px 10px !important;
        border-radius: 999px !important;
        background: rgba(56, 189, 248, 0.14) !important;
        border: 1px solid rgba(125, 211, 252, 0.32) !important;
        font-size: 10.5px !important;
        font-weight: 700 !important;
        letter-spacing: 1.1px !important;
        text-transform: uppercase !important;
        color: #bae6fd !important;
        white-space: nowrap !important;
    }

    html body .ayomoco-dot {
        width: 6px !important;
        height: 6px !important;
        border-radius: 50% !important;
        background: #38bdf8 !important;
        box-shadow: 0 0 8px #38bdf8 !important;
        animation: ayomocoPulse 2.4s ease-in-out infinite !important;
        flex-shrink: 0 !important;
    }

    @keyframes ayomocoPulse {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.45; transform: scale(0.8); }
    }

    @media (prefers-reduced-motion: reduce) {
        html body .ayomoco-dot {
            animation: none !important;
        }
    }
</style>

</body>
</html>
