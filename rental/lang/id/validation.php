<?php

// Pesan validasi yang paling sering dipakai di aplikasi ini (bahasa Indonesia).
// Aturan yang tidak ada di sini otomatis memakai pesan bahasa Inggris bawaan Laravel.
return [

    'required' => ':attribute wajib diisi.',
    'email' => ':attribute harus berupa alamat email yang benar.',
    'unique' => ':attribute sudah dipakai.',
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'string' => ':attribute harus berupa teks.',
    'numeric' => ':attribute harus berupa angka.',
    'integer' => ':attribute harus berupa bilangan bulat.',
    'image' => ':attribute harus berupa gambar.',
    'mimes' => ':attribute harus berupa file bertipe: :values.',
    'in' => ':attribute yang dipilih tidak valid.',
    'exists' => ':attribute yang dipilih tidak ditemukan.',
    'lowercase' => ':attribute harus huruf kecil semua.',

    'min' => [
        'numeric' => ':attribute minimal :min.',
        'string' => ':attribute minimal :min karakter.',
        'file' => ':attribute minimal :min kilobyte.',
    ],

    'max' => [
        'numeric' => ':attribute maksimal :max.',
        'string' => ':attribute maksimal :max karakter.',
        'file' => ':attribute maksimal :max kilobyte.',
    ],

    'password' => [
        'letters' => ':attribute harus berisi minimal satu huruf.',
        'mixed' => ':attribute harus berisi huruf besar dan huruf kecil.',
        'numbers' => ':attribute harus berisi minimal satu angka.',
        'symbols' => ':attribute harus berisi minimal satu simbol.',
        'uncompromised' => ':attribute ini pernah bocor di internet. Pilih :attribute lain.',
    ],

    // Nama kolom yang ditampilkan di pesan
    'attributes' => [
        'name' => 'Nama',
        'email' => 'Email',
        'password' => 'Password',
        'brand' => 'Merek',
        'model' => 'Model',
        'category' => 'Jenis motor',
        'cc' => 'CC',
        'daily_price' => 'Harga per hari',
        'image' => 'Foto',
        'license_plate' => 'Plat nomor',
        'year' => 'Tahun',
        'color' => 'Warna',
        'status' => 'Status',
        'unit_condition' => 'Kondisi',
        'motorcycle_id' => 'Jenis motor',
        'description' => 'Deskripsi',
        'phone_number' => 'No. HP',
        'address' => 'Alamat',
        'ktp_image' => 'Foto KTP',
        'sim_image' => 'Foto SIM',
    ],

];
