Project Overview
ExpoConnect adalah aplikasi web manajemen exhibitor dan booth pameran berbasis Laravel 12 dan Vue 3 yang ditujukan untuk Event Organizer (EO), Professional Exhibition Organizer (PEO), dan penyelenggara exhibition di Indonesia.
Masalah yang diselesaikan: penyelenggara pameran sering mengelola data exhibitor, pemesanan booth, pembayaran, dan permintaan fasilitas tambahan secara manual melalui WhatsApp, email, dan spreadsheet. Proses ini tidak efisien, sulit dipantau, dan rentan terhadap kesalahan data maupun double booking booth.
ExpoConnect menyediakan sistem terpusat untuk mengelola pameran, booth, exhibitor, pembayaran, serta permintaan fasilitas tambahan seperti listrik, furniture, internet, dan kebutuhan teknis lainnya. Sistem juga dilengkapi notifikasi WhatsApp otomatis untuk mempercepat komunikasi antara penyelenggara dan exhibitor.

User Personas
 
Organizer (Admin)
Penyelenggara pameran yang bertanggung jawab mengelola seluruh operasional exhibition.
Tujuan
Mengelola booth dan exhibitor dalam satu dashboard
Memantau status pembayaran exhibitor
Mengelola kebutuhan fasilitas tambahan
Pain Point
Data exhibitor tersebar di berbagai file
Sulit mengetahui booth yang sudah terjual
Komunikasi dengan exhibitor memakan waktu
Kebutuhan Utama
Monitoring booth secara real-time
Pengelolaan exhibitor terpusat
Sistem pembayaran dan invoice otomatis

Exhibitor
Perusahaan atau organisasi yang menyewa booth untuk mengikuti pameran.
Tujuan
Memesan booth dengan mudah
Mengelola kebutuhan fasilitas booth
Melakukan pembayaran secara online

Pain Point
Proses pemesanan booth rumit
Harus menghubungi panitia berkali-kali
Sulit memantau status permintaan fasilitas
Kebutuhan Utama
Booking booth online
Dashboard exhibitor
Tracking status permintaan layanan

Tech Stack
Backend
Laravel 12 (PHP 8.3)
MySQL 8.0
Redis (Queue dan Cache)
Laravel Sanctum (Authentication)
Pest (Testing)
Frontend
Vue 3 (Composition API)
Inertia.js
Tailwind CSS
shadcn-vue (Component Library)
Infrastructure
Ubuntu Server 24.04
Nginx
GitHub Actions (CI/CD)
Third-party Services
Midtrans (Payment Gateway)
Fonnte (WhatsApp Notification API)
Development Tools
Laravel Debugbar
Larastan Level 5
k6 (Load Testing)

Data Models
users
id
name
email
password
role : enum('admin','exhibitor')
phone
timestamps

exhibitions
id
title
slug
venue
city
start_date
end_date
description
banner
status : enum('draft','published','closed')
timestamps

booths
id
exhibition_id (FK : exhibitions)
booth_number
booth_type
size
price
location
status : enum('available','reserved','occupied')
timestamps

exhibitors
id
user_id (FK : users)
company_name
company_address
company_phone
pic_name
industry
company_profile
timestamps

booth_bookings
id
exhibitor_id (FK : exhibitors)
booth_id (FK : booths)
booking_code
booking_date
status : enum('pending','approved','cancelled')
timestamps

transactions
id
booking_id (FK : booth_bookings)
invoice_number
amount
due_date
status : enum('pending','paid','overdue','cancelled')
midtrans_order_id
paid_at
timestamps

service_requests
id
exhibitor_id (FK : exhibitors)
booth_id (FK : booths)
service_type
description
quantity
status : enum('pending','approved','rejected','completed')
timestamps

announcements
id
exhibition_id (FK : exhibitions)
title
content
publish_date
timestamps

Relasi
Exhibition → has many Booths
Exhibition → has many Announcements
User (Exhibitor) → has one Exhibitor
Exhibitor → has many Booth Bookings
Booth → has many Booth Bookings (historical)
Booth Booking → has one Transaction
Exhibitor → has many Service Requests
Booth → has many Service Requests

Core Features
Authentication & Multi-Role
Login menggunakan email dan password
Dua role: admin dan exhibitor
Setelah login admin diarahkan ke dashboard organizer
Setelah login exhibitor diarahkan ke dashboard exhibitor
Semua route dilindungi middleware auth dan role

Dashboard Organizer
Menampilkan total pameran aktif
Menampilkan total exhibitor terdaftar
Menampilkan total booth terjual
Menampilkan total pembayaran masuk
Menampilkan permintaan layanan terbaru

Manajemen Exhibition (Admin Only)
CRUD exhibition
Upload banner exhibition
Mengatur lokasi dan jadwal pameran
Publish dan close exhibition
Monitoring statistik pameran

Manajemen Booth (Admin Only)
CRUD booth
Menentukan ukuran booth
Menentukan harga booth
Menentukan lokasi booth
Mengubah status booth
Status:
Available
Reserved
Occupied

Manajemen Exhibitor
Registrasi exhibitor
Kelola profil perusahaan
Upload company profile
Melihat riwayat pemesanan booth

Booking Booth
Exhibitor memilih booth yang tersedia
Sistem membuat booking_code otomatis
Booking menunggu persetujuan admin
Booth otomatis berubah menjadi reserved setelah disetujui

Invoicing & Payment
Invoice dibuat otomatis setelah booking disetujui
 Invoice number otomatis dengan format:
INV-[YEAR]-[INCREMENT]
Pembayaran dilakukan melalui Midtrans
Status pembayaran diperbarui otomatis
Status:
Pending
Paid
Overdue
Cancelled

Service Request Management
Exhibitor dapat mengajukan kebutuhan tambahan:
Listrik tambahan
Meja dan kursi
Internet
LCD Display
Backdrop
Cleaning Service
Admin dapat:
Approve request
Reject request
Menandai request selesai

Announcement Management
Membuat pengumuman kepada exhibitor
Menginformasikan jadwal loading-in
Menginformasikan jadwal loading-out
Mengirim informasi teknis pameran

WhatsApp Notification
Booking booth berhasil dibuat
Booking disetujui admin
Invoice diterbitkan
Pembayaran berhasil
Pengumuman baru tersedia
Seluruh notifikasi dikirim melalui Laravel Queue secara asynchronous.

User Flows
Flow : Exhibitor Booking Booth
Exhibitor login ke sistem.
Membuka halaman daftar booth.
Memilih booth dengan status available.
Klik "Book Booth".
Sistem membuat booking baru dengan status pending.
Admin menerima notifikasi booking.
Admin melakukan approval.
Status booking berubah menjadi approved.
Booth berubah menjadi reserved.
Sistem membuat invoice pembayaran.

Flow : Pembayaran Booth
Exhibitor membuka halaman invoice.
Klik tombol "Bayar".
Redirect ke Midtrans.
Menyelesaikan pembayaran.
Midtrans mengirim webhook.
Sistem memverifikasi webhook.
Status transaksi berubah menjadi paid.
Status booth berubah menjadi occupied.
Notifikasi WhatsApp dikirim ke exhibitor.

Flow : Pengajuan Service Request
Exhibitor membuka dashboard.
Memilih menu Service Request.
Memilih jenis layanan.
Mengisi kebutuhan layanan.
Sistem menyimpan request dengan status pending.
Admin melakukan review.
Admin menyetujui atau menolak request.
Exhibitor menerima notifikasi status request.

Out of Scope (Versi 1)
Fitur-fitur berikut sengaja tidak dibangun pada versi pertama ExpoConnect:
Mobile App Android/iOS
Multi-language
Sistem Marketplace Booth
Integrasi Live Chat
Virtual Exhibition
Sistem Sponsorship Management
Export laporan PDF dan Excel
Multi-currency
Integrasi CRM pihak ketiga
AI Booth Recommendation

Non-functional Requirements
Security
Semua route dilindungi auth middleware
Authorization berbasis role
CSRF Protection aktif pada seluruh form
Verifikasi webhook Midtrans
Input validation menggunakan Form Request

Performance
Eager loading digunakan pada seluruh relasi utama
Database indexing pada:
exhibition_id
booth_id
exhibitor_id
booking_id
status
Queue digunakan untuk seluruh notifikasi WhatsApp

Code Quality
Thin Controller
Business Logic ditempatkan pada Service Class
Feature Testing menggunakan Pest
Tidak ada credential hardcoded
Seluruh konfigurasi sensitif menggunakan file .env

Reliability
Daily database backup
Error logging otomatis
Monitoring server uptime
Recovery data untuk transaksi yang gagal
