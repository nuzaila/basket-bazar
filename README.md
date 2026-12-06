# Basket Bazaar — Official Supermarket Website (Group 59)

**Course:** EER4189 – Software Design in Group (Open University of Sri Lanka)  
**Repository:** `https://github.com/nuzaila/basket-bazar`

## Project Structure (Aligned to 5 GitHub Branches)
- `backend-database/` → PHP 8.2 / CodeIgniter 4 REST API & MySQL 10-table schema (`backend-database` branch)
- `frontend-customer/` → Customer Vue 3 + Vite storefront (`frontend-customer` branch)
- `admin-panel/` → Admin Vue 3 + Vite management panel (`admin-panel` branch)
- `integration-testing/` → Integration contract tests & Postman API collection (`integration-testing` branch)
- Root docs & scripts → Unified repository entry point (`main` branch)

## Quick Start (Windows + XAMPP)
1. **Database**: Start MySQL in XAMPP and import `backend-database/database/basket_bazar.sql` in phpMyAdmin.
2. **Install Frontend Dependencies** (first time only):
   ```powershell
   cd frontend-customer; npm install; cd ..
   cd admin-panel; npm install; cd ..
   ```
3. **Launch All 3 Servers**:
   ```powershell
   .\start-dev.ps1
   ```
   - Backend REST API: `http://localhost:8080`
   - Customer Website: `http://localhost:5173`
   - Admin Panel: `http://localhost:5174`

## Demo Accounts
- **Customer**: `fernando@example.com` / `password`
- **Admin**: `admin` / `password`

See `BRANCH_GUIDE.md` for exact Git commands to push to your 5 GitHub branches.
