@include('layouts.nav', ['publicHeader' => true, 'termsPage' => true])
@include('components.public-header')

<div class="super_container">
    <main class="terms-page">
        <section class="terms-intro" aria-labelledby="privacy-heading">
            <span class="terms-eyebrow">YOUR DATA</span>
            <h1 id="privacy-heading">Privacy Policy</h1>
            <p>This page explains what we collect when you play Sprachraum games.</p>
        </section>

        <div class="terms-document">
            <article class="terms-article">
                <span class="terms-article-number">01</span>
                <div>
                    <h2>What we collect</h2>
                    <p>If you play without an account, we ask for your first name, last name and email address. We store these with your game rounds, including your answers and scores. A session cookie lets you continue your game and see your results.</p>
                </div>
            </article>

            <article class="terms-article">
                <span class="terms-article-number">02</span>
                <div>
                    <h2>How we use it</h2>
                    <p>We use this information to run the games and to see who is playing. Sprachraum administrators can view it. Guest players do not appear on the public leaderboard. Entering your email here does not subscribe you to our newsletter.</p>
                </div>
            </article>

            <article class="terms-article">
                <span class="terms-article-number">03</span>
                <div>
                    <h2>Your choices</h2>
                    <p>To ask for a copy, correction or deletion of your information, or if you have a question, email us at <a href="mailto:sprachraum.connect@gmail.com">sprachraum.connect@gmail.com</a>.</p>
                </div>
            </article>
        </div>
    </main>

    @include('layouts.footer')
</div>
