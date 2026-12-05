<?php
// Rekomendasi kriteria penilaian per kategori (kunci = slug kategori). Format: [nama, bobot]; total bobot = 100.
return [
    'desain-3d' => [['Ketepatan bentuk dan model objek', 25], ['Detail dan tekstur', 20], ['Material dan pencahayaan', 20], ['Kualitas rendering', 20], ['Kreativitas dan konsep', 15]],
    'desain-grafis' => [['Komposisi dan layout', 25], ['Pemilihan warna', 20], ['Tipografi', 20], ['Kesesuaian desain dengan brief', 20], ['Kreativitas dan orisinalitas', 15]],
    'fotografi' => [['Komposisi foto', 25], ['Pencahayaan', 25], ['Sudut pengambilan gambar', 15], ['Ketajaman dan kualitas gambar', 20], ['Kesesuaian dengan konsep', 15]],
    'ilustrasi' => [['Teknik ilustrasi', 25], ['Anatomi atau proporsi objek', 20], ['Pewarnaan', 20], ['Detail dan kerapian', 15], ['Kreativitas konsep', 20]],
    'tipografi' => [['Pengolahan huruf', 25], ['Pemilihan font', 20], ['Hierarki teks', 25], ['Keterbacaan', 20], ['Kreativitas', 10]],
    'branding' => [['Logo', 25], ['Identitas visual', 25], ['Pemilihan warna', 15], ['Konsistensi brand', 20], ['Kreativitas konsep', 15]],
    'desain-kemasan' => [['Konsep packaging', 25], ['Layout', 20], ['Estetika', 20], ['Kesesuaian desain dengan produk', 25], ['Kreativitas', 10]],
    'editing-video-dan-motion-graphic' => [['Editing', 25], ['Transisi', 15], ['Animasi', 20], ['Timing', 20], ['Storytelling visual', 20]],
    'motion-graphic' => [['Editing', 25], ['Transisi', 15], ['Animasi', 20], ['Timing', 20], ['Storytelling visual', 20]],
    // dipakai untuk kategori buatan guru dan kategori tanpa rekomendasi khusus
    'default' => [['Konsep', 30], ['Teknik', 30], ['Estetika', 25], ['Ketepatan waktu', 15]],
];
