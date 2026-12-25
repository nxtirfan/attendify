# Attendify

Cloud-deployed GPS & selfie attendance platform for schools with **Admin**, **Teacher**, and **Student** roles. Successor to the archived [PresensiGPS](https://github.com/nxtirfan/presensi-gps-selfie) repository, rebuilt with canonical migrations, leave-approval workflows, map monitoring, and automated daily absence scheduling.

**Live demo:** [https://attendify-app.xyz](https://attendify-app.xyz)

## Features

- Role-based login (username or NIS) for **Admin**, **Teacher**, and **Student**.
- Student and cohort CRUD management.
- GPS & selfie check-in / check-out with configurable geofence radius validation.
- Monthly attendance history, leave/sick request submission, and approval workflow.
- Live map monitoring (Leaflet / OpenStreetMap) and printable attendance recaps.
- Automated daily absence (*alpha*) marking via Laravel Scheduler.

## Production Architecture (AWS)

Deployed in **`ap-southeast-2` (Sydney)** with zero public SSH exposure:

- **Compute:** Amazon EC2 `t3.micro` (Amazon Linux 2023), Elastic IP, IAM Role.
- **Networking & TLS:** Security Group restricted strictly to ports `80` and `443` behind Nginx + Let's Encrypt TLS (`attendify-app.xyz`).
- **Runtime & Database:** PHP-FPM (Laravel 10) + MariaDB 10.5.
- **Backups & Ops:** Automated `mysqldump` backups to Amazon S3, 20 GB EBS volume snapshots, CloudWatch CPU/memory monitoring across 4 log groups, and remote administration via **AWS Systems Manager (SSM)**.

## Tech Stack

| Layer | Stack |
| --- | --- |
| Backend | PHP 8.1+, Laravel 10 |
| Database | MariaDB 10.5 / MySQL |
| Frontend | Blade, Bootstrap / Tabler, jQuery, Leaflet, WebcamJS |
| Build | Vite 5 |
| Cloud / Ops | AWS EC2, S3, EBS, CloudWatch, SSM, Nginx, Let's Encrypt |

## Local Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
# Configure DB_DATABASE, DB_USERNAME, DB_PASSWORD in .env
php artisan migrate --seed
php artisan serve
```

Database schema is managed by canonical migrations under `database/migrations/`. Deployment, database, and backup guides live in `docs/panduan/`.

## Documentation Layout

- `docs/laporan/` — Latest Attendify project report (Team 9).
- `docs/arsip/` — Legacy PresensiGPS report, ERD, and historical screenshots.
- `docs/audit/` — Security audit, repo audit, and AWS architecture plan.
- `docs/plan/` — Rebranding plan and deployment checklist.
- `docs/panduan/` — Database, AWS setup, and live testing guides.

## Team (Kelompok 9, SSD-24)

| Member | NIM | Role |
| --- | --- | --- |
| M Irfan Al Hakim | 2404220023 | Team Lead, Cloud / DevOps |
| Isa Fitri Ulul Firdaus | 2404220033 | Backend |
| Febriana Dwi Rahayu | 2404220042 | Database |
| Riski Cahya Alfiansyah | 2404220019 | Frontend & Documentation |
