<div data-referral-link>
@if(filled($marketer->marketer_code))
<p class="small muted">Share your referral link with farmers who prefer to apply themselves.</p>
<div class="adf-copy-row"><input type="text" aria-label="Farmer referral link" readonly value="https://aduanefie.com/store-registration?ref={{ urlencode($marketer->marketer_code) }}"><button type="button" class="secondary" data-copy-referral>Copy link</button></div>
<p class="small muted" role="status" aria-live="polite" data-copy-status></p>
@else
<p class="small muted">Your referral code has not been assigned. Contact your administrator before sharing a registration link.</p>
@endif
</div>
