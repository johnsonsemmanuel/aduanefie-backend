# Aduanefie UI component library

The UI stays framework-free. `components.js` is the shared markup layer; `styles.css` owns presentation; route modules own data and navigation. Escape every display string. `notice` and `card` accept trusted HTML slots, and `emptyState` accepts trusted icon markup; escape any dynamic text before composing those slots.

## Shared primitives

| Component | Use | State |
| --- | --- | --- |
| `sectionHeading` | Consistent section title, description, optional eyebrow | Implemented; migrate page headings to it |
| `field` | Labelled text, email, tel, search, number, or caller-supplied control, with required state and helper text | Implemented; migrate forms and add consistent error rendering |
| `hydrateFormPlaceholders` | Adds accessible, field-specific placeholder prompts to native inputs and textareas without overwriting authored prompts | Implemented; used by marketplace forms and the Laravel marketer portal |
| `button` | Shared action, variant, type, disabled state, and `data-action` binding | Implemented; define primary / secondary / quiet / destructive variants and loading state |
| `notice` | Inline neutral or contextual information | Implemented; add success, warning, error, and closable behaviours |
| `statusBadge` | Compact status label for order, tour, application, and group states | Implemented; define approved semantic colour tokens |
| `card` | Shared semantic content container | Implemented; add documented header, media, body, and footer slots |
| `emptyState` | No results, access, or recoverable failure with an optional action | Implemented; add explicit error and no-results variants |
| `loadingState` | Accessible inline asynchronous state | Implemented; add skeleton variants for cards and catalogues |

## Components to perfect next

1. **Form field and validation** — standardise label, hint, required marker, `aria-describedby`, invalid state, and field-level errors. Keep Laravel validation messages aligned to submitted field names.
2. **Buttons and actions** — define all visual variants, icon placement, full-width behavior, busy state, and a shared minimum touch target. Keep actions delegated through `data-action`.
3. **Cards** — document header/media/content/footer slots and responsive variants for products, groups, farms, tours, and dashboard links. Product cards need quantity, seller, unit, minimum order, and save-action slots.
4. **Status and notices** — map backend statuses to a small semantic palette and add accessible success, warning, and error treatments.
5. **Loading and empty states** — add skeleton patterns and separate no-results, access-required, offline, and retryable error content.
6. **Dialog** — move the existing native `<dialog>` shell into a shared controller for title, focus return, Escape, backdrop, busy state, and scroll locking.
7. **Location picker** — keep map, autocomplete, selection preview, country inference, serviceability response, and accessible keyboard operations together as a reusable component/controller.
8. **Product, group, farm, and tour summaries** — define data contracts and visual subcomponents once route copy and backend fields are final.
9. **Navigation and breadcrumbs** — use shared active, disabled, and gated states across desktop, mobile, and section navigation.
10. **Tokens and responsive rules** — centralise spacing, type scale, radii, focus ring, elevation, breakpoints, and component sizing in CSS custom properties.

## Review gate for new components

- Text and attributes are escaped; actions have accessible names and keyboard focus.
- Variants use CSS classes and design tokens rather than one-off inline styles.
- Loading, empty, error, and disabled states are defined where relevant.
- Desktop and narrow layouts use the same component API.
- Backend meaning stays in the page/controller layer; the component does not infer availability, status, money, or eligibility.
