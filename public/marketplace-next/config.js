/* Public configuration only. Never put private API keys here.
   Same-origin Laravel installation: apiBase: '/api/v1'.
   Existing frontend URL is used for account and specialised booking flows. */
window.ADUANEFIE_CONFIG = {
  mode: 'live',
  // The public UI is hosted on Vercel; the Laravel API has its own origin.
  apiBase: 'https://api.aduanefie.com/api/v1',
  legacyBase: 'https://aduanefie.com',
  // Dedicated remote-marketer login route. The deployed admin host serves the
  // marketer-only route and its MFA flow at this path.
  partnersBase: 'https://admin.aduanefie.com',
  currency: 'GHS',
  country: 'GH'
};
