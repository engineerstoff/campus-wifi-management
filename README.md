# Campus Network RADIUS Management System

A comprehensive university WiFi management platform with RADIUS authentication, billing, self-service portal, role-based admin, real-time alerts, and mobile money integration.

Built on **Laravel 8 + Filament 2** (TALL stack) with **FreeRADIUS** for AAA.

---

## Architecture

```
┌─────────────────────────────────────────────┐
│          Web Browser (Admin / Portal)        │
├─────────────────────────────────────────────┤
│         Laravel 8 + Filament 2 (TALL)        │
│    Tailwind CSS · Alpine.js · Livewire       │
├─────────────────────────────────────────────┤
│         MySQL (Eloquent ORM)                 │
│   radius_accounts · radcheck · radacct       │
│   invoices · receipts · plans · nas · etc    │
├─────────────────────────────────────────────┤
│           FreeRADIUS Server                   │
│   Auth → radcheck · Acct → radacct           │
│   Group → radusergroup                       │
├─────────────────────────────────────────────┤
│   Network Infrastructure (MikroTik/Cisco/AP) │
└─────────────────────────────────────────────┘
```

---

## Features

### Authentication & RADIUS
- **Students** — login via index number, authenticated against `radcheck`
- **Staff / Lecturers / Management** — login via staff ID, differentiated by department & group
- **User Groups** — control concurrent sessions, VLAN assignment, bandwidth profile, session timeout
- **Location tracking** — NAS devices have `building` + `floor`, joinable via `radacct.nasipaddress`

### Admin Dashboard (`/admin`)
- **Stats overview** — online users, students, staff, pending devices, revenue
- **Active sessions chart** — 24h concurrent sessions (line chart)
- **Bandwidth top talkers** — top 10 data users today (bar chart)
- **Pending device registrations** — approve/deny MAC addresses
- **Login activity viewer** — full `radacct` table with filters (username, date range, NAS location, status)

### User Management
- Radius Accounts (students, staff, guests)
- Departments & User Groups
- User Devices (MAC registration)
- Bulk Student Import (CSV upload)
- Concurrent session limits per group

### Network Management
- NAS Devices (routers, APs, controllers — with building/floor metadata)
- SSID Profiles (VLAN assignment per SSID)

### Billing System
- **Plans** — hourly, daily, weekly, monthly, lifetime (speed caps, data limits, time limits)
- **Invoices** — auto-generated daily/monthly via `invoices:generate` scheduled command
- **Receipts** — payment tracking with mobile money references
- **Vouchers** — pre-paid scratch cards for guest/temporary access
- **Payment gateways** — MTN Mobile Money, Vodafone Cash, AirtelTigo Money

### Self-Service Portal (`/portal`)
- Student/staff login (index number or staff ID)
- Dashboard — online status, plan info, balance, today's usage, recent sessions
- Usage history — date-filtered session log with pagination
- Billing — view invoices, pay via mobile money (MTN/Vodafone/AirtelTigo)
- Receipts — payment history
- Device registration — self-service MAC address registration

### Role-Based Access Control
| Role | Access |
|------|--------|
| `super_admin` | Full access to everything |
| `admin` | All areas except settings |
| `it_staff` | Network, Users, Reports |
| `finance` | Billing, Reports |

### Real-Time Alerts
- **Data limit warnings** — hourly check, notifies admins at 90% usage, auto-suspends at 100%
- **Suspicious login detection** — every 10 minutes, detects:
  - Multiple concurrent sessions from 3+ different locations
  - 10+ rapid reconnection attempts within an hour

---

## Tech Stack

| Layer | Technology |
|-------|-----------|
| **Backend** | PHP 7.3+ / 8.0+, Laravel 8 |
| **Admin Panel** | Filament 2 (Tailwind, Alpine.js, Livewire) |
| **Database** | MySQL (via Eloquent ORM) |
| **RADIUS** | FreeRADIUS (separate process, shared DB) |
| **API Auth** | Laravel Sanctum |
| **Payments** | MTN MoMo, Vodafone Cash, AirtelTigo Money APIs |
| **Frontend** | Blade, Tailwind CSS, Font Awesome |

---

## Installation

### Prerequisites
- PHP ^7.3 or ^8.0
- Composer
- MySQL 5.7+ or MariaDB 10.3+
- Node.js & npm (for asset compilation)

### Setup

```bash
# 1. Clone and install dependencies
cd isp-radius-system
composer install

# 2. Environment configuration
cp .env.example .env
# Edit .env with your database credentials and app settings

# 3. Generate app key
php artisan key:generate

# 4. Run migrations
php artisan migrate

# 5. Seed sample data (admin user + sample portal accounts + plans + departments)
php artisan db:seed

# 6. Start development server
php artisan serve --host=0.0.0.0 --port=8000
```

---

## Sample Login Credentials

After running `php artisan db:seed`, the following accounts are created for testing:

### Admin (Filament Dashboard)
| Email | Password | Role |
|-------|----------|------|
| `admin@campus.edu` | `admin123` | super_admin |

### Portal (Student / Staff Self-Service)
| Username | Password | Type | Name | Plan |
|----------|----------|------|------|------|
| `2024001` | `pass123` | Student | John Doe | Student Monthly (5Mbps, 50GB) |
| `2024002` | `pass123` | Student | Jane Smith | Student Monthly (5Mbps, 50GB) |
| `STF001` | `staff123` | Staff | Robert Johnson | Staff Monthly (20Mbps, 200GB) |
| `LEC001` | `lecturer123` | Lecturer | Sarah Williams | Staff Monthly (20Mbps, 200GB) |
| `MGT001` | `mgmt123` | Management | Michael Brown | Staff Monthly (20Mbps, 200GB) |

Portal login accepts **username**, **student ID**, or **staff ID** interchangeably.

---

### FreeRADIUS Integration

Configure FreeRADIUS to use the same MySQL database:

```sql
# /etc/freeradius/3.0/mods-enabled/sql
sql {
    driver = "rlm_sql_mysql"
    server = "localhost"
    port = 3306
    login = "root"
    password = ""
    radius_db = "laravel"
}
```

The following tables are FreeRADIUS-compatible:
- `radcheck` — authentication credentials
- `radacct` — accounting/session records
- `radusergroup` — group policy mapping
- `nas` — NAS device definitions

---

## Scheduled Tasks

Add this to your crontab:

```cron
* * * * * cd /path/to/project && php artisan schedule:run >> /dev/null 2>&1
```

The following commands run automatically:

| Command | Schedule | Description |
|---------|----------|-------------|
| `invoices:generate --type=daily` | Daily 00:30 | Daily invoice generation |
| `invoices:generate --type=monthly` | 1st of month 01:00 | Monthly invoice generation |
| `alerts:check-data-limits` | Hourly | Check data usage vs plan limits |
| `alerts:detect-suspicious-logins` | Every 10 min | Detect suspicious login activity |

---

## Routes

### Admin (Filament)
| Method | URI | Description |
|--------|-----|-------------|
| GET | `/admin` | Admin dashboard |
| GET | `/admin/login` | Admin login |
| — | `/admin/*` | All Filament resources |

### Self-Service Portal
| Method | URI | Description |
|--------|-----|-------------|
| GET | `/portal/login` | Portal login |
| POST | `/portal/login` | Authenticate |
| GET | `/portal/dashboard` | User dashboard |
| GET | `/portal/usage` | Session history |
| GET | `/portal/billing` | Invoices & payments |
| POST | `/portal/billing/pay` | Pay via mobile money |
| GET | `/portal/receipts` | Payment receipts |
| GET | `/portal/devices` | Device management |
| POST | `/portal/devices` | Register a device |
| DELETE | `/portal/devices/{id}` | Remove a device |

### API (Payment Webhooks)
| Method | URI | Description |
|--------|-----|-------------|
| POST | `/api/payments/mtn_momo/callback` | MTN MoMo callback |
| POST | `/api/payments/vodafone_cash/callback` | Vodafone Cash callback |
| POST | `/api/payments/airtel_tigo/callback` | AirtelTigo callback |

---

## Mobile Money Configuration

Set the following in `.env` to enable payment gateways:

```env
PAYMENT_DEFAULT_GATEWAY=mtn_momo
PAYMENT_CURRENCY=GHS

# MTN Mobile Money
MTN_MOMO_ENABLED=true
MTN_MOMO_API_KEY=your_api_key
MTN_MOMO_API_USER=your_api_user
MTN_MOMO_COLLECTION_PRIMARY_KEY=your_primary_key
MTN_MOMO_COLLECTION_SECONDARY_KEY=your_secondary_key

# Vodafone Cash
VODAFONE_CASH_ENABLED=true
VODAFONE_CASH_API_KEY=your_api_key
VODAFONE_CASH_API_SECRET=your_secret
VODAFONE_CASH_MERCHANT_ID=your_merchant_id

# AirtelTigo Money
AIRTEL_TIGO_ENABLED=true
AIRTEL_TIGO_API_KEY=your_api_key
AIRTEL_TIGO_API_SECRET=your_secret
AIRTEL_TIGO_MERCHANT_ID=your_merchant_id
```

---

## Project Structure

```
app/
├── Console/
│   ├── Commands/
│   │   ├── GenerateInvoices.php
│   │   ├── CheckDataLimits.php
│   │   └── DetectSuspiciousLogins.php
│   └── Kernel.php
├── Filament/
│   ├── Pages/
│   │   ├── Dashboard.php
│   │   ├── Reports.php
│   │   ├── BulkStudentImport.php
│   │   └── LoginActivity.php
│   ├── Resources/
│   │   ├── NasResource.php
│   │   ├── SsidProfileResource.php
│   │   ├── PlanResource.php
│   │   ├── RadiusAccountResource.php
│   │   ├── DepartmentResource.php
│   │   ├── UserGroupResource.php
│   │   ├── UserDeviceResource.php
│   │   ├── InvoiceResource.php
│   │   ├── ReceiptResource.php
│   │   ├── VoucherResource.php
│   │   └── SettingResource.php
│   └── Widgets/
│       ├── DashboardStatsOverview.php
│       ├── ActiveSessionsChart.php
│       ├── BandwidthTopTalkers.php
│       └── RecentDeviceRegistrations.php
├── Http/
│   ├── Controllers/Portal/
│   │   ├── AuthController.php
│   │   ├── DashboardController.php
│   │   ├── UsageController.php
│   │   ├── BillingController.php
│   │   ├── DeviceController.php
│   │   └── PaymentWebhookController.php
│   └── Middleware/
│       ├── CheckRole.php
│       └── PortalAuthenticate.php
├── Models/
│   ├── User.php
│   ├── RadiusAccount.php
│   ├── Nas.php
│   ├── Plan.php
│   ├── Invoice.php
│   ├── Receipt.php
│   ├── Voucher.php
│   ├── Department.php
│   ├── UserGroup.php
│   ├── UserDevice.php
│   ├── BandwidthTracking.php
│   ├── RadAcct.php
│   ├── RadCheck.php
│   └── Setting.php
├── Notifications/
│   ├── DataLimitWarning.php
│   └── SuspiciousLoginAlert.php
├── Providers/
│   ├── AppServiceProvider.php
│   └── AuthServiceProvider.php
└── Services/
    ├── PaymentGateway.php
    ├── MtnMoMoGateway.php
    ├── VodafoneCashGateway.php
    ├── AirtelTigoGateway.php
    └── PaymentManager.php

config/
├── filament.php
├── payments.php
└── ...

database/migrations/
├── 2014_10_12_000000_create_users_table.php
├── 2024_01_01_000001_create_nas_table.php
├── 2024_01_01_000002_create_plans_table.php
├── 2024_01_01_000003_create_radius_accounts_table.php
├── 2024_01_01_000004_create_campus_network_tables.php
├── 2024_01_01_000005_create_invoices_table.php
├── 2024_01_01_000006_create_receipts_table.php
├── 2024_01_01_000007_create_vouchers_table.php
├── 2024_01_01_000008_create_bandwidth_trackings_table.php
├── 2024_01_01_000009_create_settings_table.php
├── 2024_01_01_000010_add_roles_to_users_table.php
└── 2024_01_01_000011_create_notifications_table.php

resources/views/
├── filament/pages/
│   ├── reports.blade.php
│   ├── bulk-student-import.blade.php
│   └── login-activity.blade.php
└── portal/
    ├── layouts/app.blade.php
    ├── auth/login.blade.php
    ├── dashboard.blade.php
    ├── usage.blade.php
    ├── session-detail.blade.php
    ├── billing.blade.php
    ├── receipts.blade.php
    └── devices.blade.php

routes/
├── web.php
├── api.php
└── console.php
```

---

## Database Schema (Key Tables)

### `radius_accounts` — user accounts
`username, student_id, staff_id, password, account_type(student/staff/guest), plan_id, status, balance, is_online, building, room_number, batch_year, program`

### `radcheck` — FreeRADIUS authentication
`username, attribute(Cleartext-Password), op(:=), value`

### `radacct` — FreeRADIUS accounting
`username, nasipaddress, acctstarttime, acctstoptime, acctsessiontime, acctinputoctets, acctoutputoctets, acctterminatecause, callingstationid, framedipaddress`

### `nas` — network devices
`nasname, shortname, type, secret, building, floor, api_port, community, is_active`

### `user_groups` — group policies
`groupname, concurrent_limit, default_vlan, bandwidth_profile, session_timeout`

### `invoices` — billing
`invoice_number, radius_account_id, plan_id, amount, tax, total, paid_amount, status(pending/paid/partial/cancelled/overdue), issue_date, due_date`

### `receipts` — payments
`receipt_number, radius_account_id, invoice_id, amount, payment_method, payment_date`

### `plans` — service plans
`name, type(daily/weekly/monthly/lifetime), price, speed_up, speed_down, data_limit, time_limit, validity_days`

---

## Testing

```bash
# Run all tests
php artisan test

# Run a specific command manually
php artisan invoices:generate --type=daily
php artisan alerts:check-data-limits
php artisan alerts:detect-suspicious-logins
```
