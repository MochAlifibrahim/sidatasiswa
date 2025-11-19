# User Flow & Demo Checklist

Dokumentasi ringkas untuk alur pengguna dan checklist yang bisa dimasukkan ke Trello atau presentasi demo.

## Alur Pengguna Utama

1. Visitor membuka halaman utama (`/`) => melihat halaman `welcome`.
2. Visitor mendaftar (Register) atau Login.
3. Setelah login, diarahkan ke `dashboard`.
4. Dari dashboard, user dapat mengakses menu: `Majors`, `Classes`, `Students`, `Teachers`.
5. CRUD Majors: admin dapat menambah, mengedit, menghapus jurusan.
6. CRUD Classes: admin dapat menambah kelas dan mengaitkannya dengan Jurusan.
7. CRUD Students: admin/teacher dapat menambah siswa, mengupload foto, mengedit dan menghapus.
   - Penghapusan siswa menggunakan soft delete.
   - Terdapat halaman `Trash` untuk melihat daftar yang dihapus, restore, dan hapus permanen.
8. Export: user dapat mengekspor daftar siswa/jurusan ke CSV atau Excel (fitur opsional yang dapat ditambahkan).

## Role & Hak Akses (Saran)

- `admin`: akses penuh semua CRUD dan export.
- `teacher`: akses lihat dan edit siswa; tidak dapat mengelola jurusan dan kelas.
- `student`: akses terbatas (profil sendiri saja).

## Checklist Untuk Presentasi (Trello Cards)

- [ ] Setup project di server / link demo (sediakan URL demo)
- [ ] Pastikan migrasi & seeders dijalankan (contoh perintah: `php artisan migrate --seed`)
- [ ] Tampilkan ERD & Class Diagram (screenshot atau file `ERD_Class_Diagram.md`)
- [ ] Tunjukkan alur register & login (rekam layar singkat)
- [ ] Tunjukkan CRUD Majors (create, edit, delete)
- [ ] Tunjukkan CRUD Students (create dengan upload foto, edit, delete => lihat Trash, restore & force delete)
- [ ] Tunjukkan middleware role (contoh akses admin-only)
- [ ] Tunjukkan export CSV/XLS (jika diimplementasikan)
- [ ] Sertakan link Trello dan deskripsi tiap kartu (apa yang sudah selesai vs in-progress)

## Perintah Berguna selama demo

```powershell
cd "c:\Users\Ali Attaziri\tugas_alip"
php artisan migrate:fresh --seed
php artisan storage:link
npm install
npm run dev
```

Selesai.
