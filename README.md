# NACO Membership & Communication Platform

Mobile-first NACO membership platform. This branch establishes the Phase 1 foundation using Laravel 12, React/Inertia, MySQL, Redis, Sanctum and Reverb.

## Phase 1
National > State > LGA > Ward > Unit (A-F) > Member hierarchy; rank catalogue; appointment-based authority; activation; scoped member administration; correction, promotion and transfer request records; import tracking; audit trail.

Announcements, chat, digital IDs, attendance and duty rosters are later phases and are not included in this foundation.

## Setup
Requires PHP 8.3+, Composer, Node.js, MySQL and Redis. Copy .env.example to .env, configure services, then run composer install, php artisan key:generate, php artisan migrate --seed, npm install, npm run build and php artisan serve.

## Geography
Only the 36 states and FCT are seeded. LGA records require a reviewed, versioned official dataset. Ward names are deliberately not fabricated; import from an approved INEC/NACO source. Unit records A-F should be generated when each approved ward is imported.

## Security and governance
No public self-registration. OTPs are hashed, short-lived, attempt-limited and single-use. Activation responses must not disclose membership existence. Scope checks are server-side. Promotions and inter-state transfers require an authorised independent approver. Suspension must revoke API tokens and invalidate web sessions. Enable and enforce MFA for privileged accounts before production access.

Apply a documented lawful basis, privacy notice, retention schedule, data-subject request process, processor agreements and breach-response procedure under the Nigeria Data Protection Act 2023. This codebase is not a legal compliance certification.

## Testing
Run php artisan test in a configured environment. Required feature coverage includes activation, OTP abuse, cross-area access, URL tampering, approval separation, transfers, suspension and import validation. Tests have not yet been executed in this remote bootstrap.
