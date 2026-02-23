document.addEventListener("DOMContentLoaded", function () {

    // Ambil produk dari URL
    const params = new URLSearchParams(window.location.search);
    const product = params.get("product") || "Daily Hairpin";

    const productInput = document.getElementById("productInput");
    if (productInput) {
        productInput.value = product;
    }

    // Submit ke WhatsApp
    const form = document.getElementById("orderForm");

    form.addEventListener("submit", function (e) {
        e.preventDefault();

        const name = document.getElementById("name").value;
        const qty = document.getElementById("qty").value;
        const address = document.getElementById("address").value;

        const message =
`Halo Geemesin 💕
Saya mau order:
Nama: ${name}
Produk: ${product}
Jumlah: ${qty}
Alamat: ${address}
Terimakasih sudah memesan`;

        const phone = "6285878060249"; // ganti kalau perlu
        const url = `https://wa.me/${phone}?text=${encodeURIComponent(message)}`;

        window.open(url, "_blank");
    });

});