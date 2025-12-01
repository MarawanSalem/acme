# Acme - Team Skills Tracker

A comprehensive Filament v3 module for managing team skills, built with Laravel 12. This project demonstrates modern Filament features, clean code practices, and thoughtful component design.

## 🎯 Overview

The Team Skills Tracker allows organizations to manage skills across their team with rich metadata, attachments, tags, and comprehensive tracking capabilities.

## ✨ Features

### 📋 CRUD Functionality
- **Complete Skill Management** with fields:
  - Name (unique, required)
  - Category (Technical, Soft Skills, Management, Design, Communication)
  - Proficiency Level (1-5 scale for technical skills)
  - Active/Inactive status
  - Markdown description
  - Multiple file attachments
  - Repeatable tags
  - Additional notes with character counter

### 🧭 Navigation & Organization
- **Team Management Cluster** grouping all skill-related pages
- **Navigation badges** showing active skill counts
- **Intuitive hierarchy** for easy access

### 📊 Data Table Features
- **Advanced search** across name and category
- **Custom filters**:
  - Category (multi-select)
  - Minimum proficiency level
  - Active/inactive status toggle
- **Custom actions**:
  - Archive (deactivates and timestamps)
  - Toggle active/inactive status
- **Bulk actions**:
  - Mass activate/deactivate
  - Bulk delete
- **Table grouping** by category or proficiency level
- **Visual proficiency indicators** with star ratings
- **Responsive design** with badge colors

### 📝 Multi-Step Form Wizard
- **Step 1 - Basic Information**:
  - Skill name and category selection
  - Conditional proficiency level (only for Technical skills)
  - Active status toggle
- **Step 2 - Description & Content**:
  - Rich markdown editor for descriptions
  - Notes field with Alpine.js character counter (1000 chars max)
- **Step 3 - Tags & Attachments**:
  - Repeatable tag fields
  - Multi-file upload with preview
  - Support for PDF, images, and documents (5MB max each)

### 📇 Infolist (View Page)
- **Sectioned layout** with collapsible sections:
  - Basic information with badges and icons
  - Markdown-rendered description
  - Tag display in badge format
  - Attachment previews with download links
  - Additional notes section
- **Professional typography** and spacing
- **Responsive grid layout**

### 🔔 Notifications
- **Standard notifications** for immediate feedback:
  - Success messages after create/update/delete
  - Error handling for failed operations
- **Database notifications** persisted in notification center:
  - Skill creation confirmations
  - Update notifications
  - API sync results
- **30-second polling** for real-time updates

### 📈 Widgets
1. **Skill Stats Overview** (4 stat cards):
   - Total skills with trending chart
   - Active skills percentage
   - Average proficiency level
   - Technical skills count

2. **Category Distribution Chart**:
   - Doughnut chart showing skills by category
   - Color-coded segments

3. **Proficiency Distribution Chart**:
   - Bar chart displaying skill levels
   - Visual proficiency breakdown

### 🔒 Authorization (Policy)
- **SkillPolicy** with thoughtful business rules:
  - All authenticated users can view and create
  - Only inactive skills can be deleted
  - Only archived skills can be force-deleted
  - Archive action limited to active, non-archived skills

### 🌐 External API Integration
- **PublicAPIService** fetching from `https://api.publicapis.org/entries`
- **Category enrichment** discovering new skill categories
- **Command interface**: `php artisan skills:sync-categories`
- **Filament action** in List page for easy access
- **Error handling** with logging and user feedback
- **Caching** to reduce API calls

### 🔌 REST API
- **Laravel Sanctum** for API authentication
- **RESTful endpoints** for external integrations
- **JSON responses** with proper status codes
- **Postman collection** included for testing
- **Endpoints**:
  - `GET /api/skills` - List skills with filters and pagination
  - `GET /api/skills/{id}` - Get single skill
  - `POST /api/skills` - Create new skill
  - `PUT/PATCH /api/skills/{id}` - Update skill
  - `DELETE /api/skills/{id}` - Delete skill (inactive only)
  - `POST /api/skills/{id}/archive` - Archive skill
  - `GET /api/skills/statistics` - Get aggregated stats
- **Query parameters**:
  - `category` - Filter by category
  - `is_active` - Filter by active status
  - `min_proficiency` - Minimum proficiency level
  - `search` - Search in name and description
  - `sort_by` - Sort field (name, created_at, proficiency_level)
  - `sort_order` - Sort direction (asc/desc)
  - `per_page` - Pagination size

### 🧪 Tests (37 PEST tests)
- **Validation Tests** (10 tests):
  - Required fields enforcement
  - Uniqueness constraints
  - JSON array storage
  - Default values

- **Business Logic Tests** (9 tests):
  - Archive functionality
  - Scope filters (active, inactive, category, proficiency)
  - Attribute accessors
  - Model methods

- **Policy Tests** (10 tests):
  - Authorization rules
  - Delete restrictions
  - Archive permissions
  - Force delete conditions

- **API Service Tests** (6 tests):
  - HTTP responses
  - Cache behavior
  - Error handling
  - Data extraction

- **All tests passing** ✅

## 🛠 Installation

### Prerequisites
- PHP 8.2+
- Composer
- SQLite/MySQL/PostgreSQL
- Node.js & NPM (for assets)

### Setup Steps

1. **Clone the repository**
```bash
git clone <repository-url> acme
cd acme
```

2. **Install dependencies**
```bash
composer install
npm install && npm run build
```

3. **Environment configuration**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Database setup**
```bash
# Configure your database in .env
php artisan migrate
php artisan db:seed
```

5. **Create admin user**
```bash
php artisan make:filament-user
```

6. **Run the application**
```bash
php artisan serve
```

7. **Access Filament**
- Navigate to: `http://localhost:8000/admin`
- Login with the credentials you created

8. **API Setup (Optional)**
```bash
# Already installed - Sanctum for API authentication
# Import Postman collection: Acme_Skills_API.postman_collection.json
# Set base_url environment variable to: http://localhost:8000/api
```

## 🚀 Usage

### Managing Skills

1. **Create a Skill**:
   - Navigate to Team Management > Skills
   - Click "New Skill"
   - Follow the 3-step wizard
   - Upload attachments and add tags
   - Submit to create

2. **Filter and Search**:
   - Use the search bar for quick lookups
   - Apply filters for category, proficiency, or status
   - Group by category or proficiency level

3. **Archive Skills**:
   - Click the archive icon on any active skill
   - Archived skills are marked inactive and timestamped
   - View archive status in the skill details

4. **Sync Categories**:
   - Click "Fetch New Categories" in the skills list
   - System fetches categories from Public APIs
   - New categories are added to the available options

### Running Tests

```bash
# Run all tests
php artisan test --no-coverage

# Run specific test suite
php artisan test --filter SkillValidationTest --no-coverage

# Run with verbose output
php artisan test --no-coverage -v
```

### Testing the API

1. **Import Postman Collection**:
   - Open Postman
   - Import `Acme_Skills_API.postman_collection.json`
   - Set environment variable `base_url` to `http://localhost:8000/api`

2. **Test Endpoints**:
   - Start with "Get All Skills" to see existing data
   - Try "Create Skill" with the example payload
   - Test filters: category, active status, proficiency
   - Check "Get Skills Statistics" for aggregated data

3. **Authentication (if needed)**:
   - Generate API token via Laravel Sanctum
   - Add `Authorization: Bearer {token}` header

### Artisan Commands

```bash
# Sync skill categories from public API
php artisan skills:sync-categories

# Seed demo data
php artisan db:seed

# Fresh migration with seed
php artisan migrate:fresh --seed
```

## 📁 Project Structure

```
app/
├── Filament/
│   ├── Clusters/
│   │   └── TeamManagement.php        # Cluster configuration
│   └── Resources/
│       ├── SkillResource.php          # Main resource
│       └── SkillResource/
│           ├── Pages/
│           │   ├── ListSkills.php     # List page with tabs
│           │   ├── CreateSkill.php    # Create page
│           │   ├── EditSkill.php      # Edit page
│           │   └── ViewSkill.php      # View page
│           └── Widgets/
│               ├── SkillStatsWidget.php         # Stats overview
│               ├── SkillCategoryChart.php       # Category chart
│               └── ProficiencyDistributionChart.php  # Proficiency chart
├── Http/
│   └── Controllers/
│       └── Api/
│           └── SkillController.php     # REST API controller
├── Models/
│   └── Skill.php                      # Skill model with scopes
├── Policies/
│   └── SkillPolicy.php                # Authorization logic
├── Services/
│   └── PublicApiService.php           # API integration
└── Console/Commands/
    └── SyncSkillCategories.php        # Sync command

database/
├── factories/
│   └── SkillFactory.php               # Skill factory
├── migrations/
│   └── *_create_skills_table.php      # Skills table
└── seeders/
    └── DatabaseSeeder.php             # Data seeder

tests/
├── Feature/
│   ├── SkillBusinessLogicTest.php     # Business logic tests
│   ├── SkillPolicyTest.php            # Policy tests
│   └── SkillValidationTest.php        # Validation tests
└── Unit/
    └── PublicApiServiceTest.php       # API service tests

routes/
├── web.php                            # Web routes
└── api.php                            # API routes

Acme_Skills_API.postman_collection.json # Postman API collection
```

## 🎨 Code Quality

- **Meaningful naming** for methods and variables
- **Clear separation of concerns** between models, policies, and services
- **Inline documentation** for complex logic
- **No unnecessary complexity** - YAGNI principle
- **Policy-based authorization** for fine-grained control
- **Service layer** for external integrations
- **Scoped queries** for reusable filters
- **Factory patterns** for testing

## 🗄️ Database Schema

### Skills Table (`skills`)

| Column | Type | Attributes | Description |
|--------|------|------------|-------------|
| `id` | BIGINT UNSIGNED | PRIMARY KEY, AUTO_INCREMENT | Unique identifier |
| `name` | VARCHAR(255) | UNIQUE, NOT NULL | Skill name |
| `category` | VARCHAR(255) | NOT NULL | Category (Technical, Soft Skills, Management, Design, Communication) |
| `proficiency_level` | TINYINT UNSIGNED | NULLABLE | Proficiency level 1-5 (only for Technical skills) |
| `is_active` | BOOLEAN | DEFAULT TRUE | Active status |
| `description` | TEXT | NULLABLE | Markdown description |
| `attachments` | JSON | NULLABLE | Array of file paths |
| `tags` | JSON | NULLABLE | Array of tag objects |
| `notes` | TEXT | NULLABLE | Additional notes |
| `archived_at` | TIMESTAMP | NULLABLE | Timestamp when skill was archived |
| `created_at` | TIMESTAMP | NULLABLE | Record creation timestamp |
| `updated_at` | TIMESTAMP | NULLABLE | Record last update timestamp |

**Indexes:**
- Primary key on `id`
- Unique index on `name`
- Index on `category` for filtering
- Index on `is_active` for status queries
- Index on `proficiency_level` for sorting

**JSON Structure Examples:**

```json
// attachments
[
  "skills/document.pdf",
  "skills/image.png"
]

// tags
[
  {"tag": "PHP"},
  {"tag": "Backend"},
  {"tag": "Web Development"}
]
```

### Additional Tables

**`users`** - Filament admin users
- Standard Laravel authentication table
- Used for Filament panel access

**`cache`** - Laravel cache storage
- Stores API response cache
- Stores application cache data

**`jobs`** - Laravel queue jobs
- Background job processing
- Queue table for async operations

**`notifications`** - Database notifications
- Stores persistent notifications
- Linked to users via `notifiable_id`

**`personal_access_tokens`** - Laravel Sanctum tokens
- API authentication tokens
- Token abilities and expiration

**`activity_log`** - Spatie Activity Log (if tracking changes)
- Audit trail for skill modifications
- Tracks create, update, delete operations

## 🧩 Technical Highlights

### Filament v3 Features Demonstrated
- ✅ Clusters for navigation organization
- ✅ Navigation badges with dynamic counts
- ✅ Multi-step wizard forms
- ✅ Conditional field visibility
- ✅ Alpine.js integration for character counter
- ✅ Markdown editor
- ✅ File uploads with previews
- ✅ Repeater fields
- ✅ Custom table actions
- ✅ Bulk actions
- ✅ Table grouping
- ✅ Advanced filters
- ✅ Infolists with custom layout
- ✅ Database notifications
- ✅ Stats widgets
- ✅ Chart widgets
- ✅ Tabs in list pages

### Laravel Best Practices
- ✅ Model scopes for reusable queries
- ✅ Accessors for computed attributes
- ✅ Policy-based authorization
- ✅ Service layer for external APIs
- ✅ Artisan commands
- ✅ Factories and seeders
- ✅ PEST testing with RefreshDatabase
- ✅ JSON casting for arrays
- ✅ Timestamps and soft deletes support

## 📝 API Integration Details

The system integrates with `https://api.publicapis.org/entries` to discover new skill categories:

1. **Fetch categories** from the public API
2. **Compare** with existing skill categories in the database
3. **Cache discovered categories** for 7 days
4. **Log discoveries** for audit trail
5. **Notify users** of sync results

This demonstrates:
- HTTP client usage with error handling
- Cache management
- Service layer architecture
- User feedback through notifications

## 🧪 Testing Strategy

Tests cover:
1. **Data validation** - ensuring data integrity
2. **Business logic** - verifying model behavior
3. **Authorization** - confirming policy rules
4. **External services** - mocking API calls

All tests use:
- PEST syntax for readability
- `RefreshDatabase` trait for isolation
- Factories for test data
- Mocking for external dependencies

## 🏗️ Architecture Decisions

### Why Filament v3?
- **Rapid Development**: Filament provides a comprehensive admin panel out of the box, eliminating weeks of custom UI development
- **Laravel Integration**: Native Laravel integration means no learning curve for Laravel developers
- **Rich Component Library**: Built-in widgets, charts, forms, and tables reduce custom code
- **Active Community**: Well-maintained with excellent documentation and community support

### Why Cluster Organization?
- **Scalability**: As the application grows, related resources stay grouped logically
- **Navigation Clarity**: Team Management cluster can house Skills, Certifications, Training, etc.
- **Separation of Concerns**: Different business domains remain isolated
- **Badge Indicators**: Navigation badges provide at-a-glance metrics

### Why Multi-Step Wizard?
- **User Experience**: Breaking the form into logical steps reduces cognitive load
- **Conditional Logic**: Step-based forms allow showing/hiding fields based on previous steps
- **Validation Per Step**: Users get immediate feedback without completing entire form
- **Progress Indication**: Users see where they are in the process

### Why Policy-Based Authorization?
- **Centralized Logic**: All authorization rules live in one place (SkillPolicy)
- **Testability**: Policies are easy to unit test in isolation
- **Reusability**: Same policy works for Filament UI, API endpoints, and Artisan commands
- **Business Rules**: Complex rules (e.g., "only delete inactive skills") are explicit and maintainable

### Why Service Layer for API?
- **Single Responsibility**: PublicApiService handles all external API communication
- **Testability**: Easy to mock in tests without hitting real API
- **Caching Strategy**: Centralized cache management reduces API calls
- **Error Handling**: Consistent error handling and logging in one place
- **Maintainability**: If API changes, only update the service

### Why JSON for Tags and Attachments?
- **Flexibility**: No need for pivot tables for simple array data
- **Performance**: Single query retrieves all related data
- **Simplicity**: Laravel's JSON casting makes it feel like native arrays
- **Schema Evolution**: Easy to add metadata without migrations
- **Trade-off**: Acceptable for this use case; would use relations for complex querying

### Why Separate API Controller?
- **API Versioning**: Easy to version APIs (/api/v1, /api/v2) in the future
- **Different Response Format**: API needs JSON, Filament needs Livewire responses
- **Rate Limiting**: Can apply different rate limits to API vs admin panel
- **Documentation**: API routes are explicit and easy to document (Postman)
- **Authentication**: Different auth strategy (Sanctum tokens vs session)

### Why PEST Over PHPUnit?
- **Readability**: Test intent is clearer with PEST's expressive syntax
- **Less Boilerplate**: No need for class declarations and setUp methods
- **Modern Approach**: Aligns with Laravel's modern development philosophy
- **Better DX**: Easier to write and maintain tests

## 🎯 Future Enhancementse With More Time

### 1. **Enhanced API Authentication & Rate Limiting**
**Current State**: Basic Sanctum setup without token management UI

**Improvements**:
- Token management interface in Filament (create, revoke, set expiration)
- API token abilities/permissions (read-only vs full access)
- Per-route rate limiting with Redis
- API request logging and analytics dashboard

**Why**: Production APIs need robust auth management and protection from abuse

---

### 2. **Comprehensive API Documentation**
**Current State**: Postman collection only

**Improvements**:
- OpenAPI/Swagger specification auto-generated from routes
- Interactive API documentation (Swagger UI or Scalar)
- API versioning strategy (/api/v1)
- Request/response examples with validation rules
- SDK generation for common languages

**Why**: Good API docs reduce support burden and improve developer experience

---

### 3. **Advanced Skill Relationships**
**Current State**: Skills exist independently

**Improvements**:
- **User-Skill Pivot**: Assign skills to team members with proficiency levels
- **Skill Dependencies**: Prerequisites (e.g., "Advanced Laravel" requires "PHP")
- **Skill Groups/Paths**: Career paths or learning tracks
- **Skill Endorsements**: Peer validation of skill claims
- **Historical Tracking**: Proficiency level changes over time

**Why**: Makes the system truly useful for team management and growth tracking

---

### 4. **Enhanced File Management**
**Current State**: Simple file attachments in JSON array

**Improvements**:
- Dedicated `attachments` table with metadata (size, type, uploader, description)
- File preview in modal (PDF viewer, image lightbox)
- Virus scanning on upload
- Cloud storage integration (S3, Cloudinary)
- Automatic image optimization and thumbnail generation
- Version history for attachments

**Why**: Professional file management prevents storage issues and improves UX

---

### 5. **Real-Time Collaboration Features**
**Current State**: 30-second polling for notifications

**Improvements**:
- WebSocket integration (Laravel Reverb or Pusher)
- Real-time skill updates across all connected users
- "User is editing" indicators
- Collaborative editing with conflict resolution
- Live notification toasts without polling

**Why**: Modern apps feel snappy and responsive with real-time updates

---

### 6. **Analytics & Reporting**
**Current State**: Basic widget stats

**Improvements**:
- **Skill Gap Analysis**: Compare team skills vs required skills for projects
- **Trend Analysis**: Skills gaining/losing popularity over time
- **Team Composition**: Visualize team strengths and weaknesses
- **Export Reports**: PDF/Excel exports with charts
- **Custom Dashboards**: Role-based dashboard views
- **Scheduled Reports**: Email weekly/monthly skill summaries

**Why**: Data-driven decisions require comprehensive analytics

---

### 7. **Advanced Search & Filtering**
**Current State**: Basic search on name/description

**Improvements**:
- **Full-Text Search**: Laravel Scout with Meilisearch/Algolia
- **Tag-Based Search**: Find skills by multiple tags
- **Fuzzy Matching**: Handle typos in search
- **Search Suggestions**: Autocomplete with highlighting
- **Saved Filters**: Users can save common filter combinations
- **Advanced Query Builder**: Complex AND/OR filter logic

**Why**: As data grows, powerful search becomes essential

---

### 8. **Audit Trail & Activity Log**
**Current State**: Spatie Activity Log installed but not fully utilized

**Improvements**:
- Complete audit trail for all skill changes
- "History" tab showing all modifications with diffs
- Restore previous versions (soft delete history)
- User attribution for all changes
- Export audit logs for compliance
- Activity timeline view in Filament

**Why**: Compliance, debugging, and accountability require comprehensive logging

---

### 9. **Performance Optimizations**
**Current State**: Works well for small datasets

**Improvements**:
- **Database Indexing**: Additional composite indexes for common queries
- **Eager Loading**: Prevent N+1 queries in API responses
- **Response Caching**: Cache expensive queries (stats, charts)
- **Pagination Optimization**: Cursor-based pagination for large datasets
- **CDN Integration**: Serve static assets via CDN
- **Query Optimization**: Analyze slow queries with Telescope

**Why**: Performance degrades without optimization as data scales

---

### 10. **Testing Expansion**
**Current State**: 37 tests covering core functionality

**Improvements**:
- **Feature Tests for API**: Test all API endpoints with various scenarios
- **Browser Tests**: Dusk tests for critical Filament workflows
- **Integration Tests**: Test PublicApiService with real API (staging)
- **Load Testing**: Ensure API handles concurrent requests
- **Mutation Testing**: Verify test quality with Infection PHP
- **CI/CD Pipeline**: GitHub Actions with automated test runs

**Why**: Confidence in refactoring requires comprehensive test coverage

---

### 11. **Internationalization (i18n)**
**Current State**: English only

**Improvements**:
- Laravel localization for all UI text
- Multi-language skill names and descriptions
- User language preference
- RTL language support
- Translation management interface

**Why**: Global teams need multi-language support

---

### 12. **Mobile Responsiveness & PWA**
**Current State**: Desktop-focused Filament UI

**Improvements**:
- Mobile-optimized Filament views
- Progressive Web App (PWA) capabilities
- Offline support for viewing skills
- Native mobile app feel
- Touch-friendly interactions

**Why**: Team members access data from various devices

## 📄 License

This project is open-sourced software licensed under the MIT license.

## 👨‍💻 Development

Built with:
- **Laravel 12** - PHP framework
- **Filament v3** - Admin panel builder
- **PEST** - Testing framework
- **Alpine.js** - JavaScript framework
- **Tailwind CSS** - Utility-first CSS
- **Livewire** - Dynamic interfaces

---

