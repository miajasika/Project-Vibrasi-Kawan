(function () {
    const mulai = document.getElementById("jam_mulai");
    const selesai = document.getElementById("jam_selesai");
    if (!mulai || !selesai) return;

    function hitungSelesai() {
        mulai.setCustomValidity("");

        if (!mulai.value) {
            selesai.value = "";
            return;
        }

        const [h, m] = mulai.value.split(":").map(Number);
        const total = h * 60 + m + 60;

        if (total >= 24 * 60) {
            selesai.value = "";
            mulai.setCustomValidity(
                "Jam mulai paling lambat 22:59 agar sesi 60 menit selesai sebelum tengah malam.",
            );
            return;
        }

        selesai.value =
            String(Math.floor(total / 60)).padStart(2, "0") +
            ":" +
            String(total % 60).padStart(2, "0");
    }

    mulai.addEventListener("input", hitungSelesai);
    hitungSelesai();
})();
