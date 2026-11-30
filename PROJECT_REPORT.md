# Electricity Management System (`ElectricitySystem2`) — Project Report

## 1. Overview
An Information Management & Retrieval (PUSL2019) web application built with PHP and Microsoft SQL Server (`ElectricityDB`) to manage electricity customers, meters, meter readings, tiered tariffs, billing, payments, complaints, notifications, and reporting[cite: 2, 4, 16].

## 2. User Roles & Workflows
* **Admin:** Manage customers, assign/unassign meters, manage staff accounts, inspect customer billing status, review complaints, and log out[cite: 4, 5].
* **Meter Reader:** View assigned accounts, record meter readings, review reading history, and submit compliance updates[cite: 5].
* **Billing Clerk:** Search bills, filter unpaid/partially paid bills, and record payments (Cash, Card, Online)[cite: 5, 6].
* **Manager:** Review monthly revenue, usage patterns, customer summaries, defaulter lists, and Chart.js analytics views[cite: 6, 7].
* **Customer:** Register/log in, view balance and payment history, pay bills, submit complaints (with optional photo evidence), and view real-time/smart meter usage[cite: 7].

## 3. Database Architecture (`ElectricityDB`)
Core tables and database objects include[cite: 16, 21, 22, 23, 24]:
* **Tables:** `User`, `Customer`, `Meter`, `MeterReading`, `Tariff`, `Bill`, `Payment`, `Complaint`, `Notifications`, `CustomerLogin`, and `CustomerMeterReading`[cite: 16, 17, 18, 19, 20, 29].
* **Triggers:** `trg_UpdateMeterReadingAfterPayment`, `trg_NotifyNewMeterReading`[cite: 21].
* **Functions, Views & Stored Procedures:** Billing/reading helpers (`fn_GetAllBills`, `fn_GetPreviousReading`, etc.), reporting views (`vw_MonthlyRevenue`, `GetDefaulterList`, `vw_CustomerUsage`, `vw_DigitalSummary`, `vw_CustomerSummary`, `vw_UsagePatterns`), and operational procedures (`MakePayment`, `AddCustomerComplaint`, `sp_GetWeeklyConsumption`, etc.)[cite: 22, 23, 24, 32, 33, 34, 35, 36].

## 4. Local Setup (`XAMPP` + `SQL Server`)
1. Place the project folder at `C:\xampp\htdocs\ElectricitySystem2`.
2. Restore/run the SQL scripts in SQL Server Management Studio (SSMS) to create `ElectricityDB`, tables, sample data, and SQL objects[cite: 16, 21, 22, 23, 24].
3. Ensure `php_sqlsrv` and `php_pdo_sqlsrv` extensions and Microsoft ODBC Driver 18 for SQL Server are installed and enabled in `php.ini`.
4. Configure connection settings in PHP (`localhost\SQLEXPRESS` or target SQL Server instance, `Database => ElectricityDB`, and `TrustServerCertificate => true` for local TLS).