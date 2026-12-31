@include('layouts.nav', ['publicHeader' => true, 'termsPage' => true])
@include('components.public-header')

<div class="super_container">
    <main class="terms-page">
        <section class="terms-intro" aria-labelledby="terms-heading">
            <span class="terms-eyebrow">THE IMPORTANT DETAILS</span>
            <h1 id="terms-heading">Terms of Service</h1>
            <p>These terms explain the basics of using Sprachraum and help us keep our learning community useful and welcoming.</p>
        </section>

        <div class="terms-layout">
            <nav class="terms-index" aria-label="Terms of Service sections">
                <span class="terms-index-title">On this page</span>
                <a href="#about">About these terms</a>
                <a href="#services">Our services</a>
                <a href="#accounts">Accounts and bookings</a>
                <a href="#conduct">Community conduct</a>
                <a href="#content">Content and ownership</a>
                <a href="#external-sites">External websites</a>
                <a href="#availability">Availability</a>
                <a href="#access">Access to the service</a>
                <a href="#updates">Updates and contact</a>
            </nav>

            <div class="terms-document">
                <article id="about" class="terms-article">
                    <span class="terms-article-number">01</span>
                    <div>
                        <h2>About these terms</h2>
                        <p>These terms apply when you access or use the Sprachraum website, learning resources, classes, events, and community features. By using our services, you agree to follow these terms and any additional conditions presented when you sign up for a specific activity.</p>
                    </div>
                </article>

                <article id="services" class="terms-article">
                    <span class="terms-article-number">02</span>
                    <div>
                        <h2>Our services</h2>
                        <p>Sprachraum offers German-language learning resources and opportunities to learn and connect with other learners. Features and activities may change over time. Information shown with a class, event, or other offering applies to that specific offering.</p>
                    </div>
                </article>

                <article id="accounts" class="terms-article">
                    <span class="terms-article-number">03</span>
                    <div>
                        <h2>Accounts and bookings</h2>
                        <p>When you register or book an activity, provide information that is accurate and keep it up to date. Keep your sign-in details private and let us know if you believe someone else has accessed your account. Review the details of an activity before completing a booking.</p>
                    </div>
                </article>

                <article id="conduct" class="terms-article">
                    <span class="terms-article-number">04</span>
                    <div>
                        <h2>Community conduct</h2>
                        <p>Use our services lawfully and treat other learners with respect. Do not harass, threaten, impersonate, spam, or disrupt others, and do not use the services to share content that infringes someone else's rights. Our <a href="{{ route('community-guidelines') }}">Community Guidelines</a> explain the standards we expect in more detail.</p>
                    </div>
                </article>

                <article id="content" class="terms-article">
                    <span class="terms-article-number">05</span>
                    <div>
                        <h2>Content and ownership</h2>
                        <p>Website content and learning materials may be protected by intellectual-property laws and belong to Sprachraum or their respective owners. These terms do not transfer ownership to you. Do not reproduce, redistribute, or commercially use materials unless you have permission or the law allows it.</p>
                    </div>
                </article>

                <article id="external-sites" class="terms-article">
                    <span class="terms-article-number">06</span>
                    <div>
                        <h2>External websites</h2>
                        <p>Our website may link to services or websites operated by others. Those services are outside our control; review their terms and policies before using them. A link does not necessarily mean that Sprachraum endorses the linked service.</p>
                    </div>
                </article>

                <article id="availability" class="terms-article">
                    <span class="terms-article-number">07</span>
                    <div>
                        <h2>Availability and changes</h2>
                        <p>We work to keep Sprachraum available and up to date, but features may occasionally change or be unavailable. We may update, pause, or discontinue parts of the service as needed to maintain or improve it.</p>
                    </div>
                </article>

                <article id="access" class="terms-article">
                    <span class="terms-article-number">08</span>
                    <div>
                        <h2>Access to the service</h2>
                        <p>We may restrict or suspend access when reasonably needed to protect learners, the community, or the operation of our services, including when these terms or the Community Guidelines are seriously or repeatedly breached.</p>
                    </div>
                </article>

                <article id="updates" class="terms-article">
                    <span class="terms-article-number">09</span>
                    <div>
                        <h2>Updates and contact</h2>
                        <p>We may revise these terms as our services evolve. The current version will be available on this page. If you have a question about these terms, email us at <a href="mailto:sprachraum.connect@gmail.com">sprachraum.connect@gmail.com</a>.</p>
                    </div>
                </article>
            </div>
        </div>
    </main>

    @include('layouts.footer')
</div>
