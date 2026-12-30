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
            <div>
                <h2>AYOMOCO</h2>
                <small>Library Inventory</small>
            </div>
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

        <!-- WELCOME -->
        <section class="welcome">
            <div>
                <h1>Dashboard Inventory Perpustakaan</h1>
                <p>Kelola koleksi buku perpustakaan dengan lebih mudah.</p>
            </div>
            <span class="welcome-icon">📚</span>
        </section>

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

            <div class="section-header">
                <div>
                    <h2>Data Buku</h2>
                    <p>Daftar koleksi buku perpustakaan.</p>
                </div>
            </div>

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

</body>
</html>
