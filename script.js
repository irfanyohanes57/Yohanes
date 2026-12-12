const menuKulinerTangsel = [
    {
        id: 1,
        nama: "Kopi Susu Jago",
        kategori: "coffee",
        labelKategori: "Coffee",
        harga: 8000,
        deskripsi: "Perpaduan kopi pilihan dan susu creamy khas Kopi Jago.",
        favorit: false
    },
    {
        id: 2,
        nama: "Jago Americano",
        kategori: "coffee",
        labelKategori: "Coffee",
        harga: 8000,
        deskripsi: "Espresso hitam segar dengan karakter rasa kopi yang kuat.",
        favorit: false
    },
    {
        id: 3,
        nama: "Kopi Susu Oatside",
        kategori: "coffee",
        labelKategori: "Coffee",
        harga: 12000,
        deskripsi: "Kopi susu dengan susu oat nabati Oatside yang gurih dan lembut.",
        favorit: false
    },
    {
        id: 4,
        nama: "Citrus Cold Brew",
        kategori: "coffee",
        labelKategori: "Coffee",
        harga: 10000,
        deskripsi: "Cold brew menyegarkan dengan perpaduan rasa jeruk citrus.",
        favorit: false
    },
    {
        id: 5,
        nama: "Vanilla Latte",
        kategori: "coffee",
        labelKategori: "Coffee",
        harga: 10000,
        deskripsi: "Espresso lembut berpadu dengan susu dan aroma manis vanilla.",
        favorit: false
    },
    {
        id: 6,
        nama: "Salted Caramel Latte",
        kategori: "coffee",
        labelKategori: "Coffee",
        harga: 10000,
        deskripsi: "Kopi latte creamy dengan sentuhan manis-gurih salted caramel.",
        favorit: true
    },
    {
        id: 7,
        nama: "Mont Blanc Shake",
        kategori: "coffee",
        labelKategori: "Coffee",
        harga: 12000,
        deskripsi: "Minuman kopi kocok spesial dengan lapisan krim lembut di atasnya.",
        favorit: false
    },
    {
        id: 8,
        nama: "Jago Chocolate",
        kategori: "non-coffee",
        labelKategori: "Non-Coffee",
        harga: 12000,
        deskripsi: "Cokelat pekat dan creamy untuk pecinta minuman non-kopi.",
        favorit: false
    },
    {
        id: 9,
        nama: "Matcha Latte",
        kategori: "non-coffee",
        labelKategori: "Non-Coffee",
        harga: 12000,
        deskripsi: "Teh hijau matcha autentik berpadu dengan susu segar.",
        favorit: true
    }
];

function formatRupiah(angka) {
    return "Rp " + angka.toLocaleString("id-ID");
}

function renderMenu(filter = "all") {
    const grid = document.getElementById("menu-grid");
    grid.innerHTML = "";

    const filtered = filter === "all"
        ? menuKulinerTangsel
        : menuKulinerTangsel.filter(item => item.kategori === filter);

    filtered.forEach(item => {
        const card = document.createElement("div");
        card.className = "card";
        card.innerHTML = `
            <div>
                <span class="badge ${item.kategori}">${item.labelKategori}${item.favorit ? " ★ Rekomendasi" : ""}</span>
                <h3>${item.nama}</h3>
                <p>${item.deskripsi}</p>
            </div>
            <div class="price">${formatRupiah(item.harga)}</div>
        `;
        grid.appendChild(card);
    });
}

document.querySelectorAll(".filter-btn").forEach(btn => {
    btn.addEventListener("click", () => {
        document.querySelectorAll(".filter-btn").forEach(b => b.classList.remove("active"));
        btn.classList.add("active");
        renderMenu(btn.dataset.category);
    });
});

renderMenu();
