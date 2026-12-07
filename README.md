<p align="center">
  <img src="public/assets/img/logoorion.png" alt="Orion Clinic Logo" width="120">
</p>

<h1 align="center">🏥 Orion Clinic — Telemedicine Platform</h1>

<p align="center">
  <strong>A web-based digital health consultation system for modern clinics</strong>
</p>

<p align="center">
  <strong>English</strong> | <a href="README.id.md">Bahasa Indonesia</a>
</p>

<p align="center">
  <img src="https://img.shields.io/badge/PHP-8.2-8892BF?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.2">
  <img src="https://img.shields.io/badge/CodeIgniter-4.7-EF4223?style=for-the-badge&logo=codeigniter&logoColor=white" alt="CodeIgniter 4.7">
  <img src="https://img.shields.io/badge/MariaDB-10.11_LTS-003545?style=for-the-badge&logo=mariadb&logoColor=white" alt="MariaDB 10.11">
  <img src="https://img.shields.io/badge/Docker-Compose-2496ED?style=for-the-badge&logo=docker&logoColor=white" alt="Docker Compose">
  <img src="https://img.shields.io/badge/Tailwind_CSS-3.4-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white" alt="Tailwind CSS">
</p>

---

## 📋 About the Project

**Orion Clinic** is an integrated telemedicine platform that connects patients, doctors, pharmacists, and clinic administrators in one digital ecosystem. Built with **CodeIgniter 4** and a responsive **Tailwind CSS** interface, the system supports the full health consultation flow, from appointment booking to prescription redemption, end to end.

> This project was developed as part of a fifth-semester (SMT5) course assignment at Universitas Dian Nuswantoro.

---

## ✨ Key Features

### 👤 Patients
- Account registration and complete profile management (allergies, medical history, blood type)
- Doctor search and consultation booking based on practice schedules, with real-time specialization filters
- Digital queue system with unique codes
- Consultation payment with transfer-proof upload and printable invoices
- Real-time chat with the doctor during consultation sessions (image and document attachments supported)
- Consultation history, medical record details, and printable medical summaries
- Digital e-prescriptions and medicine redemption
- Family member (dependent) data management
- Real-time notifications for booking and prescription status
- Interactive Wellness page with daily reminders

### 🩺 Doctors
- Dashboard summarizing today's schedule and patients
- Daily practice schedule management, following clinic service hours of Monday to Friday, 08:00–17:00 WIB (Western Indonesian Time)
- Appointment approval and rejection
- Consultation chat room with file attachment previews
- Clinical notes, vital signs, diagnoses, follow-up plans, and e-prescriptions
- Complete history of patients previously treated, with printable medical summaries
- Availability status toggle (Online / Offline)

### 💊 Pharmacy (Pharmacists)
- Digital prescription intake dashboard from doctors
- Medicine status flow: *Redeemed → Preparing → Ready → Completed*
- Automatic patient notifications when medicine status changes

### 🛡️ Administrators
- Clinic statistics dashboard (revenue, patient count, doctor count)
- User account management for all roles with instant search filters
- Doctor credential verification and revocation (STR/SIP, Indonesian medical registration and practice licenses)
- Doctor specialization master data management
- Financial reports, transfer-proof verification, and printable transaction reports
- Admin activity audit log

---

## 🐳 Running with Docker (Recommended for the Team)

The Docker development environment is configured so every team member can run the application without manually installing PHP, Composer, or MySQL/MariaDB on the host machine.

### Container Architecture
- **`app` (`orionclinic-app`)**: PHP `8.2-apache-bookworm` with `DocumentRoot` on `public/`, `rewrite` and `headers` modules, PHP extensions (`intl`, `mbstring`, `mysqli`, `pdo_mysql`, `gd`, `zip`, `opcache`), and Composer `2.8`.
- **`db` (`orionclinic-db`)**: `mariadb:10.11` (LTS) with an automatic healthcheck and persistent storage on the `db_data` named volume.

### Initial Setup Steps

**1. Install Docker**
Make sure **Docker Engine** with the **Docker Compose plugin** (Linux) or **Docker Desktop** (Windows/macOS) is installed and running:
```bash
docker --version
docker compose version
```

**2. Clone the Repository**
```bash
git clone https://github.com/masjoncpp/Orion-Clinic-dev.git
cd Orion-Clinic-dev
```

**3. Copy the Environment Configuration File**
Copy the `.env.example` template to `.env`:
```bash
cp .env.example .env
```

**4. Fill in the Database Credentials in `.env` (Required)**
The compose files require database credentials to come from `.env` and will refuse to start while they are empty. Fill in the two lines below with local passwords of your own choosing, and never commit the `.env` file to Git:

```bash
DB_PASSWORD=your-local-password-here
DB_ROOT_PASSWORD=your-local-root-password-here
```

The remaining settings in the copied `.env` are ready to use with Docker:
- The application runs on host port `APP_PORT=8080`.
- The application connects to the database through the internal Docker service hostname `DB_HOST=db` on port `3306`.
- The database port is bound to the host only at `127.0.0.1:3307` (`DB_FORWARD_PORT=3307`), keeping it safe and avoiding conflicts with any local MySQL/MariaDB already using port `3306`.

**5. Start the Application with One Main Command**
```bash
docker compose up -d --build
```
Docker builds the `app` image, downloads `mariadb:10.11`, initializes the initial database, waits for the database healthcheck to report `healthy`, and then starts the Apache web server.

**6. Run the Latest Migrations**
The `orionclinic.sql` initialization file contains the initial schema, while newer migrations, namely the medicine price snapshot, the payment verification note, and the password-reset token table, are applied through CodeIgniter migrations. Run the following command once after the containers are up:

```bash
docker compose exec app php spark migrate
```

**7. Access the Application**
Open your browser and visit:
👉 **[http://localhost:8080](http://localhost:8080)**

---

### 🔍 Checking Container Status and Logs

Check that both services (`app` and `db`) are running and `healthy`:
```bash
docker compose ps
```

View activity logs in real time:
```bash
# All services
docker compose logs -f

# Application or database service only
docker compose logs -f app
docker compose logs -f db
```

---

### 🗄️ Database Initialization, Migration, and Seeder Strategy

This project uses a safe, conflict-free automatic initialization strategy:
1. **Automatic First-Time Initialization**:
   While the `db_data` volume is still empty (the first time `docker compose up` runs), the `db` container (`mariadb:10.11`) automatically executes the [`orionclinic.sql`](orionclinic.sql) file through `/docker-entrypoint-initdb.d/01-orionclinic.sql`.
2. **In Sync with CI4 Migrations**:
   The `orionclinic.sql` file contains only the table schema and development dummy data (no real patient data) and already records its version history in the `migrations` table. Running `php spark migrate` afterwards is therefore **idempotent** (it will not create duplicate tables or errors).
3. **Running Migrations and Seeders Manually**:
   When a team member adds a new migration file, run the following command from inside the container:
   ```bash
   docker compose exec app php spark migrate
   ```
   To re-run the development seeder (`TelemedicineSeeder` already includes duplicate-data checks):
   ```bash
   docker compose exec app php spark db:seed TelemedicineSeeder
   ```

---

### 🛠️ Daily Operational Commands (CLI, Stop, Rebuild, Reset)

**Running CodeIgniter CLI Commands (`spark`) and Unit Tests (`phpunit`) in the Container:**
```bash
# List all routes
docker compose exec app php spark routes

# Check migration status
docker compose exec app php spark migrate:status

# Run automated tests (PHPUnit)
docker compose exec app vendor/bin/phpunit --no-coverage
```

**Stopping Containers Without Deleting Database Data:**
```bash
docker compose down
```
*(Data on the `db_data` named volume remains safely stored when you start again with `docker compose up -d`).*

**Rebuilding the Application After Dependency Changes (`composer.json` / `composer.lock`):**
```bash
docker compose up -d --build app
```

**Resetting the Database Explicitly (⚠️ DATA LOSS WARNING):**
> [!CAUTION]
> The commands below will **delete all container volumes (`db_data` and `vendor_data`)** along with every data change in the Docker database. Use them only when you want to return the database to its initial state from `orionclinic.sql`.

```bash
docker compose down -v
docker compose up -d --build
```

---

### 🩺 Troubleshooting

1. **Port Conflict (`Bind for 0.0.0.0:8080 failed: port is already allocated`)**
   - **Cause**: Port `8080` (or `3307` for the database forward port) is already used by another application on the host.
   - **Solution**: Change `APP_PORT=8081` (and `APP_BASE_URL='http://localhost:8081/'`) or `DB_FORWARD_PORT=3308` in the `.env` file, then run `docker compose up -d`.
2. **Database Not Ready / Connection Refused at Startup**
   - **Cause**: MariaDB is running its initial setup on a new volume.
   - **Solution**: The `app` service is already configured with `depends_on: condition: service_healthy`. Follow the initialization progress with `docker compose logs -f db` until the `mariadbd: ready for connections` message appears.
3. **Permission Problems on the `writable/` or `public/uploads/` Directories**
   - **Cause**: File ownership on the bind mount changed on the Linux host.
   - **Solution**: The container entrypoint script automatically sets permissions on `writable/` and `public/uploads/` at startup. You can also fix them at any time with:
     ```bash
     docker compose exec app chown -R www-data:www-data /var/www/html/writable /var/www/html/public/uploads
     docker compose exec app chmod -R 775 /var/www/html/writable /var/www/html/public/uploads
     ```
4. **`.env` Configuration Not Read or Using `localhost`**
   - **Cause**: An old `.env` file has `database.default.hostname = localhost` (inside Docker, `localhost` refers to the `app` container itself, not the `db` container).
   - **Solution**: Make sure `DB_HOST=db` and `database.default.hostname = db` are set in the `.env` file. The environment variables in `compose.yaml` also automatically prioritize `DB_HOST` (`db`) inside the container.

---

## 🧪 Testing

This project includes automated tests and browser testing evidence:

- **PHPUnit**: 60 tests (530 assertions) covering authentication flows, booking, payment and its verification, consultations, prescriptions, data isolation between users, and password reset.
- **Browser E2E**: 47 screenshot evidence files of user-flow testing in the `tests/browser-evidence/` folder, from the landing page to the pharmacy queue and the 390px mobile layout.

Run the full test suite:

```bash
docker compose exec app vendor/bin/phpunit --no-coverage
```

---

## 🏗️ Database Architecture

The system uses **16 application tables** with defined relationships, plus CodeIgniter's built-in `migrations` table:

```
users ──┬── patients ──── appointments ──── consultations ──┬── prescriptions ──── prescription_items
        │                      │                │           └── medical_records
        │                      │                └── messages
        │                      └── payments
        ├── doctors ──── doctor_schedules
        ├── family_members
        ├── notifications
        ├── password_resets
        └── audit_logs

specializations (Specialization Master Data)
```

The complete schema of every table can be found in the migration files under `app/Database/Migrations/`.

---

## 📁 Project Structure

```
Orion-Clinic-dev/
├── app/
│   ├── Config/            # Framework configuration (Routes, Database, Filters)
│   ├── Constants/         # Application constants (SVG Icons)
│   ├── Controllers/       # Main controllers (Auth, Patient, Doctor, Admin, Pharmacy, Chat)
│   ├── Database/
│   │   ├── Migrations/    # Database schema migration files
│   │   └── Seeds/         # Initial data seeder (TelemedicineSeeder)
│   ├── Filters/           # Auth and role middleware
│   ├── Helpers/           # Custom helpers (icon_helper)
│   ├── Models/            # 16 CodeIgniter 4 models
│   └── Views/
│       ├── admin/         # Administrator management panel
│       ├── auth/          # Login and registration
│       ├── components/    # Sidebar and responsive navigation
│       ├── doctor/        # Doctor consultation panel and schedules
│       ├── layouts/       # Main templates
│       ├── patient/       # Patient booking panel and history
│       └── pharmacy/      # Pharmacy prescription redemption panel
├── public/                # Apache document root (index.php, .htaccess, assets, CSS, JS)
├── tests/                 # PHPUnit automated tests
├── Dockerfile             # PHP 8.2 + Apache image definition for the application
├── compose.yaml           # Multi-container orchestration (app + MariaDB 10.11)
├── .dockerignore          # Docker build context exclusion rules
├── .env.example           # Safe environment configuration template
├── orionclinic.sql        # Database schema and initial development data
└── LICENSE                # MIT License
```

---

## 🛠️ Tech Stack

| Layer | Technology |
| :--- | :--- |
| **Backend** | PHP 8.2, CodeIgniter 4.7 |
| **Frontend** | Tailwind CSS 3.4 (locally compiled), jQuery 3.7, SweetAlert2 |
| **Database** | MariaDB 10.11 LTS / MySQL with Foreign Key Constraints |
| **Container** | Docker & Docker Compose (`php:8.2-apache-bookworm`, `mariadb:10.11`) |
| **Fonts & Icons** | Plus Jakarta Sans (Google Fonts) & Custom Inline SVG Icon System |

---

## 👥 Development Team

| Name | Role |
| :--- | :--- |
| Nayyara Rauf Ghani Al Khayri | Team Lead, Patient Module |
| M. Jottie Ramadhan Putu Sigit | Foundation and Authentication, MVC Architecture, Docker and Releases |
| Yola Enova Sabilla | Doctor Module, UI/UX, Manual Testing |
| Najwa Handaria Suparna | Pharmacy and Admin Modules, Documentation |
| Chandra Andika Putra | Database and ERD, Chat Module, Automated Testing |

> **Universitas Dian Nuswantoro** — Semarang, 2026

---

## 📄 License

This project is licensed under the [MIT License](LICENSE).
