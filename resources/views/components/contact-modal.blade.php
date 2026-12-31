    <div id="contactModal" class="contact-modal" aria-hidden="true">
        <section class="contact-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="contactModalTitle"
            aria-describedby="contactModalDescription">
            <button id="closeContactModal" class="contact-modal__close" type="button" aria-label="Close contact form">
                <svg viewBox="0 0 20 20" aria-hidden="true">
                    <path d="m5 5 10 10M15 5 5 15" />
                </svg>
            </button>
            <div class="contact-modal__heading">
                <span class="contact-modal__eyebrow">GET IN TOUCH</span>
                <h2 id="contactModalTitle">Contact us</h2>
                <p id="contactModalDescription">Have a question or an idea? Send us a message and we'll get back to you.</p>
            </div>
            <form id="contactForm" class="contact-form" action="{{ route('contact.send') }}" method="POST">
                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                <div class="contact-form__row">
                    <div class="contact-form__field">
                        <label for="contactFirstName">First name</label>
                        <input id="contactFirstName" name="first_name" autocomplete="given-name" placeholder="First name" required>
                    </div>
                    <div class="contact-form__field">
                        <label for="contactLastName">Last name</label>
                        <input id="contactLastName" name="last_name" autocomplete="family-name" placeholder="Last name" required>
                    </div>
                </div>
                <div class="contact-form__field">
                    <label for="contactEmail">Email address</label>
                    <input id="contactEmail" name="email" type="email" autocomplete="email" placeholder="you@example.com" required>
                </div>
                <div class="contact-form__field">
                    <label for="contactMessage">How can we help?</label>
                    <textarea id="contactMessage" name="message" placeholder="Tell us a little about your request..." required rows="5"></textarea>
                </div>
                <div class="contact-form__actions">
                    <button type="submit" id="contactSubmit">
                        <span>Send message</span>
                        <svg viewBox="0 0 20 20" aria-hidden="true">
                            <path d="M4 10h12m-5-5 5 5-5 5" />
                        </svg>
                    </button>
                </div>
            </form>
        </section>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const openBtns = document.querySelectorAll('.contactUsBtn');
            const modal = document.getElementById('contactModal');
            const closeBtn = document.getElementById('closeContactModal');
            const form = document.getElementById('contactForm');

            function getCsrfToken() {
                return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ||
                    document.querySelector('input[name="_token"]')?.value ||
                    '{{ csrf_token() }}';
            }

            openBtns.forEach(btn => {
                btn.addEventListener('click', (e) => {
                    e.preventDefault();
                    modal.style.display = 'flex';
                    modal.setAttribute('aria-hidden', 'false');
                });
            });

            function closeContactModal() {
                modal.style.display = 'none';
                modal.setAttribute('aria-hidden', 'true');
            }

            closeBtn?.addEventListener('click', closeContactModal);
            modal?.addEventListener('click', (e) => {
                if (e.target === modal) closeContactModal();
            });

            form?.addEventListener('submit', function (e) {
                e.preventDefault();
                const btn = document.getElementById('contactSubmit');
                const label = btn.querySelector('span');
                btn.disabled = true; label.textContent = 'Sending...';

                const formData = new FormData(this);
                fetch(this.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': getCsrfToken(),
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                })
                    .then(async res => {
                        const data = await res.json().catch(() => ({}));
                        btn.disabled = false; label.textContent = 'Send message';
                        if (res.ok && data.success) {
                            // requires SweetAlert2 already included in this page
                            Swal.fire({ title: 'Sent', text: data.message || 'Your message has been sent.', icon: 'success' });
                            form.reset();
                            closeContactModal();
                        } else {
                            Swal.fire({ title: 'Error', text: data.message || 'Unable to send. Try again.', icon: 'error' });
                        }
                    })
                    .catch(err => {
                        btn.disabled = false; label.textContent = 'Send message';
                        Swal.fire({ title: 'Network Error', text: 'Could not reach server.', icon: 'error' });
                        console.error(err);
                    });
            });

        });
    </script>

