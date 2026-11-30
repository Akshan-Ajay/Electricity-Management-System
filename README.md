# Electricity Management System

A role-based Electricity Management System built with PHP and Microsoft SQL Server (`ElectricityDB`) for managing customers, meters, meter readings, tiered tariffs, billing, payments, complaints, notifications, and reporting.

## Features & User Roles

* **Admin:** Register and view customers, assign or unassign meters, add/edit/delete staff accounts, inspect customer billing status, review and update complaints, and log out.
* **Meter Reader:** View assigned accounts, submit new meter readings, check reading history, and track assigned/pending reading counts.
* **Billing Clerk:** Search bills, filter unpaid/partially paid accounts, calculate bill amounts/balances, and record payments (`Cash`, `Card`, `Online`).
* **Manager:** Review monthly revenue, usage patterns, customer summaries, defaulter lists, and visual analytics.
* **Customer:** Log in, check bills and payment history, pay bills, submit complaints (with issue type and photo evidence), and view notifications/smart meter readings.

## Sample Login Credentials

The following sample accounts are inserted into the `[User]` table by the SQL seed script:

| Username | Password | Role | Full Name | Email | Phone |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `admin1` | `adminpass` | Admin | Admin User | `admin@example.com` | `0771000001` |
| `meter1` | `meterpass` | Meter Reader (updated to `MeterReader`) | Meter Reader User | `meter@example.com` | `0771000002` |
| `billing1` | `billingpass` | Billing Clerk (updated to `BillingClerk`) | Billing Clerk User | `billing@example.com` | `0771000003` |
| `manager1` | `managerpass` | Manager | Manager User | `manager@example.com` | `0771000004` |
| `customer1` | `customerpass` | Customer | Customer User | `customer@example.com` | `0771000005` |
| `customer2` | `customer2pass` | Customer | Customer Two | `customer2@example.com` | `0771000006` |
| `customer3` | `customer3pass` | Customer | Customer Three | `customer3@example.com` | `0771000007` |
| `customer4` | `customer4pass` | Customer | Customer Four | `customer4@example.com` | `0771000008` |
| `meter2` | `meter2pass` | Meter Reader (updated to `MeterReader`) | Meter Reader Two | `meter2@example.com` | `0771000009` |
| `billing2` | `billing2pass` | Billing Clerk (updated to `BillingClerk`) | Billing Clerk Two | `billing2@example.com` | `0771000010` |

*Note: These are local development/demo credentials from the SQL seed script—change all passwords before deploying to any shared or production environment.*

## Database Schema (`ElectricityDB`)

### Core Tables
* `[User]` — System staff/user accounts (`UserID`, `Username`, `Password`, `Role`, `FullName`, `Email`, `Phone`, `AccountNumber`)
* `Customer` — Customer records (`AccountNumber`, `Name`, `Address`, `Phone`, `Email`)
* `Meter` — Meter inventory and customer assignments (`MeterID`, `AccountNumber`, `MeterNumber`, `InstallationDate`, `Status`)
* `Tariff` — Tiered unit ranges, rates, and fixed charges (`TariffID`, `UnitFrom`, `UnitTo`, `Rate`, `FixedCharges`)
* `MeterReading` — Recorded meter readings, units, officers, status, and paid amounts (`ReadingID`, `MeterID`, `ReadingDate`, `Units`, `PreviousReading`, `CurrentReading`, `Photo`, `Notes`, `OfficerID`, `Status`, `CreatedAt`, `PaidAmount`)
* `Bill` — Billing records (`BillID`, `AccountNumber`, `BillDate`, `UnitsConsumed`, `Amount`, `Status`)
* `Payment` — Payment transactions (`PaymentID`, `BillID`, `ReadingID`, `PaymentDate`, `Amount`, `PaymentMode`)
* `Complaint` — Customer/staff complaints (`ComplaintID`, `AccountNumber`, `SubmittedBy`, `Description`, `Status`, `DateSubmitted`, `IssueType`, `EvidencePhoto`)
* `CustomerLogin` — Customer login credentials (`LoginID`, `AccountNumber`, `Username`, `Password`)
* `Notifications` — System alerts and notifications (`NotificationID`, `AccountNumber`, `Message`, `Link`, `CreatedAt`, `IsRead`)

### Triggers, Functions, Views & Stored Procedures
* **Triggers:** `trg_UpdateMeterReadingAfterPayment`
* **Functions:** `fn_GetCustomerByAccountNumber`, `fn_GetCustomerReadings`, `fn_GetBillDetails`, `fn_GetAllBills`, `fn_GetMeterReaderID`, `fn_GetTotalAssignedCustomers`, `fn_GetPendingReadings`, `fn_GetCustomerNameTVF`, `fn_GetPreviousReading`
* **Views:** `vw_AllCustomers`, `vw_AllTariffs`, `vw_AllCustomersForStatus`
* **Stored Procedures:** `AddCustomer`, `AddTariff`, `DeleteTariff`, `AssignMeter`, `UnassignMeter`, `DeleteStaff`, `UpdateStaff`, `AddStaff`, `AddComplaint`, `UpdateComplaintStatus`, `GetAllComplaints`, `GetUnreadNotifications`, `MarkNotificationAsRead`, `GetAllTariffsforcustomer`, `GetCustomerBills`, `GetCustomerPayments`, `AddCustomerComplaint`, `MakePayment`, `GetAssignedCustomersFull`, `GetAllCustomersFormeter`

## Setup Instructions

1. **Clone or place the project in XAMPP:**
   ```text
   C:\xampp\htdocs\ElectricitySystem2
