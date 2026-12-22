(() => {
  const root = document.querySelector('#partner-workspace');
  const main = document.querySelector('#partner-workspace-main');
  if (!root || !main) return;
  const esc = (value) => String(value ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
  const money = (value, currency = 'GHS') => new Intl.NumberFormat('en-GH', { style: 'currency', currency, maximumFractionDigits: 2 }).format(Number(value) || 0);
  const date = (value) => value ? new Intl.DateTimeFormat('en-GH', { day: 'numeric', month: 'short', year: 'numeric', timeZone: 'Africa/Accra' }).format(new Date(value)) : 'Date to be confirmed';
  const row = (label, value) => `<div class="partner-workspace__metric"><span>${esc(label)}</span><strong>${esc(value)}</strong></div>`;
  let data = null;
  let flash = '';

  async function load() {
    main.innerHTML = '<div class="loading-state" role="status">Loading your marketer workspace…</div>';
    try {
      const response = await fetch(root.dataset.api, { credentials: 'same-origin', headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
      if (response.status === 401 || response.redirected) { window.location.assign('/marketer-login'); return; }
      if (!response.ok) throw new Error('Your workspace could not be loaded. Refresh and try again.');
      data = await response.json();
      render();
    } catch (error) {
      main.innerHTML = `<section class="partner-workspace__card"><h1>Workspace unavailable</h1><p>${esc(error.message)}</p><button class="btn btn-dark" data-reload>Try again</button></section>`;
    }
  }

  function nav() {
    const screen = (location.hash.slice(1) || 'overview').split('?')[0];
    root.querySelectorAll('[data-screen]').forEach((link) => {
      const active = link.dataset.screen === screen;
      link.classList.toggle('active', active);
      if (active) link.setAttribute('aria-current', 'page'); else link.removeAttribute('aria-current');
    });
  }

  function overview() {
    const s = data.summary || {};
    const code = data.marketer.code || `MKT-${data.marketer.id}`;
    return `<section class="partner-workspace__welcome"><span class="eyebrow">Your local work, together</span><h1>Good to see you, ${esc(data.marketer.name)}.</h1><p>${esc(data.marketer.region || 'Remote marketer')} · Referral code ${esc(code)}</p></section>
      <div class="partner-workspace__metrics">${row('Farmers onboarded', s.stores ?? data.stores.length)}${row('Verified farms', s.verified_stores ?? data.stores.filter((x) => x.marketer_verified).length)}${row('Available to withdraw', money(s.eligible, s.currency || 'GHS'))}${row('Paid to date', money(s.paid, s.currency || 'GHS'))}</div>
      <div class="partner-workspace__actions"><a class="btn btn-dark" href="${esc(root.dataset.farmerUrl)}">Register a farmer</a><a class="btn btn-outline" href="${esc(root.dataset.regionalUrl)}">View regional schedule</a><a class="btn btn-outline" href="${esc(root.dataset.payoutUrl)}">Request payout</a></div>
      ${flash ? `<div class="notice" role="status">${esc(flash)}</div>` : ''}
      <div class="partner-workspace__columns"><section class="partner-workspace__card"><h2>Your attributed farms</h2>${data.stores.length ? `<div class="partner-workspace__records">${data.stores.slice(0, 6).map((store) => `<article><div><strong>${esc(store.name)}</strong><p>${esc([store.region, store.district].filter(Boolean).join(' · ') || 'Location not supplied')} · ${esc(store.cultivation_status || 'Active')}</p></div><span class="pill">${store.marketer_verified ? 'Verified' : 'Needs verification'}</span></article>`).join('')}</div><a class="text-link" href="#farmers">View all assigned farms</a>` : '<p class="empty">No farms have been attributed to your account yet.</p>'}</section><section class="partner-workspace__card"><h2>Upcoming regional stops</h2>${data.tours.length ? `<div class="partner-workspace__records">${data.tours.slice(0, 5).map((tour) => `<article><div><strong>${esc(tour.title)}</strong><p>${esc(tour.region)} · ${esc(tour.district || '')}</p></div><span class="pill">${esc(date(tour.start_date))}</span></article>`).join('')}</div>` : '<p class="empty">No regional stops are assigned for your area.</p>'}<a class="text-link" href="#visits">Open visit workspace</a></section></div>
      <section class="partner-workspace__card"><h2>Next harvest season</h2><p>Request a January 2027 regional visit and ask the programme team about funding and insurance information for the coming harvest season. Tour dates, funding eligibility, and insurance cover require team review.</p><div class="partner-workspace__actions"><a class="btn btn-outline" href="#visits">Request a regional visit</a><a class="btn btn-outline" href="${supportMailto(code, data.marketer.region)}">Ask about funding and insurance</a></div><p class="hint">The visit request is recorded for review. Funding and insurance questions open an email draft and are not recorded in the portal.</p></section>`;
  }

  function supportMailto(code, region) {
    const subject = encodeURIComponent('Remote marketer support · next harvest season');
    const body = encodeURIComponent(`Hello Aduanefie programme team,\n\nPlease share information about funding support and suitable insurance options for the next harvesting season.\n\nMarketer reference: ${code}\nRegion: ${region || 'Please add my region'}\n\nPlease explain eligibility, terms, and application steps. This is an information request, not an approval or insurance cover.`);
    return `mailto:info@aduanefie.com?subject=${subject}&body=${body}`;
  }

  function farmers() {
    return `<section class="partner-workspace__welcome"><span class="eyebrow">Farmer network</span><h1>Your assigned farms.</h1><p>Review attribution and record field verification for farms assigned to your account.</p><a class="btn btn-dark" href="${esc(root.dataset.farmerUrl)}">Register a farmer</a></section>${flash ? `<div class="notice" role="status">${esc(flash)}</div>` : ''}<section class="partner-workspace__card"><div class="partner-workspace__table-wrap"><table><thead><tr><th>Farm</th><th>Region</th><th>Growing</th><th>Harvest</th><th>Field review</th></tr></thead><tbody>${data.stores.map((store) => `<tr><td><strong>${esc(store.name)}</strong><small>${esc(store.phone || '')}</small></td><td>${esc([store.region, store.district].filter(Boolean).join(' · '))}</td><td>${esc(store.cultivation_status || 'Not supplied')}</td><td>${esc(date(store.next_harvest_date))}</td><td>${store.marketer_verified ? '<span class="pill">Verified</span>' : `<form class="partner-verify" data-id="${esc(store.id)}"><select name="cultivation_status" aria-label="Growing status"><option value="farming">Farming</option><option value="harvest_ready">Harvest ready</option><option value="active">Active</option></select><input name="notes" maxlength="500" placeholder="Field notes (optional)" aria-label="Field notes"><button class="btn btn-outline" type="submit">Record check</button></form>`}</td></tr>`).join('') || '<tr><td colspan="5">No assigned farms yet.</td></tr>'}</tbody></table></div></section>`;
  }

  function visits() {
    const requestKey = crypto.randomUUID();
    const purposeLabels = { onboarding: 'Farmer onboarding', verification: 'Farm verification', training: 'Farmer training', aggregation: 'Produce aggregation' };
    return `<section class="partner-workspace__welcome"><span class="eyebrow">Field operations</span><h1>Regional visits.</h1><p>Request a regional visit for January 2027. The team reviews your request and confirms dates before anything is scheduled.</p><div class="partner-workspace__actions"><a class="btn btn-outline" href="${esc(root.dataset.regionalUrl)}">Open full visit schedule</a></div></section>
      ${flash ? `<div class="notice" role="status">${esc(flash)}</div>` : ''}
      <section class="partner-workspace__card"><h2>Request a regional visit</h2><form class="partner-visit-request"><input type="hidden" name="request_key" value="${esc(requestKey)}"><div class="partner-workspace__form-grid"><label>District or community<input name="district" maxlength="120" placeholder="e.g. Ejura" required></label><label>Visit focus<select name="purpose" required>${Object.entries(purposeLabels).map(([value, label]) => `<option value="${value}">${label}</option>`).join('')}</select></label><label>Estimated farmers<input name="farmer_count" type="number" min="1" max="10000" placeholder="Number of farmers" required></label><label>Main crops<input name="crops" maxlength="255" placeholder="e.g. maize, cassava"></label><label>Preferred from<input name="preferred_from" type="date" min="${new Date().toISOString().slice(0,10)}" value="2027-01-05" required></label><label>Preferred to<input name="preferred_to" type="date" min="2027-01-05" value="2027-01-15" required></label><label class="partner-workspace__form-wide">Meeting point<input name="meeting_point" maxlength="255" placeholder="Community centre or landmark" required></label><label class="partner-workspace__form-wide">Notes<textarea name="notes" maxlength="1500" rows="3" placeholder="Share access details or the support your farmer group needs"></textarea></label></div><button class="btn btn-dark" type="submit">Send visit request</button><p class="hint">Your assigned region is added by Aduanefie. Sending this request does not reserve a date.</p></form></section>
      <section class="partner-workspace__card"><h2>Your visit requests</h2><div class="partner-workspace__records">${(data.visitRequests || []).map((request) => `<article><div><strong>${esc(purposeLabels[request.purpose] || request.purpose)} · ${esc(request.district)}</strong><p>${esc(date(request.preferred_from))} to ${esc(date(request.preferred_to))} · ${Number(request.farmer_count)} farmers</p>${request.decision_note ? `<p>${esc(request.decision_note)}</p>` : ''}</div><span class="pill">${esc(String(request.status || '').replaceAll('_',' '))}</span></article>`).join('') || '<p class="empty">No visit requests have been submitted.</p>'}</div></section>
      <section class="partner-workspace__card"><h2>Published stops</h2><div class="partner-workspace__records">${data.tours.map((tour) => `<article><div><strong>${esc(tour.title)}</strong><p>${esc([tour.region, tour.district, tour.venue].filter(Boolean).join(' · '))}</p></div><span class="pill">${esc(date(tour.start_date))}</span></article>`).join('') || '<p class="empty">No tours are currently assigned to your region.</p>'}</div></section><section class="partner-workspace__card"><h2>Assigned registrations</h2><div class="partner-workspace__records">${data.registrations.map((reg) => `<article class="partner-workspace__registration"><div><strong>${esc(reg.farmer_name)}</strong><p>${esc([reg.region, reg.community, reg.tour?.title].filter(Boolean).join(' · '))} · ${esc(reg.phone)}</p><p>${esc(reg.notes || '')}</p></div><form class="partner-tour-status" data-id="${esc(reg.id)}"><select name="status" aria-label="Registration status">${['registered','confirmed','visited','onboarded','no_show'].map((status) => `<option value="${status}" ${reg.status === status ? 'selected' : ''}>${status.replace('_',' ')}</option>`).join('')}</select><input name="notes" maxlength="1000" placeholder="Add a note" aria-label="Status note"><button class="btn btn-outline" type="submit">Save</button></form></article>`).join('') || '<p class="empty">No assigned registrations yet.</p>'}</div></section>`;
  }

  function earnings() {
    const currency = data.summary.currency || 'GHS';
    return `<section class="partner-workspace__welcome"><span class="eyebrow">Your earnings</span><h1>Commissions and payouts.</h1><p>Values below come from your marketer account records.</p><a class="btn btn-dark" href="${esc(root.dataset.payoutUrl)}">Request a payout</a></section><div class="partner-workspace__metrics">${row('Pending', money(data.summary.pending, currency))}${row('Eligible', money(data.summary.eligible, currency))}${row('Paid', money(data.summary.paid, currency))}${row('Onboarding bounty', money(data.summary.onboarding_bounty_earned, currency))}</div><section class="partner-workspace__card"><h2>Recent commissions</h2><div class="partner-workspace__table-wrap"><table><thead><tr><th>Farm</th><th>Order</th><th>Rate</th><th>Amount</th><th>Status</th></tr></thead><tbody>${data.commissions.map((item) => `<tr><td>${esc(item.store?.name || 'Farm')}</td><td>${item.order_id ? `#${esc(item.order_id)}` : 'Onboarding'}</td><td>${esc(item.rate)}%</td><td>${money(item.amount, item.currency || currency)}</td><td><span class="pill">${esc(item.status)}</span></td></tr>`).join('') || '<tr><td colspan="5">No commissions recorded yet.</td></tr>'}</tbody></table></div></section><section class="partner-workspace__card"><h2>Payout history</h2><div class="partner-workspace__records">${data.payouts.map((item) => `<article><div><strong>${money(item.amount, item.currency || currency)}</strong><p>${esc(item.network || 'Payout request')} · ${date(item.created_at)}</p></div><span class="pill">${esc(item.status)}</span></article>`).join('') || '<p class="empty">No payout requests yet.</p>'}</div></section>`;
  }

  function render() {
    nav();
    const screen = (location.hash.slice(1) || 'overview').split('?')[0];
    const views = { overview, farmers, visits, earnings };
    main.innerHTML = (views[screen] || overview)();
  }

  async function post(url, form, successMessage = 'Saved to your marketer account.') {
    const button = form.querySelector('[type="submit"]');
    button.disabled = true;
    try {
      const response = await fetch(url, { method: 'POST', credentials: 'same-origin', headers: { 'X-CSRF-TOKEN': root.dataset.csrf || '', 'X-Requested-With': 'XMLHttpRequest', Accept: 'application/json' }, body: new URLSearchParams(new FormData(form)) });
      if (!response.ok) {
        const payload = await response.json().catch(() => null);
        const first = payload?.errors ? Object.values(payload.errors).flat()[0] : null;
        throw new Error(typeof first === 'string' ? first : 'The update could not be saved. Check the fields and try again.');
      }
      flash = successMessage;
      await load();
    } catch (error) {
      flash = error.message;
      render();
    } finally {
      if (button.isConnected) button.disabled = false;
    }
  }

  document.addEventListener('submit', (event) => {
    const form = event.target;
    if (form.matches('.partner-verify')) {
      event.preventDefault();
      post(root.dataset.storeVerify.replace('__ID__', encodeURIComponent(form.dataset.id)), form);
    } else if (form.matches('.partner-tour-status')) {
      event.preventDefault();
      post(root.dataset.tourStatus.replace('__ID__', encodeURIComponent(form.dataset.id)), form);
    } else if (form.matches('.partner-visit-request')) {
      event.preventDefault();
      post(root.dataset.visitRequest, form, 'Regional visit request submitted for review. Dates are not confirmed until the team schedules a tour.');
    }
  });
  document.addEventListener('click', (event) => {
    if (event.target.closest('[data-reload]')) load();
    const link = event.target.closest('[data-screen]');
    if (link) { event.preventDefault(); location.hash = link.dataset.screen; }
  });
  window.addEventListener('hashchange', () => { if (data) render(); });
  load();
})();
