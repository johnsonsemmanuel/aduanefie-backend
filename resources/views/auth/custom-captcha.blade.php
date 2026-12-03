<div class="form-group">
    <label class="input-label" for="custome_recaptcha">{{ __('portal.security_code') }}</label>
    <div class="d-flex flex-wrap align-items-center" style="gap:10px;">
        <input type="text" class="form-control form-control-lg" name="custome_recaptcha"
               id="custome_recaptcha" required placeholder="{{ __('portal.enter_code') }}"
               autocomplete="off" aria-describedby="captcha-status" style="flex:1;min-width:120px;">
        <img src="{{ $custome_recaptcha->inline() }}" class="rounded captcha-img" alt="{{ __('portal.security_code_image') }}">
        <button type="button" class="btn btn-outline-primary" id="refresh-captcha">{{ __('portal.new_code') }}</button>
    </div>
    <p id="captcha-status" class="small text-muted mt-2" role="status" aria-live="polite"></p>
</div>
<script>
(function () {
    var button = document.getElementById('refresh-captcha');
    var status = document.getElementById('captcha-status');
    button.addEventListener('click', async function () {
        button.disabled = true;
        try {
            var response = await fetch(@json(route('auth.captcha')), {
                headers: { 'Accept': 'application/json' }, credentials: 'same-origin', cache: 'no-store'
            });
            if (!response.ok) throw new Error('refresh failed');
            var data = await response.json();
            if (typeof data.image !== 'string' || !data.image.startsWith('data:image/')) throw new Error('invalid image');
            button.parentElement.querySelector('.captcha-img').src = data.image;
            var input = document.getElementById('custome_recaptcha');
            input.value = '';
            input.focus();
            status.textContent = @json(__('portal.code_ready'));
        } catch (error) {
            status.textContent = @json(__('portal.code_failed'));
        } finally {
            button.disabled = false;
        }
    });
})();
</script>
