# Basket Bazaar — Integration & Testing (`integration-testing` branch)

Integration test suite and Postman API collection for verifying full-stack integration across `frontend-customer`, `admin-panel`, and `backend-database`.

## Run Integration Contract Tests
```powershell
cd integration-testing
npm test
```

## Run Full-Stack End-to-End Checklist
1. Import `backend-database/database/basket_bazar.sql` in MySQL (XAMPP).
2. Start PHP API: `C:\xampp\php\php.exe -S localhost:8080 -t backend-database/public`
3. Start Customer Frontend: `cd frontend-customer; npm run dev` (`http://localhost:5173`)
4. Start Admin Panel: `cd admin-panel; npm run dev` (`http://localhost:5174`)
5. Import `postman/BasketBazaar.postman_collection.json` into Postman to test all endpoints directly.
