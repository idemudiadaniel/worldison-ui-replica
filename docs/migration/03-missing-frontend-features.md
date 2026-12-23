# 03 - Missing Frontend Features

## Student portal

The following UI exists as a mock or partial interface:

- Course detail and enrollment state should move from the public course route into the student workspace.
- Live lesson resume and attachments should replace the static syllabus player.
- Assessment start, timer, answer persistence and attempt history are not operational.
- Certificate request status and downloadable verified PDFs are mock-only.
- Payment checkout, manual proof upload and reconciliation status are missing.
- Profile update is mock-only; password/session management is missing.
- Consistent loading, empty and server-error states must wrap all live modules.

## Instructor portal

- Course editor and curriculum remain mock-only.
- Lesson CRUD, attachment upload, publish/archive and drag ordering require API-backed dialogs/forms.
- Assessment authoring, question banks and pass rules are missing.
- Student roster requires filtering, pagination and course selection.
- Submission grading needs a real submission/attempt contract, including written/practical types.
- Earnings needs ledger entries and payout history.
- Instructor profile/settings need live user/profile contracts.

## Admin portal

- Users need create/edit/deactivate and role assignment operations.
- CEO-only role changes must be distinguished from ordinary admin permissions.
- Categories and CMS need CRUD, publish and media workflows.
- Course moderation and price approval need approval/rejection reasons.
- Payment review needs evidence, gateway state and reconciliation actions.
- Certificate approval needs template selection, issuance and revoke actions.
- Reports need filters, exports and background export download states.
- Audit logs need actor, target, event and timestamp views.

## Staff portal

This is intentionally proposed only. Required business decisions include:

- Is staff a role or a set of assignable teams?
- Which modules can staff access?
- What actions are read-only versus editable/approachable/approvable?
- Can staff export reports or personal data?
- What approval is required for certificate or payment actions?
- Is support/case assignment managed inside the LMS?

## Shared frontend requirements

- Replace static mock arrays with `TanStack Query` and service functions.
- Add route-level and action-level loading/error states.
- Standardize pagination, filtering and search query parameters.
- Add disabled, optimistic and server-confirmed mutation states.
- Ensure dialogs, tables and forms meet keyboard and mobile requirements.
