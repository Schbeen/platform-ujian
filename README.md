# IMPLEMENTASI PLATFORM UJIAN ONLINE SCALABLE MENGGUNAKAN AWS EC2 AUTO SCALING, APPLICATION LOAD BALANCER, DAN AMAZON RDS DENGAN MONITORING CLOUDWATCH

## Deskripsi Proyek

Proyek ini merupakan implementasi platform ujian online berbasis cloud yang dirancang untuk mendukung kebutuhan sistem evaluasi pembelajaran dengan jumlah pengguna yang dapat meningkat secara dinamis. Infrastruktur dibangun menggunakan layanan Amazon Web Services (AWS) dengan fokus pada skalabilitas, ketersediaan layanan, dan monitoring performa sistem.

Platform memanfaatkan Amazon EC2 sebagai server aplikasi, Application Load Balancer (ALB) untuk distribusi trafik, Auto Scaling Group (ASG) untuk penyesuaian kapasitas server secara otomatis, Amazon RDS sebagai basis data terkelola, serta Amazon CloudWatch untuk monitoring dan pemicu proses scaling.

Sistem juga menerapkan mekanisme Role-Based Access Control (RBAC) untuk membedakan hak akses pengguna berdasarkan peran, yaitu Administrator, Dosen, dan Mahasiswa.

---

## Latar Belakang

Pelaksanaan ujian online sering kali menghadapi tantangan berupa lonjakan jumlah pengguna yang mengakses sistem secara bersamaan. Kondisi ini dapat menyebabkan peningkatan beban server yang signifikan sehingga berpotensi menurunkan performa aplikasi bahkan menyebabkan kegagalan layanan.

Untuk mengatasi permasalahan tersebut, diperlukan infrastruktur yang mampu menyesuaikan kapasitas sumber daya secara otomatis sesuai dengan kebutuhan. AWS menyediakan berbagai layanan cloud yang memungkinkan implementasi sistem dengan tingkat skalabilitas tinggi melalui kombinasi EC2, Auto Scaling, Load Balancer, dan CloudWatch.

Melalui proyek ini, dibangun sebuah platform ujian online yang mampu mempertahankan performa layanan saat terjadi peningkatan jumlah pengguna sekaligus mengoptimalkan penggunaan sumber daya cloud.

---

## Arsitektur Sistem

Komponen utama yang digunakan:

* Amazon EC2 (Web Server)
* Application Load Balancer (ALB)
* Auto Scaling Group (ASG)
* Amazon RDS
* Amazon CloudWatch

Alur sistem:

1. Pengguna mengakses platform ujian online.
2. Request diterima oleh Application Load Balancer.
3. ALB meneruskan request ke salah satu EC2 Instance yang aktif.
4. Auto Scaling Group menambah atau mengurangi jumlah instance berdasarkan metrik CPU.
5. Data pengguna dan ujian disimpan pada Amazon RDS.
6. CloudWatch memantau performa sistem dan memicu scaling policy apabila diperlukan.

---

## Fitur Sistem

### Administrator

* Mengelola data pengguna
* Mengelola data ujian
* Memantau aktivitas sistem

### Dosen

* Membuat soal ujian
* Mengelola jadwal ujian
* Melihat hasil ujian mahasiswa

### Mahasiswa

* Login ke sistem
* Mengikuti ujian online
* Melihat hasil ujian

---

## Teknologi yang Digunakan

### Cloud Infrastructure

* Amazon EC2
* Amazon RDS
* Application Load Balancer
* Auto Scaling Group
* Amazon CloudWatch

## 📂 Struktur Repository

```text
Exam Platform AWS/
│
├── auth.php
├── config.php
├── dashboard_admin.php
├── dashboard_dosen.php
├── dashboard_mahasiswa.php
├── index.php
├── logout.php
│
├── docs/
│   ├── architecture.png
│   ├── cloudwatch-dashboard.png
│   └── deployment-guide.md
│
├── sql/
│   └── schema.sql
│
└── README.md
```

---

## ☁️ AWS Architecture

Internet
    │
    ▼
Application Load Balancer (ALB)
    │
    ▼
Auto Scaling Group (ASG)
 ├── EC2 Instance 1
 └── EC2 Instance 2
    │
    ▼
Amazon RDS MySQL


---

## 🏗️ AWS Services Used

### Amazon EC2
Digunakan sebagai server aplikasi yang menjalankan platform ujian online berbasis PHP.

### Auto Scaling Group (ASG)
Digunakan untuk menambah atau mengurangi jumlah instance secara otomatis berdasarkan beban sistem.

### Application Load Balancer (ALB)
Mendistribusikan request pengguna ke beberapa EC2 instance untuk meningkatkan availability dan reliability.

### Amazon RDS MySQL
Menyimpan seluruh data aplikasi seperti pengguna, dosen, mahasiswa, ujian, dan hasil ujian.

### Amazon CloudWatch
Digunakan untuk memonitor performa sistem melalui metrik:

- CPU Utilization
- Network In
- Network Out
- Request Count
- Target Response Time
- Healthy Host Count
- Database Connections

### Amazon VPC
Menyediakan lingkungan jaringan virtual untuk seluruh komponen sistem.

---

## 🗄️ Database Schema

Database utama:

sql
ujian_online


Tabel yang digunakan:

- users
- mahasiswa
- dosen
- mata_kuliah
- ujian
- hasil_ujian

---

## 📈 Monitoring Dashboard

CloudWatch Dashboard memonitor:

| Service | Metric |
|----------|----------|
| EC2 | CPUUtilization |
| EC2 | NetworkIn |
| EC2 | NetworkOut |
| ALB | RequestCount |
| ALB | TargetResponseTime |
| Target Group | HealthyHostCount |
| RDS | CPUUtilization |
| RDS | DatabaseConnections |

---

## 🔐 Role-Based Access Control

| Role | Akses |
|--------|--------|
| Admin | Manajemen sistem dan pengguna |
| Dosen | Manajemen ujian dan nilai |
| Mahasiswa | Mengikuti ujian dan melihat hasil |

---

## 📊 Auto Scaling Configuration

| Parameter | Value |
|------------|--------|
| Min Capacity | 2 |
| Desired Capacity | 2 |
| Max Capacity | 5 |
| Scaling Policy | Target Tracking |
| Metric | Average CPU Utilization |
| Target Value | 50% |

---
