# Product Manager

Full-stack product management app built with NestJS, Nuxt 3, Laravel Filament, and PostgreSQL.

## Stack

| Layer | Tech |
|---|---|
| Frontend | Nuxt 3 |
| REST API | NestJS + TypeORM |
| Admin Panel | Laravel 11 + Filament v3 |
| Database | PostgreSQL 16 |
| CI/CD | GitLab CI |

---

## Running locally

### Prerequisites
- Docker & Docker Compose
- Node.js 20+ (if running without Docker)
- PHP 8.2+ & Composer (if running without Docker)

### With Docker (recommended)

```bash
git clone <repo-url> && cd product-manager

# Copy env files
cp backend-api/.env.example backend-api/.env
cp frontend/.env.example frontend/.env
cp admin-panel/.env.example admin-panel/.env

# Start everything
docker compose up -d
```

Services will be available at:
- Frontend → http://localhost:3000
- REST API → http://localhost:4000
- Admin Panel → http://localhost:8000/admin

Default admin credentials (Filament):
```
Email: admin@admin.com
Password: Admin1234
```
> Create the admin user with: `docker compose exec admin-panel php artisan make:filament-user`

---

### Without Docker

**1. PostgreSQL**

Create a database named `products_db` and run `infra/schema.sql`.

**2. Backend API (NestJS)**

```bash
cd backend-api
cp .env.example .env   # adjust DB credentials
npm install
npm run start:dev      # runs on :4000
```

**3. Frontend (Nuxt)**

```bash
cd frontend
cp .env.example .env
npm install
npm run dev            # runs on :3000
```

**4. Admin Panel (Laravel)**

```bash
cd admin-panel
cp .env.example .env   # adjust DB credentials
composer install
php artisan key:generate
php artisan migrate
php artisan make:filament-user
php artisan serve      # runs on :8000
```

---

## API Endpoints

```
GET  /api/products?page=1&limit=10&search=keyword   List products (paginated)
GET  /api/products/:id                               Get single product
POST /api/products                                   Create product
```

**POST body:**
```json
{
  "name": "Product Name",
  "description": "Some description here",
  "price": 99000
}
```

---

## CI/CD Pipeline

The `.gitlab-ci.yml` runs four stages:

1. **lint** — ESLint on NestJS & Nuxt, Laravel Pint on PHP
2. **test** — Jest (NestJS) and PHPUnit (Laravel) against a real PostgreSQL service container
3. **build** — Docker images built and pushed to the GitLab Container Registry, tagged with commit SHA and `latest`
4. **deploy**
   - `develop` branch → auto-deploys to **staging** via SSH
   - `main` branch → manual gate to **production**

Required CI/CD variables: `DO_SSH_KEY`, `DO_HOST_STAGING`, `DO_HOST_PROD`

---

## Infrastructure (Digital Ocean + Terraform)

No actual Terraform files are required per the spec, but this is the provisioning plan:

**Resources managed by Terraform:**

- **`digitalocean_droplet`** — Two Ubuntu 22.04 droplets (staging + production), sized at `s-2vcpu-4gb`. Both run Docker Compose to host all three app services.
- **`digitalocean_managed_database`** — A managed PostgreSQL 16 cluster (`db-s-1vcpu-1gb` for staging, `db-s-1vcpu-2gb` for production). Using a managed DB instead of self-hosted avoids handling backups and failover manually.
- **`digitalocean_vpc`** — Private network so the droplets talk to the database over a private IP, not the public internet.
- **`digitalocean_firewall`** — Inbound rules: allow 80/443 from anywhere, 22 from a trusted IP only. The database port (5432) is accessible only from inside the VPC.
- **`digitalocean_domain` + `digitalocean_record`** — DNS A records pointing `yourdomain.com` and `admin.yourdomain.com` to the production droplet IP.
- **`digitalocean_spaces_bucket`** — S3-compatible object storage for Laravel file uploads and static asset backups.

State is stored remotely in a Terraform Cloud workspace (or DO Spaces with state locking) so the pipeline and team members share the same state.
