# Aduanefie marketplace replacement

A buildless HTML/CSS/JavaScript replacement frontend. It uses the shared component primitives in `components.js`, `styles.css`, and page flows in `app.js` / `journeys.js`. The public marketplace uses live APIs; authenticated shopper and operator flows remain guarded by their backend sessions and approval rules. Production replacement still requires deployment and staging verification.

## Preview

From the repository root:

```sh
python3 -m http.server 4178 --directory public/marketplace-next
```

Open http://localhost:4178/. On a Laravel host this directory can also be served at `/marketplace-next/`. Hash routes make deep links work on either host without rewrite rules. Do not open the HTML using `file://`; JavaScript modules need an HTTP server.

Marketplace catalogues, prices, availability, checkout, and programme submissions are read or written through the configured backend. Homepage photography and non-live illustrations are presentation assets. The local server only serves the files; API requests still need the Laravel backend.

`config.js` contains public deployment settings only. The production API base is `https://api.aduanefie.com/api/v1`; legacy handoffs use `https://aduanefie.com`. Customer API auth uses a bearer token and cross-origin requests omit cookies. The deployed public API and legacy origins override stale values saved by earlier builds in browser storage. The Python static server does not proxy API calls.

Shared presentation primitives live in `components.js`; see `COMPONENTS.md` for the library and the components to perfect next. Add pages through the shared primitives and journey patterns so spacing, typography, feedback, and actions stay consistent. Route and backend rules stay in `app.js` / `api.js`; components render markup without owning navigation or data requests.

## Routes

- `#/`: homepage and programme discovery; no catalogue is shown.
- `#/choose-market`: map-confirmed location followed by Nearby / Bulk / Cross Border selection.
- `#/market/nearby`: everyday catalogue, farm inputs, agro services.
- `#/market/bulk`: wholesale catalogue, equipment, freight, group buying.
- `#/market/cross-border`: routes and trade workspace entry.
- `#/product/{id}?module={id}&market={nearby|bulk}`: product details.
- `#/how-it-works`: buying orientation.
- `#/group-buys`: group buying (requires confirmed location and Bulk selection).
- `#/live-farming`, `#/backyard-farming`, `#/backyard-farming/apply`: growing updates and grower application.
- `#/account/*`: customer overview, orders, groups, saved products, addresses, activity, and settings. Sign-in and registration render in a shared dialog; registration OTP verification stays in the dialog.
- `#/become-a-marketer`, `#/regional-tours`, `#/support`, `#/policy/*`: programme portals and help.
- `#/farmer-application`: map-based farmer/store registration using the existing vendor registration API.
- `#/logistics-application`: delivery partner registration using live zones, vehicles, and the delivery-man registration API.
- `https://admin.aduanefie.com/marketer-login` → protected `/marketer/workspace`: remote marketer sign-in retains backend session/MFA; the dashboard uses the shared visual system and session-owned JSON endpoint.

Catalogue state is URL-based: `q`, `category`, and `section`. The home page opens location selection by default if no location is saved. Address suggestions begin as soon as the visitor types; selecting a result centres the map and exposes the confirmation action. Direct marketplace, farming listing, and group-buy routes also open it automatically; after confirmation the user chooses a market before listings render. Country is inferred from the resolved address or reverse-geocoded map point; it is not a manual selection. Changing location invalidates the market choice. Location suggestions and serviceability are live-mode API lookups. Marketplace mode is fixed to live data.

## Backend contract

| Concern | Read endpoint / contract |
| --- | --- |
| Available modules | `GET module`; validate module presence before displaying a live catalogue |
| Catalogue | `GET items/popular?limit=12&offset=1&type=all` |
| Search | `GET items/search?name=...&limit=12&offset=1&type=all`; optional real `category_id` |
| Categories | `GET categories`; preserve real IDs |
| Category results | `GET categories/items/{id}?limit=12&offset=1&type=all` |
| Details | `GET items/details/{id-or-slug}` |
| Trade corridors | `GET trade/corridors` |
| Services | `GET service/offering/list`; paginated `services.data` |
| Group buying | `GET group-buys?module_id=2&status=open`; paginated `data.data` |
| Address suggestions | `GET config/place-api-autocomplete?search_text=...` |
| Resolve address | `GET config/place-api-details?placeid=...` |
| Delivery coverage | `GET config/get-zone-id?lat=...&lng=...&country_code=...` |
| Explicit GPS lookup | `GET config/geocode-api?lat=...&lng=...` |
| Farmer/store application | `POST auth/vendor/register` (multipart, map coordinates, selected zone/module, required logo) |
| Logistics application | `GET zone/list`, `GET get-vehicles`, `POST auth/delivery-man/store` (multipart) |
| Remote marketer workspace | Authenticated web session + mandatory MFA; `GET /marketer/workspace/data` returns only marketer-scoped records |
| Remote marketer visit request | Authenticated `POST /marketer/visit-requests`; persisted request, marketer-only history, and the existing admin review queue |

The adapter accepts raw, `content`, and `data` payloads. It sends `moduleId` independently from module type, and only sends `zoneId` (JSON array), latitude, longitude, and `X-Market-Country` for a validated saved delivery context. It sends `Accept: application/json`, English localisation, and the existing software ID. It never invents coordinates or defaults a visitor to zone 1. No bearer token or private access credential is read, stored, or embedded by this implementation. A country mismatch, unsupported location, failed request, empty result, and missing catalogue each have distinct states. Zone mismatch invalidates the new UI's saved context.

Home discovery intentionally uses `items/popular`, not `items/latest`: this checkout's latest-items controller hard-codes module 20. Sorting is explicitly per loaded page. Pagination uses the backend's one-based offset. Synthetic homepage category names are resolved against live categories; absent categories do not produce fabricated API IDs. Preview image URLs never fill a live listing missing an image.

Bulk displays the supplied unit and minimum quantity; it does not infer kilograms, discounts, tier pricing, or pack weights. Only sample products have illustrative `pack` fields until a production pack-size contract is verified. Missing live images use a neutral local illustration.

## Preserved purchase contexts

Nearby produce = module 1; Bulk = 2; equipment = 4; inputs = 5; services = 6; freight = 7. These are navigation groups, not a database migration. Cross Border uses trade readers with module 2 and retains approval requirements. The preview basket groups by original module.

Nearby produce = module 1; Bulk = 2; equipment = 4; inputs = 5; services = 6; freight = 7. Product, seller, cart, account, group, service, regional tour, farmer/store, and logistics routes use the live contracts described in `MARKETPLACE_NEXT_FLOW_AUDIT.md`. One-seller checkout supports backend checkout-summary and order placement, configured wallet/COD, and hosted digital payment. Multi-seller checkout remains open. Freight uses the existing freight handoff because parcel APIs do not provide a provider marketplace or cross-border shipment lifecycle. Accepted trade quotes still require the trade operations workflow to create fulfilment.

## Validation

```sh
node --check public/marketplace-next/app.js
node --test tests/marketplace-next/api.test.mjs
```

The API tests cover payload shapes, explicit location requirements, distinct module IDs, header omission without delivery, failed/network/malformed responses, private-preview denial, unsafe image URLs, and unit shapes. Additional access tests cover direct-link gating, invalidation on location changes, and unconfirmed map state. Manual browser evidence and rollout gates are recorded in `docs/MARKETPLACE_NEXT_REDESIGN.md`.

## Assets

`assets/harvest.webp` reuses the existing generated Aduanefie welcome harvest image from the homepage review checkout. It is illustrative, not a verified seller/farm. Equipment and inputs use local SVG illustrations made for this preview. Preview produce photographs load from Unsplash; DM Sans and Manrope load from Google Fonts. Self-host approved fonts and final product imagery for production if external asset loading is unsuitable. No analytics or cookie tracking was added.
