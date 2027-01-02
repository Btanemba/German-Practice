
<!-- Add SweetAlert2 (in your layout or before </body>) -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<footer class="site-footer">
    <div class="site-footer-inner">
        <div class="site-footer-main">
            <div class="site-footer-brand">
                <a class="site-footer-logo" href="/" aria-label="Sprachraum — {{ __('messages.home') }}">
                    <span class="site-footer-logo-mark" aria-hidden="true">S</span>
                    <span>sprach<span>raum</span></span>
                </a>
                <p>{{ __('messages.footer_brand_description') }}</p>
            </div>

            <div class="site-footer-newsletter">
                <span class="site-footer-eyebrow">{{ __('messages.footer_newsletter_eyebrow') }}</span>
                <h2>{{ __('messages.footer_newsletter_title') }}</h2>
                <p>{{ __('messages.footer_newsletter_description') }}</p>
                <form id="subscribeForm" action="{{ route('subscribe') }}" method="POST">
                    @csrf
                    <label class="sr-only" for="footer-email">{{ __('messages.email_address') }}</label>
                    <div class="site-footer-form-fields">
                        <input id="footer-email" type="email" name="email" autocomplete="email" placeholder="{{ __('messages.footer_email_placeholder') }}" required>
                        <button type="submit">{{ __('messages.footer_subscribe') }} <span aria-hidden="true">&rarr;</span></button>
                    </div>
                </form>
            </div>

            <nav class="site-footer-links" aria-label="{{ __('messages.footer_navigation') }}">
                <div>
                    <h2>{{ __('messages.footer_about') }}</h2>
                    <ul>
                        <li><a href="{{ route('team') }}">Team</a></li>
                        <li><a href="{{ route('jobs') }}">{{ __('messages.jobs') }}</a></li>
                        <li><a href="mailto:sprachraum.connect@gmail.com" class="contactUsBtn">{{ __('messages.contact') }}</a></li>
                    </ul>
                </div>
                <div>
                    <h2>{{ __('messages.footer_privacy_terms') }}</h2>
                    <ul>
                        <li><a href="{{ route('community-guidelines') }}">{{ __('messages.footer_community_guidelines') }}</a></li>
                        <li><a href="{{ route('terms') }}">{{ __('messages.footer_terms') }}</a></li>
                        <li><a href="{{ route('privacy') }}">{{ __('messages.footer_privacy') }}</a></li>
                    </ul>
                </div>
            </nav>
        </div>
        <div class="site-footer-bottom">
            <span>&copy; {{ date('Y') }} Sprachraum</span>
            <span>{{ __('messages.brand_tagline') }}</span>
        </div>
    </div>
</footer>

@include('components.contact-modal')

<!-- SweetAlert2 Script -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const subscribeForm = document.getElementById('subscribeForm');

    subscribeForm.addEventListener('submit', async function(e) {
        e.preventDefault();

        const formData = new FormData(subscribeForm);
        const token = document.querySelector('input[name="_token"]').value;


        Swal.fire({
            title: 'Please wait...',
            text: 'Processing your subscription.',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        try {
            const response = await fetch(subscribeForm.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': token,
                    'Accept': 'application/json'
                },
                body: formData
            });

            Swal.close();

            if (response.ok) {
                subscribeForm.reset();
                Swal.fire({
                    title: '🎉 Subscribed!',
                    text: 'Thank you for subscribing to LGWT updates.',
                    icon: 'success',
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'OK'
                });
            } else {
                Swal.fire({
                    title: 'Oops!',
                    text: 'Something went wrong. Please try again.',
                    icon: 'error',
                    confirmButtonColor: '#d33',
                    confirmButtonText: 'Close'
                });
            }
        } catch (error) {
            Swal.close();
            Swal.fire({
                title: 'Error!',
                text: 'Unable to send your subscription. Check your internet connection.',
                icon: 'error'
            });
        }
    });
});
</script>

<!--Start of Tawk.to Script-->
<script type="text/javascript">
var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
(function(){
var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
s1.async=true;
s1.src='https://embed.tawk.to/6b3661879c45964393cc251f/1kb66pudb';
s1.charset='UTF-8';
s1.setAttribute('crossorigin','*');
s0.parentNode.insertBefore(s1,s0);
})();
</script>
<!--End of Tawk.to Script-->
