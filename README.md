# Portovolio V3

Gunakan Node.js 24. Jalankan npm ci untuk instalasi baru, kemudian npm run dev.
npm run build menghasilkan situs statis di dist dengan path relatif.
npm run preview membuka hasil build. npm test menguji hasil build menggunakan Chrome
dan menyimulasikan POST Formspree tanpa mengirim pesan.

## Kartu

Komponen React Bits dari https://reactbits.dev/components/lanyard tersimpan di
src/Lanyard.jsx dan src/Lanyard.css. Desain kedua sisi dibuat di src/Badge.jsx
dari public/asset/me.webp. Three.js 0.180.0 dibundel lokal. Bila WebGL tidak tersedia, kartu statis tetap terlihat.
Foto badge, animasi sapaan, dan cover proyek memakai WebP teroptimasi; font latin
dimuat langsung dari src/assets agar tidak ada permintaan font tambahan.

## Konten

- src/main.jsx memuat navigasi, pengalaman, skill, kontak dan media sosial.
- src/projects.json memuat 12 proyek. Isi url untuk menampilkan tautan proyek.
- src/style.css memuat warna, tipografi dan breakpoint.
- Tipografi memakai Plus Jakarta Sans yang dibundel lokal lewat Fontsource.
- Di layar ≤520px, Skills & Tools menampilkan 5 item per halaman dengan pagination dan tombol Show all 12.
- public berisi CV dan aset V2. Formspree tetap menggunakan endpoint V2.

