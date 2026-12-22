# BusinessFlow CRM

**A Modern, Bilingual Customer Relationship Management Application**

BusinessFlow CRM is a full-stack CRM application designed to help businesses manage customer information, organize follow-up activities, and monitor customer relationships through a responsive and user-friendly interface.

## Key Features

- **Customer Management:** Create, edit, view, and delete customer records.
- **Dashboard:** Monitor customer statistics and business activities.
- **Follow-up Management:** Schedule calls, emails, meetings, and notes.
- **Reminders:** Track upcoming and pending follow-up activities.
- **Search & Filtering:** Find and organize customer records.
- **Bulk Actions:** Update or delete multiple customers.
- **CSV Import & Export:** Import customer data and export records.
- **Bilingual Interface:** English and Persian language support.
- **RTL / LTR Support:** Automatic layout direction switching.
- **Responsive Design:** Desktop, tablet, and mobile support.

## Technology Stack

| Technology | Purpose |
|---|---|
| Laravel 13 | Backend framework |
| PHP 8.3 | Server-side development |
| React 19 | Frontend interface |
| Vite 8 | Frontend build tool |
| Tailwind CSS 4 | Styling |
| MariaDB 10.11 | Database |

## Installation

### Requirements

- PHP 8.3+
- Composer
- Node.js and npm
- MySQL or MariaDB

### Setup

Clone the repository:

```bash
git clone YOUR_REPOSITORY_URL
cd businessflow-crm
```

Install dependencies:

```bash
composer install
npm install
```

Create your environment file:

```bash
cp .env.example .env
php artisan key:generate
```

Configure your database credentials in `.env`, then run:

```bash
php artisan migrate
npm run build
php artisan serve
```

Open the application:

```text
http://127.0.0.1:8000
```

## API Overview

| Method | Endpoint | Description |
|---|---|---|
| GET | `/api/customers` | List customers |
| POST | `/api/customers` | Create customer |
| GET | `/api/customers/{customer}` | View customer |
| PUT | `/api/customers/{customer}` | Update customer |
| DELETE | `/api/customers/{customer}` | Delete customer |
| GET | `/api/dashboard` | Dashboard statistics |
| GET | `/api/reminders` | Retrieve reminders |
| GET | `/api/customers/{customer}/follow-ups` | View follow-ups |
| POST | `/api/customers/{customer}/follow-ups` | Create follow-up |
| PATCH | `/api/follow-ups/{followUp}/complete` | Complete follow-up |

## Testing

Run the Laravel test suite:

```bash
php artisan test
```

Build frontend assets:

```bash
npm run build
```

Core customer management, follow-up workflows, reminders, CSV operations, bulk actions, search, pagination, language switching, and responsive layouts have been manually tested.

## Project Status

BusinessFlow CRM has been developed and verified in a local development environment.

Further automated testing, security review, and production deployment are planned improvements.

## Future Improvements

- Automated CRM-specific test coverage
- Authentication and role-based permissions
- Production deployment
- Advanced analytics and reporting

---

**BusinessFlow CRM**  
*Organize customers. Manage relationships. Grow your business.*