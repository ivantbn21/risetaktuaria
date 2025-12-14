# 🚀 Cara Menjalankan File Management Dashboard

## Langkah-langkah:

### 1. Masuk ke folder project
```bash
cd file-management-dashboard
```

### 2. Jalankan Laravel server
```bash
php artisan serve
```

### 3. Buka browser
Akses: **http://localhost:8000**

---

## ✨ Fitur yang Tersedia:

### CREATE (Buat)
- ➕ **Upload File** - Upload file dari device
- 📁 **New Folder** - Buat folder baru
- 📅 **Add Event** - Tambah event/deadline

### READ (Lihat)
- 📂 **All Files** - Lihat semua file (Grid/List view)
- ⭐ **Starred** - File favorit
- 🗑️ **Trash** - File yang dihapus
- 📅 **Calendar** - Lihat events & deadlines
- 🔍 **Search** - Cari file dengan nama

### UPDATE (Edit)
- ✏️ **Rename** - Ubah nama file
- ✏️ **Edit Properties** - Ubah description & tags
- ⭐ **Star/Unstar** - Toggle favorit
- ✏️ **Reschedule Event** - Ubah tanggal event

### DELETE (Hapus)
- 🗑️ **Move to Trash** - Pindah ke trash
- ❌ **Delete Forever** - Hapus permanen
- 🗑️ **Delete Event** - Hapus event

---

## 🎨 Tampilan Modern (Shadcn/UI Style)

Dashboard menggunakan design system modern dengan:
- ✅ **Alpine.js** - Reactive & lightweight JavaScript framework
- ✅ **Shadcn/UI Design** - Clean & minimalist interface
- ✅ **Font Awesome Icons** - Professional icon set
- ✅ **Inter Font** - Modern typography
- ✅ Smooth transitions & hover effects
- ✅ Proper spacing & consistent design tokens
- ✅ Professional color scheme with CSS variables
- ✅ Responsive layout
- ✅ Backdrop blur modals
- ✅ Subtle shadows & borders

### Teknologi Frontend:
- **Alpine.js 3.x** - Reactive state management
- **Font Awesome 6.4** - Icons
- **Pure CSS** - No build tools required
- **CSS Variables** - Consistent theming

---

## 📝 Catatan:

- Auto-login sebagai "Demo User"
- Database: SQLite (sudah ter-setup)
- File upload max: 10MB
- Support semua tipe file
- File disimpan di: `storage/app/public/uploads`
- No build process - langsung jalan!

---

## 🔧 Troubleshooting:

Jika ada error "storage link not found":
```bash
php artisan storage:link
```

Jika perlu reset database:
```bash
php artisan migrate:fresh
```

---

## 🎯 Keunggulan Alpine.js:

- **Lightweight** - Hanya ~15KB gzipped
- **Reactive** - Auto-update UI saat data berubah
- **Simple** - Syntax mirip Vue.js tapi lebih sederhana
- **No Build** - Tidak perlu webpack/vite
- **Fast** - Performance sangat cepat
