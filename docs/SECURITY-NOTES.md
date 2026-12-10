# Catatan Keamanan Dependensi

## Laravel Framework
- Versi: ^12.76 (dikunci, versi di bawahnya rentan).
- Platform PHP dikunci ke 8.3.0 di composer.json (config.platform.php).

## Advisory yang dikecualikan (policy.advisories.ignore-id)
Ditinjau: 10 Desember 2026.

1. 32 advisory merupakan false positive: perbaikan untuk Laravel 12 sudah
   tersedia di versi <= 12.76.0, tetapi rentang versi di data advisory
   ditulis tanpa batas bawah untuk Laravel 13 (contoh: "<12.76.0|<13.46.0").
2. PKSA-t3j2-z489-s8s7 (GHSA-4829-mfp9-g3rr): operator injection pada bentuk
   dua argumen whereRelation(), wherePivot(), dan whereNot(). Belum ada patch
   untuk Laravel 12.
   Mitigasi: DILARANG memakai bentuk dua argumen dari ketiga method tersebut.
   Selalu tulis operator secara eksplisit, contoh:
   whereRelation('election', 'status', '=', $status)

## Jadwal peninjauan ulang
- Satu minggu sebelum hari pemilihan: jalankan `composer audit` dan perbarui
  Laravel ke patch terbaru jika ada perbaikan keamanan.
- Setelah pemilihan: rencanakan upgrade ke Laravel 13 (dukungan keamanan
  Laravel 12 berakhir sekitar Februari 2027).