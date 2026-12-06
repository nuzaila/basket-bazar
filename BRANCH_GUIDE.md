# GitHub 5-Branch Push Guide (`nuzaila/basket-bazar`)

Each folder in this workspace is isolated so every team member can push their module to their assigned branch and open a Pull Request into `main` **without merge conflicts**.

## Branch Ownership
| Branch | Folder | Owner |
|---|---|---|
| `backend-database` | `backend-database/` | R. Reema Zeynab |
| `admin-panel` | `admin-panel/` | M. Ayshath Dhiyana |
| `frontend-customer` | `frontend-customer/` | A.A. Farhath Nuha |
| `integration-testing` | `integration-testing/` | M.I. Fathima Nuzaila |
| `main` | Full integrated project + root files | Merged via Pull Requests |

## Step-by-Step Commands (Run in PowerShell inside project root)

### 1. Connect this folder to your GitHub repo
```powershell
git init
git remote add origin https://github.com/nuzaila/basket-bazar.git
git fetch origin
```

### 2. Push `backend-database` branch
```powershell
git checkout -B backend-database origin/backend-database
git add backend-database .gitignore
git commit -m "Implement CodeIgniter 4 REST API and 10-table MySQL schema"
git push origin backend-database
```

### 3. Push `frontend-customer` branch
```powershell
git checkout -B frontend-customer origin/frontend-customer
git add frontend-customer .gitignore
git commit -m "Build complete customer Vue.js storefront matching wireframes"
git push origin frontend-customer
```

### 4. Push `admin-panel` branch
```powershell
git checkout -B admin-panel origin/admin-panel
git add admin-panel .gitignore
git commit -m "Build admin panel Vue.js app with products, offers, orders, categories, inquiries"
git push origin admin-panel
```

### 5. Push `integration-testing` branch
```powershell
git checkout -B integration-testing origin/integration-testing
git add integration-testing .gitignore
git commit -m "Add integration contract tests and Postman API collection"
git push origin integration-testing
```

### 6. Merge into `main` (via GitHub Pull Requests or locally)
On GitHub, open/update Pull Requests from `backend-database`, `frontend-customer`, `admin-panel`, and `integration-testing` into `main`, review, and merge. Or push the unified root directly to `main`:
```powershell
git checkout -B main origin/main
git add .
git commit -m "Integrate full Basket Bazaar website (backend, customer, admin, tests)"
git push origin main
```
