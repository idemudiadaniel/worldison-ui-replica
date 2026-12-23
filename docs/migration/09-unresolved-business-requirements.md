# 09 - Unresolved Business Requirements

## Decision required

1. **Staff model**: role versus team/department with granular permissions.
2. **Staff privileges**: which certificates, payments, refunds, reports and user actions may staff see or approve.
3. **Role hierarchy**: can CEO/admin create or change each role, especially instructor and staff?
4. **Instructor approval**: what evidence and rejection/appeal workflow applies?
5. **Instructor earnings**: revenue split, discounts, taxes, holds and payout thresholds.
6. **Payout schedule**: manual or scheduled, and who may mark an external payout paid.
7. **Refund policy**: refund windows, Paystack workflow and enrollment cancellation effect.
8. **Certificate rules**: exact pass criteria, completion criteria, template authority and revocation authority.
9. **Assessment policy**: time limits, retries, randomization, review, manual grading and plagiarism/cheating controls.
10. **Password/security policy**: reset, email verification, MFA, lockout and session lifetime.
11. **CMS ownership**: who publishes academy, marketing and knowledge-centre content.
12. **Data retention**: test attempts, audit logs, payment evidence, uploads and deleted users.
13. **Privacy/consent**: public profile fields and student data export/deletion workflows.
14. **Payment providers**: Is Paystack the only provider or is a provider abstraction required immediately?
15. **Free course enrollment**: any approval or profile prerequisite?

## Marked proposed behavior

The `/staff` React interface and its visible labels are proposals only. It is not evidence that the PHP application supports staff, and no staff API or privileges have been invented.
