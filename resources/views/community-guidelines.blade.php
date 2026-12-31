@include('layouts.nav', ['publicHeader' => true, 'communityGuidelinesPage' => true])
@include('components.public-header')

<div class="super_container">
    <main class="community-guidelines-page">
        <section class="guidelines-intro" aria-labelledby="guidelines-heading">
            <span class="guidelines-eyebrow">OUR COMMUNITY</span>
            <h1 id="guidelines-heading">Community Guidelines</h1>
            <p>A few shared principles help make Sprachraum a welcoming place to learn, practice, and grow together.</p>
        </section>

        <section class="guidelines-section" aria-label="Community principles">
            <div class="guidelines-grid">
                <article class="guideline-card">
                    <span class="guideline-icon" aria-hidden="true"><i class="fa fa-heart"></i></span>
                    <h2>Respect and Kindness</h2>
                    <p>Treat all community members with respect and kindness. We are a diverse community of learners from different backgrounds, cultures, and experiences. Every member deserves to be treated with dignity.</p>
                </article>

                <article class="guideline-card">
                    <span class="guideline-icon" aria-hidden="true"><i class="fa fa-shield"></i></span>
                    <h2>Safe and Inclusive Environment</h2>
                    <p>Maintain a safe and inclusive environment for all learners. Zero tolerance for harassment, discrimination, hate speech, or any form of bullying. Everyone should feel welcome and safe while learning.</p>
                </article>

                <article class="guideline-card">
                    <span class="guideline-icon" aria-hidden="true"><i class="fa fa-comments"></i></span>
                    <h2>Constructive Communication</h2>
                    <p>Communicate constructively and professionally. When providing feedback or criticism, focus on being helpful and supportive. Share knowledge generously and help fellow learners grow.</p>
                </article>

                <article class="guideline-card">
                    <span class="guideline-icon" aria-hidden="true"><i class="fa fa-book"></i></span>
                    <h2>Intellectual Property</h2>
                    <p>Respect intellectual property rights and copyright. Do not share copyrighted materials without permission. Give credit where credit is due and acknowledge sources appropriately.</p>
                </article>

                <article class="guideline-card">
                    <span class="guideline-icon" aria-hidden="true"><i class="fa fa-ban"></i></span>
                    <h2>No Spam or Abuse</h2>
                    <p>Do not engage in spamming, flooding, or any abusive behavior. Keep discussions on-topic and relevant to German language learning. Respect community moderation decisions.</p>
                </article>

                <article class="guideline-card">
                    <span class="guideline-icon" aria-hidden="true"><i class="fa fa-user-secret"></i></span>
                    <h2>Privacy and Confidentiality</h2>
                    <p>Respect the privacy of other community members. Do not share personal information without consent. Keep conversations confidential when appropriate and follow our privacy policy.</p>
                </article>
            </div>
        </section>

        <section class="guidelines-enforcement" aria-labelledby="enforcement-heading">
            <div class="enforcement-copy">
                <span class="guidelines-eyebrow">KEEPING IT POSITIVE</span>
                <h2 id="enforcement-heading">Enforcement</h2>
                <p>These guidelines are here to create a positive learning environment for everyone. Violations may result in warnings, content removal, or suspension from the community.</p>
                <p>If you witness any violation of these guidelines or have concerns, please report it to our moderation team. We take all reports seriously and will investigate promptly.</p>
                <p class="enforcement-signoff">Together, we create a supportive and respectful community where learning thrives.</p>
            </div>
            <aside class="guidelines-report">
                <span class="guidelines-report-icon" aria-hidden="true"><i class="fa fa-flag"></i></span>
                <h3>Report a Violation</h3>
                <p>Found something that doesn't align with our values? Help us keep the community safe.</p>
                <a href="mailto:sprachraum.connect@gmail.com">Contact our team <span aria-hidden="true">&rarr;</span></a>
            </aside>
        </section>
    </main>

    @include('layouts.footer')
</div>
