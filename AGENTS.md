# Repository Guidelines

## Project story
This project is university final assignment, I build for "Property Management System" using Laravel and "https://preview.keenthemes.com/html/metronic/docs/?page=index" frontend kits. So have to build using that frontend kits to more easy and smooth.


## Project Structure & Module Organization
All of the modal have factor and seeder.
The component have under resources/views/components. If have to create, create there.
If have to use enum, create new enum class app/Enums

## Development Rules
Follow Laravel best practices.
Use Eloquent relationships instead of raw SQL whenever possible.
Use Form Requests for validation.
Use PHP Enums for status fields.
Keep controllers thin; move business logic into services or repositories.
Write clean, reusable, and maintainable code with meaningful naming conventions.
Follow PSR-12 coding standards.

## Security Requirements
RBAC
Password hashing
CSRF protection
SQL injection prevention
XSS protection
Audit logging
Soft delete
Input validation

## Coding Standards
Laravel Form Request Validation
Resource Controllers
Service Layer where appropriate
Repository Pattern
Eloquent Relationships
Soft Deletes
Enum Classes
Policies for authorization
Database Transactions where needed