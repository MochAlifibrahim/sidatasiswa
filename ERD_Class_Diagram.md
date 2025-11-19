# ERD & Class Diagram - Sistem Informasi Data Siswa SMK Wikrama

## ERD (Entity-Relationship Diagram)

### Entitas Utama:
1. **Users** (Pengguna Sistem)
   - id (Primary Key)
   - name
   - email (Unique)
   - password
   - role (admin, teacher, student)
   - email_verified_at
   - remember_token
   - timestamps

2. **Majors** (Jurusan)
   - id (Primary Key)
   - name (e.g., Teknik Informatika, Akuntansi)
   - description
   - timestamps

3. **Classes** (Kelas)
   - id (Primary Key)
   - name (e.g., X TKJ 1, XI RPL 2)
   - major_id (Foreign Key ke Majors)
   - academic_year (e.g., 2023/2024)
   - timestamps

4. **Students** (Siswa)
   - id (Primary Key)
   - user_id (Foreign Key ke Users)
   - nis (Nomor Induk Siswa, Unique)
   - nisn (Nomor Induk Siswa Nasional, Unique)
   - name
   - birth_date
   - gender (male, female)
   - address
   - phone
   - class_id (Foreign Key ke Classes)
   - photo (path to file)
   - timestamps
   - deleted_at (untuk soft deletes)

5. **Teachers** (Guru)
   - id (Primary Key)
   - user_id (Foreign Key ke Users)
   - nip (Nomor Induk Pegawai, Unique)
   - name
   - subject (mata pelajaran)
   - phone
   - timestamps

### Relasi:
- Users 1:N Students (satu user bisa jadi satu siswa)
- Users 1:N Teachers (satu user bisa jadi satu guru)
- Majors 1:N Classes (satu jurusan punya banyak kelas)
- Classes 1:N Students (satu kelas punya banyak siswa)
- Students N:1 Classes (siswa termasuk dalam satu kelas)

### Normalisasi:
- **1NF**: Semua atribut atomik, tidak ada nilai berulang.
- **2NF**: Tidak ada dependensi parsial; semua atribut non-key bergantung pada primary key penuh.
- **3NF**: Tidak ada dependensi transitif; atribut non-key tidak bergantung pada atribut non-key lainnya.

## Class Diagram

### Kelas Utama:

```
+----------------+     +----------------+
|     User       |     |    Student     |
+----------------+     +----------------+
| - id           |     | - id           |
| - name         |     | - user_id      |
| - email        |     | - nis          |
| - password     |     | - nisn         |
| - role         |     | - name         |
| - timestamps   |     | - birth_date   |
+----------------+     | - gender       |
| + login()      |     | - address      |
| + logout()     |     | - phone        |
+----------------+     | - class_id     |
                       | - photo        |
                       | - timestamps   |
                       | - deleted_at   |
                       +----------------+
                       | + enroll()     |
                       | + updateInfo() |
                       +----------------+

+----------------+     +----------------+
|    Major       |     |    Class       |
+----------------+     +----------------+
| - id           |     | - id           |
| - name         |     | - name         |
| - description  |     | - major_id     |
| - timestamps   |     | - academic_year|
+----------------+     +----------------+
| + create()     |     | + assignStudents()|
| + update()     |     +----------------+
+----------------+

+----------------+
|   Teacher      |
+----------------+
| - id           |
| - user_id      |
| - nip          |
| - name         |
| - subject      |
| - phone        |
| - timestamps   |
+----------------+
| + teach()      |
+----------------+
```

### Relasi Kelas:
- User --1:N--> Student
- User --1:N--> Teacher
- Major --1:N--> Class
- Class --1:N--> Student
- Student --N:1--> Class

### Catatan:
- Kelas User mewakili autentikasi.
- Kelas Student, Teacher, Major, Class memiliki metode CRUD dasar (create, read, update, delete).
- Soft deletes diterapkan pada Student untuk fitur restore dan permanent delete.
