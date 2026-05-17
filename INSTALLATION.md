# Installation Guide

Follow these instructions to set up the **Elite SaaS Hotel** platform in your local development environment.

## Prerequisites

Ensure you have the following installed on your local machine:
- **PHP** >= 8.2
- **Composer** (latest)
- **Node.js** & **NPM** (or Bun/Yarn)
- **MySQL** or **PostgreSQL**
- **Redis** (optional, recommended for queue/cache)

## Step-by-Step Setup

1. **Clone the repository:**
   ```bash
   git clone https://github.com/your-org/elite-saas-hotel.git
   cd elite-saas-hotel
   ```

2. **Install PHP Dependencies:**
   ```bash
   composer install
   ```

3. **Install Node Dependencies:**
   ```bash
   npm install
   ```

4. **Environment Configuration:**
   Copy the `.env.example` file to create your local `.env`.
   ```bash
   cp .env.example .env
   ```
   *See [Environment Setup](ENVIRONMENT_SETUP.md) for detailed configuration.*

5. **Generate Application Key:**
   ```bash
   php artisan key:generate
   ```

6. **Database Migration & Seeding:**
   ```bash
   php artisan migrate --seed
   ```
   *(Ensure your database is created and configured in `.env` before running this step).*

7. **Compile Frontend Assets:**
   ```bash
   npm run dev
   ```

8. **Run the Development Server:**
   ```bash
   php artisan serve
   ```

Your application should now be accessible at `http://localhost:8000`.
