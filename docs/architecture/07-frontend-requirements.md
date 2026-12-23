# 07 - Frontend Requirements

## Visual requirements

Preserve the existing green accent, dark navy surfaces, Inter/Plus Jakarta Sans typography, card/radius system and responsive grid in `src/styles.css`.

Use shared primitives rather than CSS or component duplication. Every route must have loading, empty, error and permission states.

## Public website

Implemented:

- home
- about
- services and detail
- industries and detail
- locations and detail
- projects
- knowledge centre/article detail
- contact
- Academy catalogue/detail
- certificate verification
- legal pages
- request-service screen

Missing or incomplete:

- CMS-backed article publishing
- public search
- site-wide breadcrumb standard
- newsletter subscription implementation and management
- complete request tracking with reference and status
- accessible megamenu/mobile navigation QA
- social meta and structured SEO data for dynamic course/article pages

## Student portal

Required screens:

- dashboard
- course catalogue
- enrolled courses
- course learning path
- lesson player
- attachments/resources
- progress summary
- assessment landing/list
- assessment player
- assessment result/review
- certificates
- certificate detail/download
- profile
- account/security
- notifications
- payment history
- support/tickets

The mock student interface in `src/components/portal/student.tsx` is a visual reference only.

## Instructor portal

Required screens:

- dashboard
- course list/create/edit
- curriculum builder
- lesson editor
- media upload
- assessment authoring
- student roster
- student progress detail
- submission review/grading
- earnings
- payout history
- announcements
- profile

## Staff portal

Staff is missing at the backend and frontend. Required screens should be based on assigned permissions rather than a fixed role:

- assigned work queue
- service request management
- user support
- enrolment operations
- payment proof review
- certificate request queue
- reporting scope

## Admin dashboard

Required screens:

- overview and KPI widgets
- user management
- role/permission management
- course moderation
- categories
- instructor approval
- price approval
- payment management
- payout management
- certificate management
- content/CMS
- reports
- configuration
- audit log
- system health

## Course management

Required reusable components:

- course editor
- category/slug fields
- price/type switch
- publication workflow
- thumbnail uploader
- module/curriculum builder
- lesson editor
- ordering drag/drop with keyboard alternative
- status badges
- student filter
- bulk actions

## Lesson player

Required components:

- lesson sidebar/module tree
- video/text/mixed player
- previous/next lesson
- progress indicator
- resource downloads
- completion control
- assessment entry
- resume position
- attachment viewer
- offline/loading/error states

## Assessments

Required screens/components:

- assessment instruction screen
- question navigator
- timer
- answer controls
- flag for review
- submission confirmation
- result summary
- answer review
- attempts history
- instructor grading
- written/practical submission upload

## Payments and enrollment

Required:

- course checkout
- payment method selection
- manual proof upload
- pending/failed/success states
- receipt
- transaction history
- refund/status timeline
- enrollment detail
- cancellation/reactivation with policy

## Blog and content management

Required CMS screens:

- content list/filter
- create/edit
- categories/tags
- status scheduling
- SEO metadata
- featured image
- preview
- revisions
- publish/archive

## Reports and analytics

Required widgets:

- revenue
- enrollments
- completion
- active users
- instructor performance
- course popularity
- assessment pass/fail
- certificate issuance
- payment failures
- service requests
- date/category/instructor filters
- export

## Tables and navigation requirements

All management tables need:

- pagination
- search
- sorting
- filters
- status chips
- row actions
- bulk actions
- empty/loading/error states
- responsive cards or horizontal scrolling
- export where justified

Sidebars must be role-aware and permission-aware, not role-name-only.
