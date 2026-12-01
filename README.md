# UltraGym — Full-Stack Gym Management Platform

End-to-end gym management system covering member lifecycle, classes, trainers, billing, and operational dashboards.

## Overview

UltraGym is a full-stack platform for running a gym day-to-day: front-desk member management, membership plans and renewals, class scheduling, staff roles, and reporting. The API is a Laravel REST backend secured with token auth; the web client is a React SPA.

## Key Features

- **Member management** — registrations, profiles, membership plans, renewals
- **Role-based access** — granular permissions via Spatie roles (admin, staff, trainer, member)
- **Class & trainer scheduling** — sessions, assignments, capacity tracking
- **Billing & payments** — invoices and payment records
- **Dashboards & reporting** — operational metrics and membership analytics
- **Containerized deployment** — Docker Compose + GitHub Actions workflow + `deploy.sh`

## Tech Stack

| Layer | Technology |
|---|---|
| Frontend | React 18, TypeScript, Vite, Tailwind CSS, TanStack Query, Zustand, React Hook Form + Zod |
| Backend | Laravel, Laravel Sanctum, Spatie Laravel Permission |
| Database | MySQL / SQLite (configurable) |
| DevOps | Docker Compose, GitHub Actions, shell deploy script |

## Local Setup

### Prerequisites

- PHP 8.2+, Composer
- Node.js 20+
- MySQL 8 (or use the default SQLite for a quick start)

### 1. Backend (Laravel API)

```powershell
cd backend
composer install
Copy-Item .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve                 # API on http://localhost:8000
```

### 2. Frontend (React SPA)

```powershell
cd ../frontend
npm install
npm run dev                       # Vite dev server
```

Point the frontend API base URL at the Laravel server (see `frontend` env config), then sign in with the first admin user you seed.

### 3. Docker (optional)

```powershell
docker compose up -d
```

## Project Structure

```
backend/    Laravel API (Sanctum auth, roles, migrations)
frontend/   React + TypeScript SPA
docs/       Product and architecture documentation
.github/    CI workflow
```
