// Kalender untuk <input type="date" data-kalender>.
// Kalender bawaan browser tidak bisa mematikan tanggal tertentu, jadi dibuat sendiri:
// hari libur dicoret, dan muncul pemberitahuan kalau diklik.
// Daftar liburnya dari partials/data-libur.blade.php.

const BULAN = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
const HARI = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];

const sumber = document.getElementById('data-libur');
const daftarLibur = sumber ? JSON.parse(sumber.textContent) : [];
const semuaKalender = [];

const dua = (n) => String(n).padStart(2, '0');
const keTeks = (tahun, bulan, hari) => `${tahun}-${dua(bulan + 1)}-${dua(hari)}`;
const liburPada = (tanggal) => daftarLibur.find((l) => tanggal >= l.mulai && tanggal <= l.selesai);

function tampilan(tanggal) {
    const [tahun, bulan, hari] = tanggal.split('-').map(Number);
    return `${hari} ${BULAN[bulan - 1]} ${tahun}`;
}

function beriTahu(pesan) {
    let kotak = document.getElementById('kalender-pesan');
    if (!kotak) {
        kotak = document.createElement('div');
        kotak.id = 'kalender-pesan';
        kotak.className = 'kalender-pesan';
        kotak.setAttribute('role', 'alert');
        document.body.append(kotak);
    }
    kotak.textContent = pesan;
    kotak.hidden = false;
    clearTimeout(kotak.timer);
    kotak.timer = setTimeout(() => { kotak.hidden = true; }, 4500);
}

function pasang(input) {
    const wajib = input.required;
    const label = document.querySelector(`label[for="${input.id}"]`);

    const bungkus = document.createElement('div');
    bungkus.className = 'kalender';
    input.before(bungkus);

    const tombol = document.createElement('button');
    tombol.type = 'button';
    tombol.id = `${input.id}_tombol`;
    tombol.className = 'kalender-tombol';
    tombol.setAttribute('aria-haspopup', 'dialog');
    tombol.setAttribute('aria-expanded', 'false');

    const panel = document.createElement('div');
    panel.className = 'kalender-panel';
    panel.setAttribute('role', 'dialog');
    panel.setAttribute('aria-label', 'Pilih tanggal');
    panel.hidden = true;

    bungkus.append(tombol, panel, input);
    input.type = 'hidden'; // nilainya tetap ikut terkirim bersama form
    if (label) label.htmlFor = tombol.id;

    let tahun;
    let bulan;

    function segarkan() {
        tombol.textContent = input.value ? tampilan(input.value) : 'Pilih tanggal';
        tombol.classList.toggle('kalender-kosong', !input.value);
    }

    function tutup() {
        panel.hidden = true;
        tombol.setAttribute('aria-expanded', 'false');
    }

    function buatTombol(teks, kelas, keterangan, aksi) {
        const el = document.createElement('button');
        el.type = 'button';
        el.textContent = teks;
        el.className = kelas;
        if (keterangan) el.setAttribute('aria-label', keterangan);
        if (aksi) el.addEventListener('click', aksi);
        return el;
    }

    function gambar() {
        panel.replaceChildren();

        const kepala = document.createElement('div');
        kepala.className = 'kalender-kepala';
        const judul = document.createElement('strong');
        judul.textContent = `${BULAN[bulan]} ${tahun}`;
        const mundur = buatTombol('‹', 'kalender-geser', 'Bulan sebelumnya', () => geser(-1));
        mundur.disabled = Boolean(input.min) && keTeks(tahun, bulan, 1) <= input.min;
        kepala.append(mundur, judul, buatTombol('›', 'kalender-geser', 'Bulan berikutnya', () => geser(1)));

        const kisi = document.createElement('div');
        kisi.className = 'kalender-kisi';
        HARI.forEach((nama) => {
            const el = document.createElement('span');
            el.textContent = nama;
            el.className = 'kalender-hari';
            kisi.append(el);
        });

        const geserAwal = (new Date(tahun, bulan, 1).getDay() + 6) % 7; // minggu dimulai hari Senin
        for (let i = 0; i < geserAwal; i += 1) kisi.append(document.createElement('span'));

        const jumlahHari = new Date(tahun, bulan + 1, 0).getDate();
        for (let hari = 1; hari <= jumlahHari; hari += 1) {
            const tanggal = keTeks(tahun, bulan, hari);
            const libur = liburPada(tanggal);
            const el = buatTombol(hari, 'kalender-tanggal', tampilan(tanggal));

            if (libur) {
                // Sengaja tidak memakai "disabled", supaya kliknya bisa dijawab dengan pemberitahuan
                el.classList.add('kalender-libur');
                el.setAttribute('aria-disabled', 'true');
                el.setAttribute('aria-label', `${tampilan(tanggal)}, libur: ${libur.nama}`);
                el.title = `Libur: ${libur.nama}`;
                el.addEventListener('click', () => beriTahu(`Rental libur ${tampilan(tanggal)} (${libur.nama}). Pilih tanggal lain ya.`));
            } else if (input.min && tanggal < input.min) {
                el.disabled = true;
            } else {
                el.addEventListener('click', () => pilih(tanggal));
            }

            if (tanggal === input.value) {
                el.classList.add('kalender-dipilih');
                el.setAttribute('aria-pressed', 'true');
            }
            kisi.append(el);
        }

        panel.append(kepala, kisi);

        if (daftarLibur.length) {
            const catatan = document.createElement('p');
            catatan.className = 'kalender-catatan';
            catatan.textContent = 'Tanggal yang dicoret: rental libur.';
            panel.append(catatan);
        }
    }

    function geser(arah) {
        const baru = new Date(tahun, bulan + arah, 1);
        tahun = baru.getFullYear();
        bulan = baru.getMonth();
        gambar();
    }

    function pilih(tanggal) {
        input.value = tanggal;
        tutup();
        tombol.focus();
        input.dispatchEvent(new Event('change', { bubbles: true }));
        // Pilihan ini bisa ikut mengubah tanggal lain, misalnya tanggal selesai
        semuaKalender.forEach((k) => k.segarkan());
    }

    function buka() {
        semuaKalender.forEach((k) => k.tutup());
        const acuan = input.value || input.min || keTeks(new Date().getFullYear(), new Date().getMonth(), 1);
        [tahun, bulan] = acuan.split('-').map(Number);
        bulan -= 1;
        gambar();
        panel.hidden = false;
        tombol.setAttribute('aria-expanded', 'true');
        panel.scrollIntoView({ block: 'nearest' });
    }

    tombol.addEventListener('click', () => (panel.hidden ? buka() : tutup()));
    bungkus.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !panel.hidden) {
            tutup();
            tombol.focus();
        }
    });

    // Input tersembunyi tidak dicek browser, jadi isian wajib dicek di sini
    if (wajib) {
        input.form?.addEventListener('submit', (e) => {
            if (!input.value && !e.defaultPrevented) {
                e.preventDefault();
                beriTahu(`${label ? label.textContent.trim() : 'Tanggal'} belum dipilih.`);
                buka();
            }
        });
    }

    segarkan();
    semuaKalender.push({ bungkus, tutup, segarkan });
}

document.querySelectorAll('input[type="date"][data-kalender]').forEach(pasang);

// Klik di luar kalender menutupnya. composedPath dipakai karena isi panel digambar ulang saat ganti bulan.
document.addEventListener('click', (e) => {
    semuaKalender.forEach((k) => {
        if (!e.composedPath().includes(k.bungkus)) k.tutup();
    });
});
