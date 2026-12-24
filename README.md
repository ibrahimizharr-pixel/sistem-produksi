# Sistem Produksi

Aplikasi web manajemen produksi berbasis **Laravel**, **PostgreSQL (Docker)**, dan **Tailwind CSS** untuk memantau proyek, Work Order, BOM, inspeksi QC, hingga pelaporan kendala dan *downtime* dengan pembatasan hak akses berbasis peran (**RBAC**).

## Fitur Utama

- **Autentikasi & RBAC (8 Role):** Pengaturan hak akses di *route middleware* dan tampilan Blade.
- **Dashboard & Monitoring:** Ringkasan proyek, Work Order aktif, deteksi WO *overdue*, dan *reject rate*.
- **Master Data:** Pelanggan, Material, Tahapan Produksi, Produk & *routing* tahapan.
- **Manajemen Proyek:** Pembuatan proyek, status, dan *milestone*/tugas (Kanban & Daftar).
- **Work Order & BOM:** *Generate* tahapan otomatis dari *routing* produk, progres tahapan, dan pemakaian material.
- **Layar Operator (Mobile-First):** Halaman `/operator` untuk update progres & lapor kendala dari HP/tablet.
- **Quality Control (QC) Otomatis:** Hasil `fail` atau `rework` otomatis membuat tiket **Kendala (Issue)** dan mengirim notifikasi ke `Supervisor` & `PPIC`.
- **Kendala Produksi & Downtime:** Pelaporan kendala, *severity*, *downtime*, PIC, dan status penyelesaian.
- **Laporan & Export CSV**, **Notifikasi In-App**, **Lampiran File**, dan **Audit Log Otomatis** (`/audit-logs`).

## Cara Menjalankan di Lokal (Windows / PowerShell)

    docker start prodmgmt_db
    cd C:\projects\sistem-produksi\web
    php artisan optimize:clear
    php artisan serve --port=8085

Buka **[http://127.0.0.1:8085](http://127.0.0.1:8085)** di browser.
