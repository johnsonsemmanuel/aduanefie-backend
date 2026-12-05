# Marketer field-workspace repair

Implementation follows MARKETER_ADMIN_WORKFLOW_PLAN.md. Existing catalogue, farmer, commission, payout and application records remain intact.

## Shipped in this batch

- Shared login uses explicit English/French portal translation keys, including Forgot password. Marketer recovery opens its dedicated page; Apply links to the actual programme form. MFA is still required and explained before sign-in.
- Approval issues a hashed, expiring, single-use password setup link instead of sending a reusable temporary password by SMS. Recovery uses the same flow. Delivery handoff/failure is visible in admin; resend is available. A successful reset retires all outstanding invitations. Resend does not invalidate a link already in transit. Password setup still enters MFA, without creating a password-only authenticated session. Expired/used links explain recovery.
- Overview, Farmers, Visits, Earnings and Account are shared between desktop and mobile navigation. The duplicate mobile tab row is hidden. KPI cards support a compact layout. Password settings moved to Account and require the current password; password fields are excluded from validation flash data.
- Farmers has attributed-record search and pagination, an owned detail page, field observations and persistent visit/follow-up history. Overview fetches only five farms. Field verification no longer marks every product verified. Vendor/store creation is transactional. Registration uses active supported catalogues and normalised regions; assigned territory and explicit zone assignment are enforced. A missing territory has a clear disabled-form state.
- Regional visit requests have their own records and decision history, separate from customer attendance/demand. Server-owned attribution, assigned region, duplicate prevention and repeat-submission handling are enforced. Admin-only review supports additional-information requests, approval, decline, scheduling, completion and cancellation. Scheduling requires a dated, active tour in the same region. Marketers can respond to requests for information; status history is visible in their workspace.
- Admin programme navigation groups Applications & accounts / Farmer attribution; Field operations; and Marketer earnings. Existing financial routes, guards and historical access remain. The unused standalone marketer login template is removed after its Apply/Recovery actions were moved into the actual shared login.
- The public application UI accurately lists Ghana only, matching the backend's current region support. The API rejects explicitly unsupported country values. Payout account-name matching remains distinct from contact-possession verification.

## Deployment

Migration `2026_12_03_000001_create_regional_visit_requests.php` adds four independent tables: regional_visit_requests, regional_visit_request_events, farmer_field_checks and marketer_invitations. It does not alter/delete existing operational tables. Railway's existing entrypoint migrates before serving requests. Do not run a production rollback that drops these tables after real requests/history have been recorded; use forward fixes.

New web routes remain behind MarketerAuthenticated or super-admin checks; activation/recovery routes preserve CAPTCHA/throttle, CSRF and MFA boundaries. Activation routes are denied on API/logistics hosts. Existing portal host/session rules are retained; the observed partners-to-admin browser redirect still needs infrastructure verification rather than weakening host restrictions.

The marketplace owner-preview gate is preserved. Whether marketer applications should be open before the marketplace relaunch was raised with the user; no broad public-access flag was changed.

## Validation and limits

Backend: 90 tests / 3294 assertions pass, including the final delivery-area and expired-submit refinements. Tests cover nonce ownership/idempotence, invalid transitions, region-specific scheduling, additional-information replies, cross-marketer farmer reads/writes, farm/product verification separation, invitation replay/expiry/delivery failures, MFA after activation, registration rollback and rendered marketer workspaces. Blade and route caches compile; changed PHP files lint.

Frontend: application-country change passed the optimized production build and existing 27 regressions.

Mobile visual checks use rendered local fixture data, not an authenticated production marketer account. Overview and Visits were inspected at 390px; real role sign-ins remain user-owned. No real application, visit request, farmer, notification, payout or password was submitted during this work. Live post-deploy login text is checked separately.

Still outside this repair batch: offline draft/sync, provider delivery webhooks, applicant-owned status tracking, a phone-only supplier activation path (farmer email is still required), and formal product/lot certification. These are not represented as implemented. Legacy admin POS/subscription/promotion/rental features were not deleted without evidence of usage and open records; this pass consolidates the marketer/field operations area.

Final login pass also replaces the unbound CAPTCHA refresh icon with a labelled security-code field and a throttled, no-store challenge refresh endpoint. Refresh preserves the email/password fields and never returns the code as plaintext. Partner text links use DM Sans; login links use the shared brown rather than the legacy teal. Shared stylesheet version is 8.

The legacy admin password-reset form also referenced an unregistered reload-captcha route and could fail while rendering. That unused script is removed, the form shares the design-system stylesheet, and password-reset email requests are throttled. No reset email was requested in production during verification.

Follow-up scheduling check: admin choices and server validation now share a dated-tour eligibility rule. Expired tours are excluded even when their status is stale; ongoing multi-day tours remain available through their end date. Missing selections return a validation message, with no request/history changes on failure. Regression coverage includes expired one-day and multi-day tours and an ongoing visit. Authenticated production role walkthrough remains pending sign-in.

Local authenticated fixture walkthrough (5 December): loopback-only temporary SQLite environment, synthetic admin/marketer identities, isolated sessions and no live data. Exercised farmer creation and detail, persisted field observations/follow-up, request submission, admin needs-information, marketer response, admin approval/scheduling and marketer-visible tour/history. Mobile at 390px has no horizontal overflow on inspected farmer/visit pages; Earnings and Account render. This session harness does not verify real password/CAPTCHA/MFA sign-in or provider delivery. Found and fixed Store farm_type accessor returning commercial for saved cooperatives; reproduced with failing onboarding regression, now passing. Missing optional district no longer adds an empty location separator. Public applications remain owner-preview only by user decision.

Dashboard structure follow-up: marketer pages now use a persistent desktop sidebar, white context/account header and a native modal navigation drawer below the desktop breakpoint. Sidebar panel, navigation, palette and dashboard KPI/header components are shared; the bottom bar and horizontal tab row are removed. Active sections expose only their related secondary destinations. Overview prioritises Add farmer / Request regional visit, linked summaries, assigned farmer records and field operations. Farmer registration cancellation returns to Farmers. Removed unused overview ledger/payout/order aggregate queries. Local synthetic-data browser checks cover desktop overview, 390px drawer navigation, native Escape/focus return, registration cancellation and no horizontal overflow. Sign-in and MFA guards are unchanged.
