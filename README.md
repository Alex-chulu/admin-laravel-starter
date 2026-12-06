# Admin Laravel Starter

A reusable Laravel application starter maintained by SmartTech to accelerate the development of business applications and client projects.

The starter provides a standard administrative foundation with authentication, user management, role-based access control, dashboard functionality and essential system utilities.

The objective is to eliminate repetitive initial development work and establish consistent engineering standards across SmartTech projects.

---

## 1. Project Objectives

- Provide a reusable starting point for new Laravel applications.
- Reduce repetitive setup and development work.
- Establish consistent application architecture and coding conventions.
- Provide essential administrative functionality out of the box.
- Keep the starter lightweight and easy to customise.
- Allow project-specific functionality to be developed independently.

**Build once. Reuse across projects.**

---

## 2. Technology Stack

| Component | Technology |
|---|---|
| Backend | Laravel |
| Language | PHP |
| Administration panel | Filament |
| Frontend | Blade |
| Interactive components | Livewire |
| CSS framework | Tailwind CSS |
| Database | MySQL |
| Authentication | Laravel Authentication |
| Permissions | Spatie Laravel Permission |
| Activity logging | Spatie Activitylog |
| Development tools | Composer, Artisan |
| Version control | Git / GitHub |

---

## 3. Core Modules

The starter will focus strictly on basic administrative functionality.

### 3.1 Authentication
- User login and logout.
- Password reset.
- Secure authentication.
- Session management.

### 3.2 Dashboard
- Administrative dashboard.
- Basic system overview.
- Summary statistics.
- Recent activity.

### 3.3 User Management
- View users.
- Create users.
- Edit user information.
- Activate and deactivate accounts.
- Manage user roles.

### 3.4 Roles and Permissions
- Create and manage roles.
- Define permissions.
- Assign permissions to roles.
- Control access to administrative functionality.

### 3.5 Profile Management
- View and update personal information.
- Change password.
- Manage profile information.

### 3.6 System Settings
- Application name.
- Application logo.
- Basic application preferences.
- General system configuration.

### 3.7 Activity Logging
- Track important user activities.
- Record relevant administrative actions.
- Maintain activity history.

### 3.8 Notifications
- In-app notifications.
- Administrative notifications.
- Notification centre.

---

## 4. Application Architecture

The starter will follow Laravel's conventional application architecture.

Business logic should remain independent of presentation and HTTP request handling.

### Architectural Principles

1. Controllers should handle HTTP requests and responses, not contain extensive business logic.
2. Business operations should be encapsulated in reusable actions or service classes where appropriate.
3. Models should manage their respective data relationships and domain behaviour.
4. Authorization should be enforced through policies, middleware and permissions.
5. Validation should be handled using Laravel Form Requests or appropriate Filament validation.
6. Database operations should use Laravel's Eloquent ORM and migrations.

### API Readiness

The application should be API-ready without being API-dependent.

- Separate API controllers from web controllers.
- Organise API routes independently.
- Use versioned API routes when APIs are introduced.
- Keep business logic reusable across web and API interfaces.
- Avoid duplicating business operations between controllers.

REST APIs will only be implemented when required by a project, such as external integrations, mobile applications or independent frontend clients.

---

## 5. Proposed Project Structure

The initial structure will follow Laravel conventions, with additional organisation for reusable business logic.

```text
app/
├── Actions/
├── Enums/
├── Http/
│   ├── Controllers/
│   │   ├── Web/
│   │   └── Api/
│   ├── Middleware/
│   └── Requests/
├── Models/
├── Policies/
├── Providers/
├── Services/
└── Support/

resources/
├── css/
├── js/
└── views/

routes/
├── web.php
└── api.php

database/
├── factories/
├── migrations/
└── seeders/
```

This is a starting convention, not a requirement to create empty directories or classes for functionality we do not need.

---

## 6. Development Principles

### Simplicity
Avoid unnecessary abstractions, dependencies and architectural complexity.

### Reusability
Build common functionality in a way that can be reused across different applications.

### Maintainability
Use clear naming conventions, organised code and consistent development practices.

### Security
Apply authentication, authorization, input validation and secure data handling throughout the application.

### Extensibility
Allow future applications to introduce their own modules without modifying the starter's fundamental architecture unnecessarily.

### Independence
Each project created from this starter will have its own codebase, database, configuration and deployment.

---

## 7. Development Roadmap

| Phase | Deliverable |
|---|---|
| 1 | Laravel installation and project configuration |
| 2 | Filament installation and administration panel |
| 3 | Authentication and user management |
| 4 | Roles and permissions |
| 5 | Dashboard and profile management |
| 6 | System settings |
| 7 | Activity logging and notifications |
| 8 | Testing, documentation and release |

---

## 8. Repository Usage

This repository serves as the internal SmartTech Laravel starter template.

New projects can be created by cloning or generating a new repository from the starter.

Each new application should have its own:

- Application name and branding.
- Environment configuration.
- Database.
- Business-specific modules.
- Git repository.
- Deployment configuration.

Improvements to the starter should be maintained independently and incorporated into future projects deliberately.

---

## 9. Project Scope

The starter is intentionally limited to essential administrative functionality.

It is not intended to be a complete business management system, SaaS platform or universal application framework.

Features such as accounting, inventory, CRM, procurement, subscriptions and organisation management will be developed separately when required by individual projects.

---

**Maintained by SmartTech**

*Internal Engineering Asset*
