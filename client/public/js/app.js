
const API_URL = "http://127.0.0.1:8000/api";

const fetchAsli = window.fetch.bind(window);

window.fetch = (url, options = {}) => {
    if (String(url).startsWith(API_URL) && window.API_TOKEN) {
        const headers = new Headers(options.headers);
        headers.set("Authorization", `Bearer ${window.API_TOKEN}`);
        options = { ...options, headers };
    }

    return fetchAsli(url, options);
};

let currentPage = 1;
let categoriesCache = [];
let booksCache = [];
let membersCache = [];
let loansCache = [];
let returnsCache = [];

let editingCategoryId = null;
let editingMemberId = null;

/* =========================================================
   HELPER
========================================================= */

function getEl(id) {
    return document.getElementById(id);
}

function getVal(id) {
    return getEl(id)?.value ?? "";
}

function setText(id, text) {
    const el = getEl(id);
    if (el) el.textContent = text;
}

function setFirstText(ids, text) {
    for (const id of ids) {
        const el = getEl(id);
        if (el) {
            el.textContent = text;
            return;
        }
    }
}

function escapeHtml(value) {
    return String(value ?? "")
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;");
}

function formatRupiah(amount) {
    const num = Number(amount || 0);

    return new Intl.NumberFormat("id-ID", {
        style: "currency",
        currency: "IDR",
        minimumFractionDigits: 0,
    }).format(Number.isFinite(num) ? num : 0);
}

function extractArrayPayload(result, keyName) {
    if (Array.isArray(result)) return result;
    if (Array.isArray(result?.data)) return result.data;
    if (Array.isArray(result?.data?.data)) return result.data.data;
    if (keyName && Array.isArray(result?.[keyName])) {
        return result[keyName];
    }

    return [];
}

/* =========================================================
   BUKU
========================================================= */

function getBooksTbody() {
    return (
        getEl("booksTableBody") ||
        getEl("bookTableBody") ||
        document.querySelector("#booksView table tbody") ||
        document.querySelector("table tbody")
    );
}

function getLoadingEl() {
    return (
        getEl("loadingBooks") ||
        getEl("booksLoading") ||
        getEl("loadingIndicator")
    );
}

function setLoadingVisible(visible) {
    const el = getLoadingEl();

    if (!el) return;

    el.hidden = !visible;
    el.style.display = visible ? "" : "none";
}

function getModal() {
    return getEl("bookModal");
}

function getFormError() {
    return getEl("formError");
}

function getSaveButton() {
    return getEl("saveBookButton");
}

function showModal() {
    const modal = getModal();

    if (!modal) return;

    modal.hidden = false;
    modal.classList.remove("hidden");
    modal.classList.add("show", "is-open", "active");
    modal.style.display = "flex";
}

function hideModal() {
    const modal = getModal();

    if (!modal) return;

    modal.hidden = true;
    modal.classList.remove("show", "is-open", "active");
    modal.classList.add("hidden");
    modal.style.display = "none";
}

function resetBookForm() {
    const form = getEl("bookForm");
    if (form) form.reset();

    const bookIdEl = getEl("bookId");
    if (bookIdEl) bookIdEl.value = "";

    const errorEl = getFormError();
    if (errorEl) errorEl.textContent = "";

    const titleEl = getEl("modalTitle");
    if (titleEl) titleEl.textContent = "Tambah Buku";

    const saveBtn = getSaveButton();
    if (saveBtn) saveBtn.textContent = "Simpan";
}

function openAddModal() {
    resetBookForm();
    loadCategories().catch(() => {});
    showModal();
}

function openEditModal(book) {
    resetBookForm();

    loadCategories()
        .then(() => {
            const catSelect = getEl("category_id");

            if (catSelect && book.category_id != null) {
                catSelect.value = String(book.category_id);
            }
        })
        .catch(() => {});

    const bookIdEl = getEl("bookId");
    if (bookIdEl) bookIdEl.value = book.id ?? "";

    const setField = (ids, val) => {
        for (const id of ids) {
            const el = getEl(id);

            if (el) {
                el.value = val ?? "";
                return;
            }
        }
    };

    setField(["title"], book.title);
    setField(["isbn"], book.isbn);
    setField(["author"], book.author);
    setField(["publisher"], book.publisher);
    setField(
        ["publication_year", "year"],
        book.publication_year ?? book.year
    );
    setField(["stock"], book.stock ?? book.qty ?? 0);
    setField(
        ["shelf_location", "rack_location"],
        book.shelf_location ?? book.rack_location
    );
    setField(["description"], book.description);

    const titleEl = getEl("modalTitle");
    if (titleEl) titleEl.textContent = "Edit Buku";

    const saveBtn = getSaveButton();
    if (saveBtn) saveBtn.textContent = "Perbarui";

    showModal();
}

function getBookStock(book) {
    const raw = book?.stock ?? book?.qty ?? book?.quantity ?? 0;
    const num = Number(raw);

    return Number.isFinite(num) ? num : 0;
}

function extractBooksPayload(result) {
    const rows = extractArrayPayload(result, "books");

    const total =
        result?.total ??
        result?.meta?.total ??
        result?.data?.total ??
        rows.length;

    return { rows, total };
}

function renderBooksTable(items) {
    const tbody = getBooksTbody();

    if (!tbody) return;

    if (!Array.isArray(items) || items.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="9" style="text-align:center;">
                    Belum ada data buku.
                </td>
            </tr>
        `;
        return;
    }

    tbody.innerHTML = items.map((book, idx) => {
        const title = escapeHtml(book.title ?? "-");
        const author = escapeHtml(book.author ?? "-");

        const categoryName = escapeHtml(
            book.category?.name ??
            book.category_name ??
            book.category_id ??
            "-"
        );

        const publisher = escapeHtml(book.publisher ?? "-");
        const year = escapeHtml(
            book.publication_year ?? book.year ?? "-"
        );

        const stock = getBookStock(book);

        const shelf = escapeHtml(
            book.shelf_location ??
            book.rack_location ??
            "-"
        );

        return `
            <tr>
                <td>${idx + 1}</td>
                <td>${title}</td>
                <td>${author}</td>
                <td>${categoryName}</td>
                <td>${publisher}</td>
                <td>${year}</td>
                <td>${stock}</td>
                <td>${shelf}</td>
                <td>
                    <button
                        type="button"
                        class="btn-edit"
                        data-book-id="${escapeHtml(book.id)}">
                        Edit
                    </button>

                    <button
                        type="button"
                        class="btn-delete"
                        data-book-id="${escapeHtml(book.id)}">
                        Hapus
                    </button>
                </td>
            </tr>
        `;
    }).join("");
}

async function loadBooks(page = 1) {
    currentPage = page;

    const searchVal = getVal("searchInput").trim();

    const params = new URLSearchParams({
        page: String(page)
    });

    if (searchVal) {
        params.set("search", searchVal);
    }

    setLoadingVisible(true);

    try {
        const response = await fetch(
            `${API_URL}/books?${params.toString()}`,
            {
                headers: {
                    Accept: "application/json"
                }
            }
        );

        const result = await response.json().catch(() => ({}));

        if (!response.ok) {
            console.error("Gagal loadBooks:", response.status, result);
            return;
        }

        const { rows, total } = extractBooksPayload(result);

        booksCache = rows;

        renderBooksTable(rows);
        renderDashboardSummary(rows);
        populateLoanDropdowns();

        const totalStock =
            result.total_stock ??
            result.summary?.total_stock ??
            rows.reduce((sum, b) => sum + getBookStock(b), 0);

        const availableCount =
            result.available_books ??
            result.available_count ??
            result.summary?.available ??
            rows.filter((b) => {
                if (typeof b.is_available === "boolean") {
                    return b.is_available;
                }

                if (
                    typeof b.status === "string" &&
                    /kosong|habis|unavailable/i.test(b.status)
                ) {
                    return false;
                }

                return getBookStock(b) > 0;
            }).length;

        setFirstText(
            ["totalBooksCount", "totalTitles", "totalBooks"],
            String(total)
        );

        setFirstText(
            ["totalStockCount", "totalStock"],
            String(totalStock)
        );

        setFirstText(
            ["availableBooksCount", "availableBooks", "booksAvailable"],
            String(availableCount)
        );

    } catch (error) {
        console.error("Error loadBooks:", error);
    } finally {
        setLoadingVisible(false);
    }
}

async function deleteBook(id) {
    if (!id) return;

    if (!confirm("Yakin ingin menghapus buku ini?")) return;

    try {
        const response = await fetch(`${API_URL}/books/${id}`, {
            method: "DELETE",
            headers: {
                Accept: "application/json"
            }
        });

        const result = await response.json().catch(() => ({}));

        if (!response.ok) {
            throw new Error(
                result.message || "Gagal menghapus buku."
            );
        }

        alert(result.message || "Buku berhasil dihapus.");

        await loadBooks(currentPage);

    } catch (error) {
        alert(error.message);
    }
}

async function saveBook(event) {
    event.preventDefault();

    const errorEl = getFormError();

    if (errorEl) errorEl.textContent = "";

    const id = getVal("bookId").trim();
    const categoryVal = getVal("category_id").trim();
    const stockVal = getVal("stock").trim();

    const yearVal = (
        getVal("publication_year") ||
        getVal("year")
    ).trim();

    const rackVal = (
        getVal("shelf_location") ||
        getVal("rack_location")
    ).trim();

    const data = {
        title: getVal("title").trim(),
        isbn: getVal("isbn").trim(),
        author: getVal("author").trim(),
        category_id: categoryVal ? Number(categoryVal) : null,
        publisher: getVal("publisher").trim() || null,
        publication_year: yearVal ? Number(yearVal) : null,
        stock: stockVal === "" ? 0 : Number(stockVal),
        shelf_location: rackVal || null,
        description: getVal("description").trim() || null,
    };

    const url = id
        ? `${API_URL}/books/${id}`
        : `${API_URL}/books`;

    const method = id ? "PUT" : "POST";

    const saveBtn = getSaveButton();

    if (saveBtn) {
        saveBtn.disabled = true;
        saveBtn.textContent = "Menyimpan...";
    }

    try {
        const response = await fetch(url, {
            method,
            headers: {
                "Content-Type": "application/json",
                Accept: "application/json",
            },
            body: JSON.stringify(data),
        });

        const result = await response.json().catch(() => ({}));

        if (!response.ok) {
            if (response.status === 422 && result.errors) {
                throw new Error(
                    Object.values(result.errors).flat().join("\n")
                );
            }

            throw new Error(
                result.message || "Gagal menyimpan buku."
            );
        }

        alert(result.message || "Data buku berhasil disimpan.");

        hideModal();

        await loadBooks(currentPage);

    } catch (error) {
        if (errorEl) {
            errorEl.textContent = error.message;
        } else {
            alert(error.message);
        }
    } finally {
        if (saveBtn) {
            saveBtn.disabled = false;
            saveBtn.textContent = id ? "Perbarui" : "Simpan";
        }
    }
}

/* =========================================================
   KATEGORI
========================================================= */

function renderCategoriesTable(items) {
    const tbody = getEl("categoriesTableBody");

    if (!tbody) return;

    if (!Array.isArray(items) || items.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="4" style="text-align:center;">
                    Belum ada data kategori.
                </td>
            </tr>
        `;
        return;
    }

    tbody.innerHTML = items.map((cat, idx) => {
        const name = escapeHtml(cat.name ?? cat.title ?? "-");

        const booksCount =
            cat.books_count ??
            cat.books?.length ??
            "-";

        return `
            <tr>
                <td>${idx + 1}</td>
                <td>${name}</td>
                <td>${escapeHtml(booksCount)}</td>
                <td>
                    <button
                        type="button"
                        class="btn-edit btn-edit-category"
                        data-category-id="${escapeHtml(cat.id)}">
                        Edit
                    </button>

                    <button
                        type="button"
                        class="btn-delete btn-delete-category"
                        data-category-id="${escapeHtml(cat.id)}">
                        Hapus
                    </button>
                </td>
            </tr>
        `;
    }).join("");
}

async function loadCategories() {
    const select = getEl("category_id");

    try {
        const response = await fetch(`${API_URL}/categories`, {
            headers: {
                Accept: "application/json"
            }
        });

        const result = await response.json().catch(() => ({}));

        if (!response.ok) return;

        const items = extractArrayPayload(result, "categories");

        categoriesCache = items;

        renderCategoriesTable(items);

        if (select) {
            const currentVal = select.value;

            select.innerHTML = `
                <option value="">-- Pilih Kategori --</option>
            `;

            for (const cat of items) {
                const option = document.createElement("option");

                option.value = cat.id;
                option.textContent =
                    cat.name ??
                    cat.title ??
                    `Kategori #${cat.id}`;

                select.appendChild(option);
            }

            if (currentVal) {
                select.value = currentVal;
            }
        }

    } catch (error) {
        console.error("Error loadCategories:", error);
    }
}

function resetCategoryForm() {
    editingCategoryId = null;

    const input = getEl("categoryNameInput");
    if (input) input.value = "";

    const submitBtn = getEl("saveCategoryButton");

    if (submitBtn) {
        submitBtn.textContent = "Tambah Kategori";
    }

    const cancelBtn = getEl("cancelCategoryEditButton");

    if (cancelBtn) {
        cancelBtn.hidden = true;
    }

    const errorEl = getEl("categoryFormError");

    if (errorEl) {
        errorEl.textContent = "";
        errorEl.style.display = "none";
    }
}

async function saveCategory(event) {
    event.preventDefault();

    const name = getVal("categoryNameInput").trim();
    const errorEl = getEl("categoryFormError");

    if (errorEl) {
        errorEl.textContent = "";
        errorEl.style.display = "none";
    }

    if (!name) {
        if (errorEl) {
            errorEl.textContent = "Nama kategori wajib diisi.";
            errorEl.style.display = "block";
        }

        return;
    }

    const url = editingCategoryId
        ? `${API_URL}/categories/${editingCategoryId}`
        : `${API_URL}/categories`;

    const method = editingCategoryId ? "PUT" : "POST";

    try {
        const response = await fetch(url, {
            method,
            headers: {
                "Content-Type": "application/json",
                Accept: "application/json"
            },
            body: JSON.stringify({ name }),
        });

        const result = await response.json().catch(() => ({}));

        if (!response.ok) {
            if (response.status === 422 && result.errors) {
                throw new Error(
                    Object.values(result.errors).flat().join("\n")
                );
            }

            throw new Error(
                result.message || "Gagal menyimpan kategori."
            );
        }

        alert(result.message || "Kategori berhasil disimpan.");

        resetCategoryForm();

        await loadCategories();

    } catch (error) {
        if (errorEl) {
            errorEl.textContent = error.message;
            errorEl.style.display = "block";
        } else {
            alert(error.message);
        }
    }
}

async function deleteCategory(id) {
    if (!id) return;

    if (!confirm("Yakin ingin menghapus kategori ini?")) return;

    try {
        const response = await fetch(`${API_URL}/categories/${id}`, {
            method: "DELETE",
            headers: {
                Accept: "application/json"
            }
        });

        const result = await response.json().catch(() => ({}));

        if (!response.ok) {
            throw new Error(
                result.message || "Gagal menghapus kategori."
            );
        }

        alert(result.message || "Kategori berhasil dihapus.");

        if (String(editingCategoryId) === String(id)) {
            resetCategoryForm();
        }

        await loadCategories();

    } catch (error) {
        alert(error.message);
    }
}

/* =========================================================
   ANGGOTA
========================================================= */

function renderMembersTable(items) {
    const tbody = getEl("membersTableBody");

    if (!tbody) return;

    if (!Array.isArray(items) || items.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="6" style="text-align:center;">
                    Belum ada data anggota.
                </td>
            </tr>
        `;
        return;
    }

    tbody.innerHTML = items.map((m, idx) => `
        <tr>
            <td>${idx + 1}</td>
            <td>${escapeHtml(m.member_code ?? m.code ?? "-")}</td>
            <td><strong>${escapeHtml(m.name ?? "-")}</strong></td>
            <td>${escapeHtml(m.email ?? "-")}</td>
            <td>${escapeHtml(m.phone ?? "-")}</td>
            <td>
                <button
                    type="button"
                    class="btn-edit btn-edit-member"
                    data-member-id="${escapeHtml(m.id)}">
                    Edit
                </button>

                <button
                    type="button"
                    class="btn-delete btn-delete-member"
                    data-member-id="${escapeHtml(m.id)}">
                    Hapus
                </button>
            </td>
        </tr>
    `).join("");
}

async function loadMembers() {
    const searchVal = getVal("memberSearchInput").trim();

    const params = searchVal
        ? `?search=${encodeURIComponent(searchVal)}`
        : "";

    try {
        const response = await fetch(
            `${API_URL}/members${params}`,
            {
                headers: {
                    Accept: "application/json"
                }
            }
        );

        const result = await response.json().catch(() => ({}));

        if (!response.ok) return;

        membersCache = extractArrayPayload(result, "members");

        renderMembersTable(membersCache);

        populateLoanDropdowns();

    } catch (error) {
        console.error("Error loadMembers:", error);
    }
}

function resetMemberForm() {
    editingMemberId = null;

    const form = getEl("memberForm");
    if (form) form.reset();

    const submitBtn = getEl("saveMemberButton");

    if (submitBtn) {
        submitBtn.textContent = "Tambah Anggota";
    }

    const cancelBtn = getEl("cancelMemberEditButton");

    if (cancelBtn) {
        cancelBtn.hidden = true;
    }

    const errorEl = getEl("memberFormError");

    if (errorEl) {
        errorEl.textContent = "";
        errorEl.style.display = "none";
    }
}

async function saveMember(event) {
    event.preventDefault();

    const errorEl = getEl("memberFormError");

    if (errorEl) {
        errorEl.textContent = "";
        errorEl.style.display = "none";
    }

    const payload = {
        member_code: getVal("memberCodeInput").trim() || null,
        name: getVal("memberNameInput").trim(),
        email: getVal("memberEmailInput").trim() || null,
        phone: getVal("memberPhoneInput").trim() || null,
        address: getVal("memberAddressInput").trim() || null,
    };

    if (!payload.name) {
        if (errorEl) {
            errorEl.textContent = "Nama anggota wajib diisi.";
            errorEl.style.display = "block";
        }

        return;
    }

    const url = editingMemberId
        ? `${API_URL}/members/${editingMemberId}`
        : `${API_URL}/members`;

    const method = editingMemberId ? "PUT" : "POST";

    try {
        const response = await fetch(url, {
            method,
            headers: {
                "Content-Type": "application/json",
                Accept: "application/json"
            },
            body: JSON.stringify(payload),
        });

        const result = await response.json().catch(() => ({}));

        if (!response.ok) {
            if (response.status === 422 && result.errors) {
                throw new Error(
                    Object.values(result.errors).flat().join("\n")
                );
            }

            throw new Error(
                result.message || "Gagal menyimpan data anggota."
            );
        }

        alert(result.message || "Data anggota berhasil disimpan.");

        resetMemberForm();

        await loadMembers();

    } catch (error) {
        if (errorEl) {
            errorEl.textContent = error.message;
            errorEl.style.display = "block";
        } else {
            alert(error.message);
        }
    }
}

async function deleteMember(id) {
    if (!id) return;

    if (!confirm("Yakin ingin menghapus anggota ini?")) return;

    try {
        const response = await fetch(`${API_URL}/members/${id}`, {
            method: "DELETE",
            headers: {
                Accept: "application/json"
            }
        });

        const result = await response.json().catch(() => ({}));

        if (!response.ok) {
            throw new Error(
                result.message || "Gagal menghapus anggota."
            );
        }

        alert(result.message || "Anggota berhasil dihapus.");

        if (String(editingMemberId) === String(id)) {
            resetMemberForm();
        }

        await loadMembers();

    } catch (error) {
        alert(error.message);
    }
}

/* =========================================================
   PEMINJAMAN DAN PENGEMBALIAN
========================================================= */

function updateReturnLoanPreview() {
    const loanId = getVal("returnLoanSelect");
    const memberDisplay = getEl("returnMemberDisplay");
    const booksDisplay = getEl("returnBooksDisplay");

    if (!memberDisplay || !booksDisplay) return;

    const loan = loansCache.find(
        (item) => String(item.id) === String(loanId)
    );

    if (!loan) {
        memberDisplay.value = "";
        booksDisplay.value = "";
        return;
    }

    const memberName =
        loan.member?.name ??
        loan.member_name ??
        membersCache.find(
            (member) => String(member.id) === String(loan.member_id)
        )?.name ??
        "-";

    const details = Array.isArray(loan.details) ? loan.details : [];
    const bookLines = details.map((detail) => {
        const title =
            detail.book?.title ??
            detail.book_title ??
            detail.title ??
            "Buku tidak ditemukan";
        const quantity = Number(detail.quantity ?? detail.qty ?? 1);
        return `${title} (x${quantity})`;
    });

    if (bookLines.length === 0) {
        const fallbackTitle =
            loan.book?.title ?? loan.book_title ?? "Detail buku tidak tersedia";
        bookLines.push(fallbackTitle);
    }

    memberDisplay.value = memberName;
    booksDisplay.value = bookLines.join("\n");
}

function populateLoanDropdowns() {
    const memberSelect = getEl("loanMemberSelect");
    const bookSelect = getEl("loanBookSelect");
    const returnSelect = getEl("returnLoanSelect");

    // Dropdown anggota untuk form peminjaman.
    if (memberSelect) {
        const previousValue = memberSelect.value;
        memberSelect.innerHTML = `
            <option value="">-- Pilih Anggota --</option>
        ` + membersCache.map((member) => `
            <option value="${escapeHtml(member.id)}">
                ${escapeHtml(member.member_code ?? member.code ?? "")}
                ${escapeHtml(member.name ?? "")}
            </option>
        `).join("");
        if (previousValue) memberSelect.value = previousValue;
    }

    // Dropdown buku untuk form peminjaman.
    if (bookSelect) {
        const previousValue = bookSelect.value;
        bookSelect.innerHTML = `
            <option value="">-- Pilih Buku --</option>
        ` + booksCache.map((book) => `
            <option value="${escapeHtml(book.id)}">
                ${escapeHtml(book.title ?? "Tanpa judul")}
                (Stok tersedia: ${Number(book.available_stock ?? getBookStock(book))})
            </option>
        `).join("");
        if (previousValue) bookSelect.value = previousValue;
    }

    // Hanya tampilkan transaksi yang sudah disetujui dan belum selesai.
    if (returnSelect) {
        const unavailableLoanIds = new Set(
            returnsCache
                .filter((item) => ["pending", "approved"].includes(
                    String(item.status ?? "").toLowerCase()
                ))
                .map((item) => String(item.loan_id))
        );

        const activeLoans = loansCache.filter((loan) => {
            const status = String(loan.status ?? "").toLowerCase();
            const isApproved = /approved|disetujui|dipinjam|borrowed|active/i.test(status);
            const isClosed = /returned|completed|selesai|rejected|ditolak|cancelled|dibatalkan/i.test(status);
            const hasActiveOrApprovedReturn = unavailableLoanIds.has(String(loan.id));
            const hasBookDetails = Array.isArray(loan.details) && loan.details.length > 0;
            return isApproved && !isClosed && !hasActiveOrApprovedReturn && hasBookDetails;
        });

        const previousValue = returnSelect.value;
        returnSelect.innerHTML = `
            <option value="">-- Pilih Peminjaman / Anggota --</option>
        ` + activeLoans.map((loan) => {
            const memberName =
                loan.member?.name ??
                loan.member_name ??
                membersCache.find((member) => String(member.id) === String(loan.member_id))?.name ??
                `Anggota #${loan.member_id ?? "-"}`;
            const loanCode = loan.loan_code ?? loan.code ?? `PNJ-${loan.id}`;
            return `
                <option value="${escapeHtml(loan.id)}">
                    ${escapeHtml(loanCode)} - ${escapeHtml(memberName)}
                </option>
            `;
        }).join("");

        if (previousValue && activeLoans.some((loan) => String(loan.id) === String(previousValue))) {
            returnSelect.value = previousValue;
        }

        updateReturnLoanPreview();
    }
}

function renderLoansTable(items) {
    const tbody = getEl("loansTableBody");

    if (!tbody) return;

    // Pastikan judul kolom Aksi selalu di tengah
    const actionHeader = tbody
        .closest("table")
        ?.querySelector("thead th:last-child");

    if (actionHeader) {
        actionHeader.style.setProperty("text-align", "center", "important");
    }

    if (!Array.isArray(items) || items.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="7" style="text-align:center;">
                    Belum ada data peminjaman.
                </td>
            </tr>
        `;
        return;
    }

    tbody.innerHTML = items.map((l, idx) => {

        // Mengambil nama anggota
        const memberName =
            l.member?.name ??
            l.member_name ??
            "-";

        // Mengambil semua buku dari details
        let bookTitle = "-";

        if (Array.isArray(l.details) && l.details.length > 0) {
            bookTitle = l.details
                .map(detail => {
                    const title =
                        detail.book?.title ??
                        detail.book_title ??
                        detail.title ??
                        "Buku tidak ditemukan";

                    const quantity =
                        Number(detail.quantity ?? detail.qty ?? 1);

                    return `${title} (x${quantity})`;
                })
                .join(", ");
        } else if (Array.isArray(l.books) && l.books.length > 0) {
            bookTitle = l.books
                .map(book => {
                    if (typeof book === "string") {
                        return book;
                    }

                    const title =
                        book.title ??
                        book.book?.title ??
                        "Buku tidak ditemukan";

                    const quantity =
                        Number(book.quantity ?? book.qty ?? 1);

                    return `${title} (x${quantity})`;
                })
                .join(", ");
        } else {
            bookTitle =
                l.book?.title ??
                l.book_title ??
                "-";
        }

        // Status peminjaman
        const status = String(l.status ?? "").toLowerCase();
        const isReturned = /kembali|returned|completed/i.test(status);

        const badgeClass = isReturned
            ? "stock-badge"
            : "stock-badge low";

        const isPending = status === "pending";
        const canDelete = status === "pending" || status === "rejected";

        let actionButtons = "";

        if (isPending) {
            actionButtons += `
                <button
                    type="button"
                    onclick="approveLoan(${Number(l.id)})"
                    style="background:#16a34a;color:#fff;border:none;padding:6px 10px;border-radius:6px;cursor:pointer;margin:2px 4px 2px 0;">
                    Setujui
                </button>
                <button
                    type="button"
                    onclick="rejectLoan(${Number(l.id)})"
                    style="background:#d97706;color:#fff;border:none;padding:6px 10px;border-radius:6px;cursor:pointer;margin:2px 4px 2px 0;">
                    Tolak
                </button>
            `;
        }

        if (canDelete) {
            actionButtons += `
                <button
                    type="button"
                    class="btn-delete btn-delete-loan"
                    data-loan-id="${escapeHtml(l.id)}">
                    Hapus
                </button>
            `;
        }

        if (!actionButtons) {
            actionButtons = "-";
        }

        return `
            <tr>
                <td>${idx + 1}</td>

                <td>${escapeHtml(memberName)}</td>

                <td>${escapeHtml(bookTitle)}</td>

                <td>${escapeHtml(l.loan_date ?? "-")}</td>

                <td>${escapeHtml(l.due_date ?? "-")}</td>

                <td>
                    <span class="${badgeClass}">
                        ${escapeHtml(l.status ?? "Dipinjam")}
                    </span>
                </td>

                <td style="text-align: center !important; white-space: nowrap;">${actionButtons}</td>
            </tr>
        `;
    }).join("");
}


/* =========================================================
   ACC PENGEMBALIAN
========================================================= */

async function approveReturn(id) {
    if (!id) return;

    if (!confirm(
        "Apakah Anda yakin ingin menyetujui pengembalian ini?"
    )) {
        return;
    }

    try {
        const response = await fetch(
            `${API_URL}/loan-returns/${id}/approve`,
            {
                method: "POST",
                headers: {
                    Accept: "application/json"
                }
            }
        );

        const result = await response.json().catch(() => ({}));

        if (!response.ok) {
            throw new Error(
                result.message || "Gagal menyetujui pengembalian."
            );
        }

        alert(result.message || "Pengembalian berhasil disetujui.");

        await Promise.all([
            loadReturns(),
            loadLoans(),
            loadBooks(currentPage)
        ]);

    } catch (error) {
        alert(error.message);
        console.error("Approve return:", error);
    }
}

/* =========================================================
   TOLAK PENGEMBALIAN
========================================================= */

async function rejectReturn(id) {
    if (!id) return;

    const notes = prompt(
        "Masukkan alasan penolakan pengembalian:"
    );

    if (notes === null) return;

    if (!notes.trim()) {
        alert("Alasan penolakan wajib diisi.");
        return;
    }

    try {
        const response = await fetch(
            `${API_URL}/loan-returns/${id}/reject`,
            {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    Accept: "application/json"
                },
                body: JSON.stringify({
                    notes: notes.trim()
                })
            }
        );

        const result = await response.json().catch(() => ({}));

        if (!response.ok) {
            const validationMessage = result.errors
                ? Object.values(result.errors).flat().join("\n")
                : "";

            throw new Error(
                validationMessage ||
                result.message ||
                "Gagal menolak pengembalian."
            );
        }

        alert(result.message || "Pengembalian berhasil ditolak.");

        await Promise.all([
            loadReturns(),
            loadLoans(),
            loadBooks(currentPage)
        ]);

    } catch (error) {
        alert(error.message);
        console.error("Reject return:", error);
    }
}


/* TABEL RIWAYAT PENGEMBALIAN */


function renderReturnsTable(items) {
    const tbody = getEl("returnsTableBody");

    if (!tbody) return;

    const returns = Array.isArray(items) ? items : [];

    if (returns.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="7" style="text-align:center;">
                    Belum ada riwayat pengembalian.
                </td>
            </tr>
        `;
        return;
    }

    tbody.innerHTML = returns.map((item, idx) => {
        const memberName =
            item.member?.name ??
            item.member_name ??
            "-";

        const bookTitle =
            item.books_summary ??
            item.book?.title ??
            item.book_title ??
            (
                Array.isArray(item.books)
                    ? item.books.join(", ")
                    : "-"
            );

        const returnDate =
            item.return_date ??
            item.returned_at ??
            "-";

        const rawStatus = String(item.status ?? "pending").toLowerCase();
        const statusLabels = {
            pending: "Menunggu Persetujuan",
            approved: "Disetujui",
            rejected: "Ditolak",
            completed: "Selesai"
        };
        const status = statusLabels[rawStatus] ?? rawStatus;

        const isPending = rawStatus === "pending";

        let actionButtons = "-";

        if (isPending) {
            actionButtons = `
                <button
                    type="button"
                    class="btn-approve-return"
                    data-return-id="${escapeHtml(item.id)}">
                    ACC
                </button>

                <button
                    type="button"
                    class="btn-reject-return"
                    data-return-id="${escapeHtml(item.id)}">
                    Tolak
                </button>
            `;
        }

        const badgeClass = isPending
            ? "stock-badge low"
            : "stock-badge";

        return `
            <tr>
                <td>${idx + 1}</td>

                <td>${escapeHtml(memberName)}</td>

                <td>${escapeHtml(bookTitle)}</td>

                <td>${escapeHtml(returnDate)}</td>

                <td>
                    <span class="${badgeClass}">
                        ${escapeHtml(status)}
                    </span>
                </td>

                <td>
                    <div style="display:flex; gap:6px;">
                        ${actionButtons}
                    </div>
                </td>
            </tr>
        `;
    }).join("");
}

/* AMBIL DATA PEMINJAMAN */

async function loadLoans() {
    try {
        const response = await fetch(`${API_URL}/loans`, {
            headers: {
                Accept: "application/json"
            }
        });

        const result = await response.json().catch(() => ({}));

        if (!response.ok) {
            console.error("Gagal mengambil data peminjaman:", result);
            return;
        }

        loansCache = extractArrayPayload(result, "loans");

        renderLoansTable(loansCache);

        populateLoanDropdowns();

    } catch (error) {
        console.error("Error loadLoans:", error);
    }
}

/* AMBIL DATA RIWAYAT PENGEMBALIAN */

async function loadReturns() {
    const tbody = getEl("returnsTableBody");

    if (tbody) {
        tbody.innerHTML = `
            <tr>
                <td colspan="6" style="text-align:center;">
                    Memuat data pengembalian...
                </td>
            </tr>
        `;
    }

    try {
        const response = await fetch(`${API_URL}/loan-returns`, {
            headers: {
                Accept: "application/json"
            }
        });

        const result = await response.json().catch(() => ({}));

        if (!response.ok) {
            console.error(
                "Gagal mengambil data pengembalian:",
                response.status,
                result
            );

            if (tbody) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="6" style="text-align:center;">
                            Gagal mengambil data pengembalian.
                        </td>
                    </tr>
                `;
            }

            return;
        }

        returnsCache = extractArrayPayload(result, "returns");

        renderReturnsTable(returnsCache);
        populateLoanDropdowns();

    } catch (error) {
        console.error("Error loadReturns:", error);

        if (tbody) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="6" style="text-align:center;">
                        Koneksi ke server gagal.
                    </td>
                </tr>
            `;
        }
    }
}

/* TAMBAH PEMINJAMAN */

async function saveLoan(event) {
    event.preventDefault();

    const errorEl = getEl("loanFormError");

    if (errorEl) {
        errorEl.textContent = "";
        errorEl.style.display = "none";
    }

    const payload = {
        member_id: Number(getVal("loanMemberSelect")),
        items: [
            {
                book_id: Number(getVal("loanBookSelect")),
                qty: 1,
            },
        ],
    };

    try {
        const response = await fetch(`${API_URL}/loans`, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                Accept: "application/json",
            },
            body: JSON.stringify(payload),
        });

        const result = await response.json().catch(() => ({}));

        if (!response.ok) {
            if (response.status === 422 && result.errors) {
                throw new Error(
                    Object.values(result.errors).flat().join("\n")
                );
            }

            throw new Error(
                result.message || "Gagal menyimpan peminjaman."
            );
        }

        alert(result.message || "Peminjaman berhasil dicatat.");

        getEl("loanForm")?.reset();

        await Promise.all([
            loadLoans(),
            loadBooks(currentPage),
            loadReturns(),
        ]);

    } catch (error) {
        if (errorEl) {
            errorEl.textContent = error.message;
            errorEl.style.display = "block";
        } else {
            alert(error.message);
        }
    }
}

async function approveLoan(id) {
    if (!confirm("Setujui peminjaman ini? Stok buku akan berkurang.")) {
        return;
    }

    const errorEl = getEl("loanFormError");
    if (errorEl) {
        errorEl.textContent = "";
        errorEl.style.display = "none";
    }

    try {
        const response = await fetch(`${API_URL}/loans/${id}/approve`, {
            method: "POST",
            headers: {
                Accept: "application/json",
            },
        });

        const result = await response.json().catch(() => ({}));

        if (!response.ok) {
            if (response.status === 422 && result.errors) {
                throw new Error(
                    Object.values(result.errors).flat().join("\n")
                );
            }

            throw new Error(
                result.message || "Gagal menyetujui peminjaman."
            );
        }

        alert(result.message || "Peminjaman disetujui.");

        await Promise.all([
            loadLoans(),
            loadBooks(currentPage),
            loadReturns(),
        ]);
    } catch (error) {
        if (errorEl) {
            errorEl.textContent = error.message;
            errorEl.style.display = "block";
        } else {
            alert(error.message);
        }
    }
}

async function rejectLoan(id) {
    if (!confirm("Tolak peminjaman ini? Stok buku tidak akan berubah.")) {
        return;
    }

    const errorEl = getEl("loanFormError");
    if (errorEl) {
        errorEl.textContent = "";
        errorEl.style.display = "none";
    }

    try {
        const response = await fetch(`${API_URL}/loans/${id}/reject`, {
            method: "POST",
            headers: {
                Accept: "application/json",
            },
        });

        const result = await response.json().catch(() => ({}));

        if (!response.ok) {
            if (response.status === 422 && result.errors) {
                throw new Error(
                    Object.values(result.errors).flat().join("\n")
                );
            }

            throw new Error(
                result.message || "Gagal menolak peminjaman."
            );
        }

        alert(result.message || "Peminjaman ditolak.");

        await Promise.all([
            loadLoans(),
            loadBooks(currentPage),
            loadReturns(),
        ]);
    } catch (error) {
        if (errorEl) {
            errorEl.textContent = error.message;
            errorEl.style.display = "block";
        } else {
            alert(error.message);
        }
    }
}

/* HAPUS PEMINJAMAN */

async function deleteLoan(id) {
    if (!id) return;

    if (!confirm("Yakin ingin menghapus transaksi peminjaman ini?")) {
        return;
    }

    try {
        const response = await fetch(`${API_URL}/loans/${id}`, {
            method: "DELETE",
            headers: {
                Accept: "application/json"
            }
        });

        const result = await response.json().catch(() => ({}));

        if (!response.ok) {
            throw new Error(
                result.message || "Gagal menghapus peminjaman."
            );
        }

        alert(result.message || "Data peminjaman berhasil dihapus.");

        await Promise.all([
            loadLoans(),
            loadBooks(currentPage),
            loadReturns()
        ]);

    } catch (error) {
        alert(error.message);
    }
}

/* =========================================================
   PROSES PENGAJUAN PENGEMBALIAN
========================================================= */

async function processReturn(event) {
    event.preventDefault();

    const errorEl = getEl("returnFormError");
    if (errorEl) {
        errorEl.textContent = "";
        errorEl.style.display = "none";
    }

    const loanId = getVal("returnLoanSelect");
    const returnDate = getVal("returnDateInput");
    const loan = loansCache.find((item) => String(item.id) === String(loanId));

    if (!loanId || !loan) {
        const message = "Pilih transaksi peminjaman terlebih dahulu.";
        if (errorEl) {
            errorEl.textContent = message;
            errorEl.style.display = "block";
        } else alert(message);
        return;
    }

    if (!returnDate) {
        const message = "Tanggal kembali wajib diisi.";
        if (errorEl) {
            errorEl.textContent = message;
            errorEl.style.display = "block";
        } else alert(message);
        return;
    }

    const details = Array.isArray(loan.details) ? loan.details : [];
    if (details.length === 0) {
        const message = "Detail buku pada transaksi peminjaman tidak ditemukan.";
        if (errorEl) {
            errorEl.textContent = message;
            errorEl.style.display = "block";
        } else alert(message);
        return;
    }

    // Controller LoanReturnApiController menerima daftar detail buku.
    // Kondisi default adalah baik; sesuaikan jika kondisi buku berbeda.
    const payload = {
        loan_id: Number(loanId),
        return_date: returnDate,
        books: details.map((detail) => ({
            loan_detail_id: Number(detail.id),
            quantity: Number(detail.quantity ?? detail.qty ?? 1),
            condition: "good",
            notes: null
        }))
    };

    try {
        const response = await fetch(`${API_URL}/loan-returns`, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                Accept: "application/json"
            },
            body: JSON.stringify(payload)
        });

        const result = await response.json().catch(() => ({}));
        if (!response.ok) {
            const validationMessage = result.errors
                ? Object.values(result.errors).flat().join("\n")
                : "";
            throw new Error(
                validationMessage || result.message || "Gagal mengajukan pengembalian."
            );
        }

        alert(result.message || "Pengajuan pengembalian berhasil dicatat dan menunggu ACC.");
        getEl("returnForm")?.reset();
        updateReturnLoanPreview();

        await Promise.all([loadLoans(), loadReturns(), loadBooks(currentPage)]);
    } catch (error) {
        if (errorEl) {
            errorEl.textContent = error.message;
            errorEl.style.display = "block";
        } else alert(error.message);
        console.error("Process return:", error);
    }
}



/* =========================================================
   CONTAINER DAN ROUTING SEMUA MENU
========================================================= */

function ensureRouteContainers() {
    const main =
        document.querySelector(".main-content") ||
        document.querySelector("main") ||
        document.body;

    let dashView = getEl("dashboardView");
    let booksView = getEl("booksView");
    let categoriesView = getEl("categoriesView");
    let membersView = getEl("membersView");
    let loansView = getEl("loansView");
    let returnsView = getEl("returnsView");

    const booksSection =
        getEl("booksSection") ||
        document.querySelector(".book-section") ||
        getBooksTbody()?.closest(".card, .section, .panel") ||
        null;

        if (!booksView) {
        booksView = document.createElement("section");
        booksView.id = "booksView";
        booksView.className = "route-view";

        if (booksSection) {
            booksSection.parentNode.insertBefore(booksView, booksSection);
            booksView.appendChild(booksSection);
        } else {
            main.appendChild(booksView);
        }
    }

    if (!booksView.querySelector("table")) {
        booksView.insertAdjacentHTML("beforeend", `
            <div class="category-section book-section">
                <div class="section-header">
                    <h2>Data Buku</h2>
                    <p>Daftar koleksi buku perpustakaan AYOMOCO.</p>
                </div>

                <div class="table-toolbar">
                    <input type="text" id="searchInput" placeholder="Cari buku..." />

                    <div class="toolbar-actions">
                        <button type="button" id="addBookButton" class="btn-add">Tambah Buku</button>
                        <button type="button" id="refreshButton" class="btn-refresh">Muat Ulang</button>
                    </div>
                </div>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Judul</th>
                                <th>Penulis</th>
                                <th>Kategori</th>
                                <th>Penerbit</th>
                                <th>Tahun</th>
                                <th>Stok</th>
                                <th>Rak</th>
                                <th style="text-align: center !important;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="booksTableBody"></tbody>
                    </table>
                </div>
            </div>
        `);
    }
    if (!categoriesView) {
        categoriesView = document.createElement("section");
        categoriesView.id = "categoriesView";
        categoriesView.className = "route-view";

        categoriesView.innerHTML = `
            <div class="category-section">
                <div class="section-header">
                    <h2>Data Kategori</h2>
                    <p>Kelola kategori buku perpustakaan AYOMOCO.</p>
                </div>

                <form id="categoryForm" class="category-form-inline">
                    <input
                        type="text"
                        id="categoryNameInput"
                        placeholder="Nama kategori (contoh: Fiksi, Sejarah)..."
                        required
                    />

                    <button
                        type="submit"
                        id="saveCategoryButton"
                        class="btn-add">
                        Tambah Kategori
                    </button>

                    <button
                        type="button"
                        id="cancelCategoryEditButton"
                        class="btn-cancel"
                        hidden>
                        Batal
                    </button>

                    <button
                        type="button"
                        id="refreshCategoriesButton"
                        class="btn-refresh">
                        Muat Ulang
                    </button>
                </form>

                <div
                    id="categoryFormError"
                    class="status-message error"
                    style="display:none;">
                </div>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Nama Kategori</th>
                                <th>Jumlah Buku</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody id="categoriesTableBody">
                            <tr>
                                <td colspan="4" style="text-align:center;">
                                    Memuat data kategori...
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        `;

        main.appendChild(categoriesView);
    }

    if (!membersView) {
        membersView = document.createElement("section");
        membersView.id = "membersView";
        membersView.className = "route-view";

        membersView.innerHTML = `
            <div class="category-section">
                <div class="section-header">
                    <h2>Data Anggota</h2>
                    <p>Kelola data anggota perpustakaan AYOMOCO.</p>
                </div>

                <form id="memberForm" class="category-form-inline">
                    <input
                        type="text"
                        id="memberCodeInput"
                        placeholder="Kode (opsional, mis: AGT-001)"
                    />

                    <input
                        type="text"
                        id="memberNameInput"
                        placeholder="Nama lengkap"
                        required
                    />

                    <input
                        type="email"
                        id="memberEmailInput"
                        placeholder="Email"
                    />

                    <input
                        type="text"
                        id="memberPhoneInput"
                        placeholder="No. Telepon"
                    />

                    <button
                        type="submit"
                        id="saveMemberButton"
                        class="btn-add">
                        Tambah Anggota
                    </button>

                    <button
                        type="button"
                        id="cancelMemberEditButton"
                        class="btn-cancel"
                        hidden>
                        Batal
                    </button>
                </form>

                <div class="table-toolbar">
                    <input
                        type="text"
                        id="memberSearchInput"
                        placeholder="Cari nama atau kode anggota..."
                    />

                    <div class="toolbar-actions">
                        <button
                            type="button"
                            id="refreshMembersButton"
                            class="btn-refresh">
                            Muat Ulang
                        </button>
                    </div>
                </div>

                <div
                    id="memberFormError"
                    class="status-message error"
                    style="display:none;">
                </div>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Kode</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Telepon</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody id="membersTableBody">
                            <tr>
                                <td colspan="6" style="text-align:center;">
                                    Memuat data anggota...
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        `;

        main.appendChild(membersView);
    }

   
    if (!loansView) {
        loansView = document.createElement("section");
        loansView.id = "loansView";
        loansView.className = "route-view";

        loansView.innerHTML = `
            <div class="category-section">
                <div class="section-header">
                    <h2>Data Peminjaman</h2>
                    <p>Catat dan pantau transaksi peminjaman buku.</p>
                </div>

                <form id="loanForm" class="category-form-inline">
                    <select id="loanMemberSelect" required>
                        <option value="">-- Pilih Anggota --</option>
                    </select>

                    <select id="loanBookSelect" required>
                        <option value="">-- Pilih Buku --</option>
                    </select>

                    <input type="date" id="loanDateInput" required />

                    <input type="date" id="loanDueDateInput" required />

                    <button type="submit" class="btn-add">
                        Catat Peminjaman
                    </button>

                    <button
                        type="button"
                        id="refreshLoansButton"
                        class="btn-refresh">
                        Muat Ulang
                    </button>
                </form>

                <div
                    id="loanFormError"
                    class="status-message error"
                    style="display:none;">
                </div>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Anggota</th>
                                <th>Buku</th>
                                <th>Tgl Pinjam</th>
                                <th>Jatuh Tempo</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody id="loansTableBody">
                            <tr>
                                <td colspan="7" style="text-align:center;">
                                    Memuat data peminjaman...
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        `;

        main.appendChild(loansView);
    }

    if (!returnsView) {
        returnsView = document.createElement("section");
        returnsView.id = "returnsView";
        returnsView.className = "route-view";

        returnsView.innerHTML = `
            <div class="category-section">
                <div class="section-header">
                    <h2>Data Pengembalian</h2>
                    <p>Catat dan pantau transaksi pengembalian buku.</p>
                </div>

                <form id="returnForm" class="category-form-inline">
                    <select id="returnLoanSelect" required>
                        <option value="">-- Pilih Peminjaman / Anggota --</option>
                    </select>

                    <input
                        type="text"
                        id="returnMemberDisplay"
                        placeholder="Nama anggota terisi otomatis"
                        readonly
                    />

                    <textarea
                        id="returnBooksDisplay"
                        placeholder="Seluruh buku dalam transaksi terisi otomatis"
                        rows="2"
                        readonly
                    ></textarea>

                    <input
                        type="date"
                        id="returnDateInput"
                        required
                    />

                    <button type="submit" class="btn-add">
                        Catat Pengembalian
                    </button>

                    <button
                        type="button"
                        id="refreshReturnsButton"
                        class="btn-refresh">
                        Muat Ulang
                    </button>
                </form>

                <div
                    id="returnFormError"
                    class="status-message error"
                    style="display:none;">
                </div>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Anggota</th>
                                <th>Buku</th>
                                <th>Tgl Kembali</th>
                                <th>Status</th>
                                <th style="text-align:center;">Aksi</th>
                            </tr>
                        </thead>

                        <tbody id="returnsTableBody">
                            <tr>
                                <td colspan="6" style="text-align:center;">
                                    Memuat data pengembalian...
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        `;

        main.appendChild(returnsView);
    }


    if (!dashView) {
        dashView = document.createElement("section");
        dashView.id = "dashboardView";
        dashView.className = "route-view";

        const welcome = main.querySelector(".welcome");
        const statistics = main.querySelector(".statistics");

        if (welcome) dashView.appendChild(welcome);
        if (statistics) dashView.appendChild(statistics);

        const panels = document.createElement("div");
        panels.className = "dashboard-panels";

        panels.innerHTML = `
            <div class="panel-card">
                <div class="panel-header">
                    <div>
                        <h3>Stok buku per kategori</h3>
                        <p>
                            Perbandingan jumlah stok buku
                            berdasarkan kategori
                        </p>
                    </div>

                    <a href="#books" class="panel-link">
                        Data Buku
                    </a>
                </div>

                <div id="dashCategorySummary"></div>
            </div>

            <div class="panel-card">
                <div class="panel-header">
                    <div>
                        <h3>Koleksi Terbaru</h3>
                        <p>5 buku terakhir yang tercatat di sistem</p>
                    </div>
                </div>

                <ul class="recent-list" id="dashRecentList"></ul>
            </div>
        `;

        dashView.appendChild(panels);

        if (booksView && booksView.parentNode === main) {
            main.insertBefore(dashView, booksView);
        } else {
            main.prepend(dashView);
        }
    }

        // Pindahkan judul Dashboard + Administrator ke paling atas
    const teks = Array.from(main.querySelectorAll("p")).find((el) =>
        el.textContent.includes("Selamat datang di sistem inventory")
    );

    let header = teks;

    while (
        header &&
        header.parentElement !== main &&
        !header.textContent.includes("Administrator")
    ) {
        header = header.parentElement;
    }

    if (header && header.textContent.includes("Administrator")) {
        main.prepend(header);
    }

        // Pindahkan footer ke paling bawah
    const footer =
        main.querySelector("footer") ||
        Array.from(main.querySelectorAll("p, div, small")).find(
            (el) =>
                el.children.length === 0 &&
                el.textContent.includes("© 2026 AYOMOCO")
        );

    if (footer) {
        main.appendChild(footer);
    }

    return {
        dashView,
        booksView,
        categoriesView,
        membersView,
        loansView,
        returnsView
    };
}

/* =========================================================
   DASHBOARD
========================================================= */

function renderDashboardSummary(rows) {
    ensureRouteContainers();

    const list = Array.isArray(rows) ? rows : [];

    const catBox = getEl("dashCategorySummary");
    const recentBox = getEl("dashRecentList");

    if (catBox) {
        const totals = new Map();

        for (const b of list) {
            const name =
                b.category?.name ??
                b.category_name ??
                b.category_id ??
                "Tanpa Kategori";

            totals.set(
                name,
                (totals.get(name) || 0) + getBookStock(b)
            );
        }

        if (!totals.size) {
            catBox.innerHTML = `
                <div class="status-message">
                    Belum ada data kategori.
                </div>
            `;
        } else {
            const maxVal = Math.max(...totals.values(), 1);

            catBox.innerHTML = Array.from(totals.entries())
                .map(([name, qty]) => {
                    const pct = Math.max(
                        6,
                        Math.round((qty / maxVal) * 100)
                    );

                    return `
                        <div class="category-row">
                            <div class="category-meta">
                                <span>${escapeHtml(name)}</span>
                                <strong>${qty}</strong>
                            </div>

                            <div class="progress-track">
                                <div
                                    class="progress-fill"
                                    style="width:${pct}%">
                                </div>
                            </div>
                        </div>
                    `;
                })
                .join("");
        }
    }

    if (recentBox) {
        const top = list.slice(0, 5);

        recentBox.innerHTML = top.length
            ? top.map((b) => {
                const stock = getBookStock(b);

                const badgeClass = stock <= 3
                    ? "stock-badge low"
                    : "stock-badge";

                return `
                    <li class="recent-item">
                        <div>
                            <div>
                                <strong>${escapeHtml(b.title ?? "-")}</strong>
                            </div>

                            <small>${escapeHtml(b.author ?? "-")}</small>
                        </div>

                        <span class="${badgeClass}">
                            ${stock}
                        </span>
                    </li>
                `;
            }).join("")
            : `
                <li class="recent-item">
                    <span>Belum ada buku.</span>
                </li>
            `;
    }
}

/* =========================================================
   ROUTING
========================================================= */

function getRouteFromLabel(label) {
    const clean = String(label || "").toLowerCase().trim();

    if (clean.includes("dashboard")) return "dashboard";
    if (clean.includes("data buku") || clean === "buku") return "books";
    if (clean.includes("kategori")) return "categories";
    if (clean.includes("anggota")) return "members";
    if (clean.includes("peminjaman")) return "loans";
    if (clean.includes("pengembalian")) return "returns";

    return null;
}

function syncAyomocoRoute() {
    const views = ensureRouteContainers();

    const rawHash = (
        window.location.hash || ""
    ).toLowerCase().trim();

    const activeRoute =
        rawHash === "" ||
        rawHash === "#" ||
        rawHash === "#dashboard"
            ? "dashboard"
            : rawHash.replace(/^#/, "");

    const routeClasses = [
        "dashboard",
        "books",
        "categories",
        "members",
        "loans",
        "returns"
    ];

    routeClasses.forEach((r) => {
        document.body.classList.toggle(
            `view-${r}`,
            activeRoute === r
        );
    });

    views.dashView.style.display =
        activeRoute === "dashboard" ? "block" : "none";

    views.booksView.style.display =
        activeRoute === "books" ? "block" : "none";

    views.categoriesView.style.display =
        activeRoute === "categories" ? "block" : "none";

    views.membersView.style.display =
        activeRoute === "members" ? "block" : "none";

    views.loansView.style.display =
        activeRoute === "loans" ? "block" : "none";

    views.returnsView.style.display =
        activeRoute === "returns" ? "block" : "none";

    const navLinks = Array.from(
        document.querySelectorAll(
            ".sidebar .nav-link, .navigation a, aside a"
        )
    );

    navLinks.forEach((link) => {
        link.classList.remove(
            "active",
            "is-active",
            "current"
        );

        link.removeAttribute("aria-current");
    });

    const matched = navLinks.find((link) => {
        const routeAttr = (
            link.dataset.route || ""
        ).toLowerCase().trim();

        if (routeAttr) {
            return routeAttr === activeRoute;
        }

        const mapped = getRouteFromLabel(link.textContent);

        if (mapped) {
            return mapped === activeRoute;
        }

        const href = (
            link.getAttribute("href") || ""
        ).toLowerCase().trim();

        if (activeRoute === "dashboard") {
            return (
                href === "#dashboard" ||
                href.endsWith("/#dashboard") ||
                href === "#"
            );
        }

        return (
            href === `#${activeRoute}` ||
            href.endsWith(`/#${activeRoute}`)
        );
    });

    if (matched) {
        matched.classList.add("active");
        matched.setAttribute("aria-current", "page");
    }
    
    // Memuat data buku ketika menu Data Buku dibuka
if (activeRoute === "books") {
    loadBooks(currentPage).catch((error) => {
        console.error("Gagal membuka halaman Data Buku:", error);
    });
}

    if (activeRoute === "categories") {
        loadCategories().catch(() => {});
    }

    if (activeRoute === "members") {
        loadMembers().catch(() => {});
    }

    if (activeRoute === "loans") {
        Promise.all([
            loadMembers(),
            loadBooks(currentPage),
            loadLoans()
        ]).catch(() => {});
    }

    if (activeRoute === "returns") {
        Promise.all([
            loadMembers(),
            loadBooks(currentPage),
            loadLoans(),
            loadReturns()
        ]).catch(() => {});
    }
}

/* =========================================================
   EVENT LISTENER
========================================================= */

function bindEvents() {
    const bindings = [
        ["addBookButton", "click", openAddModal],
        ["closeModal", "click", hideModal],
        ["cancelModal", "click", hideModal],
        ["bookForm", "submit", saveBook],
        ["refreshButton", "click", () => loadBooks(currentPage)],

        ["categoryForm", "submit", saveCategory],
        ["cancelCategoryEditButton", "click", resetCategoryForm],
        ["refreshCategoriesButton", "click", () => loadCategories()],

        ["memberForm", "submit", saveMember],
        ["cancelMemberEditButton", "click", resetMemberForm],
        ["refreshMembersButton", "click", () => loadMembers()],

        ["loanForm", "submit", saveLoan],
        ["refreshLoansButton", "click", () => loadLoans()],

        ["returnForm", "submit", processReturn],
        ["returnLoanSelect", "change", updateReturnLoanPreview],
        ["refreshReturnsButton", "click", () => Promise.all([loadLoans(), loadReturns()])],
    ];

    for (const [id, eventName, handler] of bindings) {
        const el = getEl(id);

        if (el && !el.dataset.bound) {
            el.dataset.bound = "1";
            el.addEventListener(eventName, handler);
        }
    }

    const searchInput = getEl("searchInput");

    if (searchInput && !searchInput.dataset.bound) {
        searchInput.dataset.bound = "1";

        let timer = null;

        searchInput.addEventListener("input", () => {
            clearTimeout(timer);

            timer = setTimeout(() => {
                loadBooks(1);
            }, 300);
        });
    }

    const memberSearchInput = getEl("memberSearchInput");

    if (memberSearchInput && !memberSearchInput.dataset.bound) {
        memberSearchInput.dataset.bound = "1";

        let timer = null;

        memberSearchInput.addEventListener("input", () => {
            clearTimeout(timer);

            timer = setTimeout(() => {
                loadMembers();
            }, 300);
        });
    }
}

/* =========================================================
   EVENT DELEGATION
========================================================= */

if (!window.__bookAppDelegated) {
    window.__bookAppDelegated = true;

    document.addEventListener("click", async (event) => {
        const navLink = event.target.closest(
            ".sidebar .nav-link, .navigation a, aside a"
        );

        if (navLink) {
            const href = (
                navLink.getAttribute("href") || ""
            ).trim();

            const targetRoute =
                (navLink.dataset.route || "").toLowerCase().trim() ||
                getRouteFromLabel(navLink.textContent);

            if (
                targetRoute &&
                (
                    href === "#" ||
                    href === "" ||
                    href.endsWith("/#")
                )
            ) {
                event.preventDefault();

                const nextHash = targetRoute === "dashboard"
                    ? "#dashboard"
                    : `#${targetRoute}`;

                if (window.location.hash !== nextHash) {
                    window.location.hash = nextHash;
                }

                syncAyomocoRoute();

                return;
            }
        }

        if (event.target.closest("#addBookButton")) {
            event.preventDefault();
            openAddModal();
            return;
        }

        if (event.target.closest("#closeModal, #cancelModal")) {
            event.preventDefault();
            hideModal();
            return;
        }

        /* EDIT KATEGORI */

        const editCatBtn = event.target.closest(
            ".btn-edit-category[data-category-id]"
        );

        if (editCatBtn) {
            const cat = categoriesCache.find(
                (c) => String(c.id) === String(editCatBtn.dataset.categoryId)
            );

            if (cat) {
                editingCategoryId = cat.id;

                const input = getEl("categoryNameInput");

                if (input) {
                    input.value = cat.name ?? cat.title ?? "";
                    input.focus();
                }

                setText(
                    "saveCategoryButton",
                    "Perbarui Kategori"
                );

                const cancelBtn = getEl("cancelCategoryEditButton");

                if (cancelBtn) {
                    cancelBtn.hidden = false;
                }
            }

            return;
        }

        /* HAPUS KATEGORI */

        const delCatBtn = event.target.closest(
            ".btn-delete-category[data-category-id]"
        );

        if (delCatBtn) {
            await deleteCategory(delCatBtn.dataset.categoryId);
            return;
        }

        /* EDIT ANGGOTA */

        const editMemberBtn = event.target.closest(
            ".btn-edit-member[data-member-id]"
        );

        if (editMemberBtn) {
            const m = membersCache.find(
                (item) => String(item.id) === String(editMemberBtn.dataset.memberId)
            );

            if (m) {
                editingMemberId = m.id;

                if (getEl("memberCodeInput")) {
                    getEl("memberCodeInput").value =
                        m.member_code ?? m.code ?? "";
                }

                if (getEl("memberNameInput")) {
                    getEl("memberNameInput").value = m.name ?? "";
                }

                if (getEl("memberEmailInput")) {
                    getEl("memberEmailInput").value = m.email ?? "";
                }

                if (getEl("memberPhoneInput")) {
                    getEl("memberPhoneInput").value = m.phone ?? "";
                }

                setText(
                    "saveMemberButton",
                    "Perbarui Anggota"
                );

                const cancelBtn = getEl("cancelMemberEditButton");

                if (cancelBtn) {
                    cancelBtn.hidden = false;
                }
            }

            return;
        }

        /* HAPUS ANGGOTA */

        const delMemberBtn = event.target.closest(
            ".btn-delete-member[data-member-id]"
        );

        if (delMemberBtn) {
            await deleteMember(delMemberBtn.dataset.memberId);
            return;
        }

        /* HAPUS PEMINJAMAN */

        const delLoanBtn = event.target.closest(
            ".btn-delete-loan[data-loan-id]"
        );

        if (delLoanBtn) {
            await deleteLoan(delLoanBtn.dataset.loanId);
            return;
        }

        /* ACC PENGEMBALIAN */

        const approveBtn = event.target.closest(
            ".btn-approve-return[data-return-id]"
        );

        if (approveBtn) {
            await approveReturn(approveBtn.dataset.returnId);
            return;
        }

        /* TOLAK PENGEMBALIAN */

        const rejectBtn = event.target.closest(
            ".btn-reject-return[data-return-id]"
        );

        if (rejectBtn) {
            await rejectReturn(rejectBtn.dataset.returnId);
            return;
        }


        /* EDIT BUKU */

        const editBtn = event.target.closest(
            ".btn-edit[data-book-id]"
        );

        if (editBtn) {
            try {
                const res = await fetch(
                    `${API_URL}/books/${editBtn.dataset.bookId}`,
                    {
                        headers: {
                            Accept: "application/json"
                        }
                    }
                );

                const json = await res.json();

                if (!res.ok) {
                    throw new Error("Gagal mengambil detail buku.");
                }

                openEditModal(json.data ?? json);

            } catch (error) {
                console.error(error);
                alert("Gagal memuat detail buku.");
            }

            return;
        }

        /* HAPUS BUKU */

        const deleteBtn = event.target.closest(
            ".btn-delete[data-book-id]"
        );

        if (deleteBtn) {
            await deleteBook(deleteBtn.dataset.bookId);
        }
    });
}

/* =========================================================
   INISIALISASI APLIKASI
========================================================= */

window.addEventListener("hashchange", syncAyomocoRoute);

function initializeApp() {
    ensureRouteContainers();

    bindEvents();

    syncAyomocoRoute();

    loadCategories().catch(() => {});
    loadBooks(1).catch(() => {});
    loadMembers().catch(() => {});
    loadLoans().catch(() => {});
    loadReturns().catch(() => {});
}

if (document.readyState === "loading") {
    document.addEventListener(
        "DOMContentLoaded",
        initializeApp
    );
} else {
    initializeApp();
}
