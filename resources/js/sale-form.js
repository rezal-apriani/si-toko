/**
 * Form transaksi: tambah/hapus baris barang dan hitung perkiraan total.
 * Perhitungan di sini hanya untuk tampilan. Total yang disimpan
 * selalu dihitung ulang oleh SaleService di server.
 */

const rupiah = new Intl.NumberFormat("id-ID", {
    style: "currency",
    currency: "IDR",
    maximumFractionDigits: 0,
});

export function initSaleForm() {
    const form = document.getElementById("sale-form");

    if (!form) {
        return; // Bukan halaman transaksi baru.
    }

    const rows = document.getElementById("item-rows");
    const template = document.getElementById("item-row-template");
    const grandTotal = document.getElementById("grand-total");

    let nextIndex = Number(rows.dataset.nextIndex);

    function recalculate() {
        let total = 0;

        rows.querySelectorAll(".item-row").forEach((row) => {
            const option =
                row.querySelector(".product-select").selectedOptions[0];
            const quantityInput = row.querySelector(".quantity-input");

            const price = Number(option?.dataset.price ?? 0);
            const stock = Number(option?.dataset.stock ?? 0);
            const quantity = Number(quantityInput.value) || 0;

            const subtotal = price * quantity;

            // Peringatan dini bila jumlah melebihi stok (server tetap memeriksa ulang).
            quantityInput.classList.toggle(
                "border-danger",
                option?.value !== "" && quantity > stock,
            );

            row.querySelector(".price-cell").textContent = rupiah.format(price);
            row.querySelector(".subtotal-cell").textContent =
                rupiah.format(subtotal);

            total += subtotal;
        });

        grandTotal.textContent = rupiah.format(total);
    }

    // Menambahkan baris barang baru.
    document.getElementById("add-item").addEventListener("click", () => {
        const html = template.innerHTML.replaceAll(
            "__INDEX__",
            String(nextIndex),
        );

        rows.insertAdjacentHTML("beforeend", html);

        nextIndex++;

        recalculate();
    });

    // Satu listener untuk semua baris, termasuk baris yang ditambahkan belakangan.
    rows.addEventListener("click", (event) => {
        const button = event.target.closest(".remove-item");

        if (!button) {
            return;
        }

        if (rows.querySelectorAll(".item-row").length === 1) {
            alert("Transaksi minimal berisi satu barang.");
            return;
        }

        button.closest(".item-row").remove();

        recalculate();
    });

    // Memperbarui perhitungan ketika pilihan barang atau jumlah berubah.
    rows.addEventListener("change", recalculate);
    rows.addEventListener("input", recalculate);

    // Perhitungan awal ketika halaman dibuka.
    recalculate();
}
