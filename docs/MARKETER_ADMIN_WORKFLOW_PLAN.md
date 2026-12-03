# Remote marketer and admin workflow review

Reviewed 3 December 2026. Planning deliverable; no operational UI, permissions, records, credentials or notification settings changed.

## Evidence and limits

Backend source: `6806f769`, verified equal to `backend/main`. Frontend source: `17bed4c`.

Live marketer login rendered through the browser; opening the partners host landed on the admin host marketer login. The source still configures separate partner sessions: investigate the edge/canonical-host configuration rather than weakening portal guards. Live admin login also rendered. Both show untranslated `messages.*` labels. Marketer login has no visible application entry. Authenticated role walkthrough is pending the user's sign-in; no marketer/admin password was supplied or inferred from the customer account. Do not describe authenticated dashboards as visually verified.

Focused existing tests: `MarketerApplicationFlowTest`, `BatchBFarmerAcquisitionAndIsolationTest`, `RegionalTourGateTest`, `MarketerP0Test`: **20 tests, 90 assertions pass**. These do not test a marketer-created visit request because that workflow does not yet exist. Terminal HTTP requests returned 403 while browser pages loaded, so terminal responses alone do not establish a broken portal route.

## Existing capability and concrete gaps

| Area | What exists | Gap / implication |
| --- | --- | --- |
| Marketer application | Public application; account-holder resolution; admin approval; regional attribution | Frontend offers countries but backend region validation is Ghana-only. Payout resolution gates entry and is not phone possession verification. No applicant-owned status tracker. |
| Sign in / recovery | Shared `auth.login`; CAPTCHA; signed recovery links; mandatory MFA path and role/session checks | Shared login omits the application link present in the unused `marketer.login` view. Untranslated live labels. Login and first-use MFA need one clear explanation. |
| Approval / activation | Admin creates account and sends temporary password over SMS | Delivery exception is swallowed in the approval path. Replace with tracked invitation delivery/resend, secure activation and clear recovery. Do not deliver reusable plaintext passwords. |
| Farmer onboarding | Creates pending vendor/store, stamps attribution and admin approval dependency | Long single form; mandatory farmer email; exposes zone and backend module as "Marketplace Category". All active zones/modules loaded. Region suffixes differ from marketer application values. No draft/resume or explicit consent capture in this form. |
| Farmer records | All attributed farms displayed on overview with sales/commission and inline verification | No separate paginated searchable farmer list/detail route. General edit/follow-up/task history absent. All farms fetched into overview, which will grow poorly. |
| Farmer activation | Assisted registration creates a random vendor password and pending account | Registration action does not deliver an invitation. Trace and test the separate approval/activation path before promising the farmer can sign in. Vendor + store creation should be atomic and retry-safe. |
| Field verification | Farm notes, cultivation status and next harvest date; backyard queue | Store verification also sets every related item `marketer_verified=true`. A farm visit is not evidence that every product/lot is verified. Separate the two meanings. |
| Tours | Scoped schedules; farmer attendance/status updates; CSV call sheet; admin schedules tours and sees regional demand | No marketer request-create route, request form, request status or admin decision loop. Customer tour interest is a different workflow with customer ownership requirements. |
| Earnings | Commission ledger, payout history/request, admin approval controls | Several separate navigation entries plus repeated overview tables. Preserve ledger and approval controls while consolidating UI. |
| Navigation | Top tabs plus five mobile entries | Mobile "Farms" opens only backyard applications; "Register" is a top-level destination, while no full farmer workspace exists. Password update sits in overview. |
| Admin | Module-dependent sidebars; separate marketer, application, commission, payout, tour and backyard queues | Operational tasks are split by legacy module menus. Presence in source does not prove a feature is unused; verify flags, records, usage and ownership before hiding it. |

Sources: `routes/marketer.php`, `MarketerPortalController`, `MarketerAuthController`, `MarketerAccessService`, API/Admin `MarketerApplicationController`, API/Admin `RegionalTourController`, `resources/views/marketer/*`, shared `auth.login`, admin sidebar partials, frontend `pages/become-a-marketer/index.js` and `pages/regional-tours/index.js`.

## Intended marketer experience

Use **Remote marketer** consistently. Navigation: **Overview / Farmers / Visits / Earnings / Account**. Use the same five destinations in desktop navigation and the mobile bottom bar; avoid a second competing tab row on mobile. Keep original olive #8B9F69, readable dark button text and DM Sans through shared components. Controls need 44px targets, visible labels, accessible errors and clear save states.

### Apply and activate

1. A public programme page explains responsibilities, supported territories and commission rules with Sign in / Apply actions.
2. A short application captures identity/contact, territory and relevant experience. Country choices must match server-supported application/payout rules. For the first repair batch, accurately label Ghana-only support rather than accepting apparently international applications that fail later.
3. Contact possession and payout-account matching are separate verification states. Reuse provider resolution as account matching, not proof of phone ownership. Consider deferring payout setup until approval so provider outages do not block legitimate applications; any change needs matching server validation and review rules.
4. Show an applicant-owned status: submitted, under review, more information needed, approved or declined. Protect status access; no public email/phone lookup.
5. Admin approves with territory assignment. Send a short-lived, single-use activation invitation with delivery status/resend. Activation leads through password setup and existing MFA requirements. Do not reduce MFA, CAPTCHA, host separation or role checks to simplify the flow.

### Overview

Show work requiring attention: incomplete farmer records, farmers needing field verification, upcoming visits and eligible earnings. Two primary actions: **Add farmer** and **Request regional visit**. Keep a small upcoming-work list; place full farms, referral/QR tools, commission ledger and payouts in their workspaces. Move password/security settings to Account. Counts and amounts must link to the exact filtered records they summarise.

### Farmers

One searchable, paginated workspace with filters for territory, status, farm/business type and crop. Combine attributed farms and backyard intake visually while preserving their source records and distinct approval rules. Suggested task filters: Draft / Needs information / Ready for visit / Field checked / Awaiting approval / Active. These are proposed workflow states, not existing database values.

Farmer detail: contact/consent, farm profile, production and harvest outlook, visit history, onboarding status and follow-up tasks. Add Farmer is a three-step flow: farmer/contact → farm/location → crops and review. Derive technical zone/catalogue assignments where possible; expose supported choices in agricultural language. Establish authorised territory and cross-territory referral rules server-side. Normalize region IDs/names and avoid requiring an email when a supported phone-based activation path is available; implement that path before relaxing validation.

Capture crop, expected harvest window, quantity with unit, farm/collection location, irrigation/storage/access information when relevant. Distinguish estimates from confirmed inventory. Record visit date, observations, evidence, reviewer and follow-up. A marketer field check is distinct from admin account approval, stock verification, food-safety certification and export compliance. Do not grant marketers unrestricted price, stock, bank or ownership changes.

### Visits and regional tour requests

One Visits workspace with **Requests / Scheduled / Completed** views and a Request regional visit action. Keep the request separate from customer tour attendance; reusing customer registrations would miscount demand and incorrectly require customer `user_id`.

Suggested request data: authenticated marketer ID, assigned region, district/community, purpose (onboarding/verification/training/aggregation), estimated participating farmers, principal crops/harvest window, preferred date range, proposed meeting point, logistics/access notes and optional links to existing assigned farmer records. Avoid requiring a new spreadsheet of farmer personal details. Allow drafts and prevent accidental duplicate submission.

Suggested lifecycle: **Submitted → Under review → Needs information / Approved / Declined → Scheduled → Completed**, with cancellation/reason handling. Approval is not a confirmed visit date. Admin schedules an approved request into a tour/field visit, assigns staff and records confirmed dates. Keep request history, decision reason and linkage to the scheduled tour. Marketers see only their own/authorised territory records; test reads, writes, counts and CSV exports. Configure notifications for material decisions, rather than sending on every edit.

On visit day: lightweight list, call/navigation actions, check-in, observation and follow-up. Attendance alone must not set a farmer onboarded or product verified. Show partial progress honestly.

### Earnings and account

Earnings contains Summary / Commissions / Payouts; Request payout appears only when eligible, with the reason otherwise shown. Retain server-side amount calculation, verified payout destination policy, password confirmation and admin-only approval/payment recording. Account contains contact, territory, language, security and support; reassignment remains an admin action. Referral link/QR belongs under Farmers as an optional tool, not a large permanent overview panel.

## Admin consolidation

Use a role-aware shared navigation manifest with these work areas:

| Work area | Contents |
| --- | --- |
| Overview | Action queues and operational exceptions |
| Farmers & partners | Marketer applications/accounts, farmer intake, supplier profiles, backyard queue as a filter/subview |
| Marketplace | Three customer markets, catalogue/category management, listings, availability |
| Orders & logistics | Orders, fulfilment and freight operations |
| Field operations | Regional visit requests, scheduled tours, attendance and follow-up |
| Finance | Commission ledger, payout approvals, settlements and refunds |
| Reports | Relevant operational/financial reports |
| Settings | Permissions, territories, programme rules, integrations, content and feature controls |

Keep per-role permissions on routes/controllers; hiding a link is not authorisation. Preserve super-admin-only payout/approval restrictions unless a separately reviewed delegated role is introduced. Group order statuses as filters inside Orders rather than independent permanent navigation destinations. Put marketer applications and active marketers in a single workspace with views, not unrelated sidebars.

### Cleanup disposition

- **Merge navigation:** farmer/backyard queues, commissions/payouts, marketer applications/active accounts, tour demand/scheduling. Preserve existing records and audit trails.
- **Move out of Overview:** full farmer table, full ledgers, password form, large QR/share panel.
- **Candidate dead UI:** `resources/views/marketer/login.blade.php` is not used by the current login controller. Search indirect references before removing it; transfer needed Apply/Recovery links into the actual shared login first.
- **Inspect before hiding:** POS, promotions/coupons, subscriptions, legacy web/mobile landing editors, rental/ride tooling and duplicate reports. Inventory routes, permissions, feature flags, open transactions and data. Archive navigation only when the corresponding operation is inactive and an authorised owner confirms its disposition. Keep historical access where required.
- **Keep:** security/recovery, territory controls, consent records, approvals, finance ledger/payout controls, exports with proper scope, logs and necessary support tools.

## Implementation order and acceptance

1. **Access and contracts:** fix live translation keys and Apply link; settle canonical partner host/session behaviour; align country support; trace invitation/recovery/MFA and farmer activation. Acceptance: apply/approve/activate/login/recover are a coherent tested journey; no messages.* text; no cross-role session access; failure/resend states are visible. No live messages or accounts created for this audit.
2. **Shared portal shell and farmer workspace:** create shared headers, alerts, status badges, form steps, search/filter/pagination, mobile record cards and permission-aware nav. Move overview clutter into workspaces. Add transactional, retry-safe registration and farmer detail/follow-up. Acceptance: one navigation model, no clipped controls at 360/390/768px, interrupted onboarding recoverable, records scoped, historical data intact.
3. **Regional visit request and admin queue:** add schema/API/actions, lifecycle, scheduling linkage and delivery tracking. Acceptance: request → review → schedule → attendance/follow-up is tested, duplicates/state transitions controlled, marketer cannot approve own request or see another territory, declined/cancelled states explain next action.
4. **Admin cleanup:** introduce shared work-area navigation behind a reversible rollout flag; compare permissions and record counts with old menus. Hide confirmed unused entries; archive rather than delete their data. Acceptance: each operational task has one clear home, routes/permissions still work, rollback restores navigation without data migration.
5. **Role walkthrough and release:** existing marketer + admin accounts, mobile and desktop; include empty, loading, error, rejection and slow-network paths. Tests must cover actual request transitions, invitation delivery failures, registration rollback, cross-territory direct-ID writes/exports and farm-vs-product verification. Use disposable nonproduction fixtures for writes; any real production operational submission needs an explicitly identified test record and cleanup plan.

## Agricultural and inclusive-design references

FAO's extension guidance recommends reviewing a farmer's file before a visit and recording visit purpose, observations/decisions and follow-up: https://www.fao.org/4/t0060e/T0060E07.htm . This supports a durable farmer/visit record rather than a registration-only dashboard.

The Principles for Digital Development emphasise usability across literacy, languages, devices and connectivity: https://digitalprinciples.org/principles/design-for-inclusion/ . Apply short labelled steps, low-bandwidth lists, local-language planning and recoverable drafts. Offline sync is a later capability requiring an explicit conflict/privacy design; do not show a fake offline badge.
