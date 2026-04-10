// function sendToWhatsApp() {
//     // 1. Ambil data dari input
//     const email = document.getElementById("email").value;
//     const subject = document.getElementById("subject").value;
//     const message = document.getElementById("message").value;

//     // 2. Ganti dengan nomor WhatsApp kamu (awali dengan kode negara, misal 62)
//     const nomorWA = "6289653153029";

//     // 3. Rangkai pesan (Gunakan %0A untuk baris baru)
//     const text =
//         `Halo, saya ingin bertanya:%0A%0A` +
//         `*Email:* ${email}%0A` +
//         `*Subject:* ${subject}%0A` +
//         `*Pesan:* ${message}`;

//     // 4. Buka URL WhatsApp
//     const url = `https://wa.me/${nomorWA}?text=${text}`;

//     window.open(url, "_blank").focus();
// }

// window.sendToWhatsApp = function () {
//     const message = document.getElementById("message").value;
//     // ... logika kirim WA kamu
//     alert("Pesan terkirim: " + message);
// };

window.sendToWhatsApp = function () {
    const email = document.getElementById("email").value;
    const subject = document.getElementById("subject").value;
    const message = document.getElementById("message").value;
    const nomorWA = "6289653153029";

    const text = `Halo, Kak Maulana:%0A%0A*Email:* ${email}%0A*Subject:* ${subject}%0A*Pesan:* ${message}`;
    window.open(`https://wa.me/${nomorWA}?text=${text}`, "_blank");
};
