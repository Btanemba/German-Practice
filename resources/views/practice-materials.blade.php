@include('layouts.nav', ['practiceMaterialsPage' => true])

<div class="super_container">
    <main class="practice-sessions py-5" style="min-height: 60vh; background: linear-gradient(135deg, #f8fafc, #e2e8f0);">
        <div class="practice-materials-container">
            <a href="/" style="color: #1d4ed8; font-weight: 600;">&larr; {{ __('messages.home') }}</a>
            <div class="text-center mb-5 mt-4">
                <h1 style="font-size: clamp(2rem, 4vw, 3rem); font-weight: 700; color: #1e293b; margin-bottom: 1rem;">{{ __('messages.all_practice_materials') }}</h1>
                <p style="font-size: 1.1rem; color: #64748b; max-width: 600px; margin: 0 auto;">{{ __('messages.practice_materials_subtitle') }}</p>
            </div>
            @include('components.practice-material-cards')
        </div>
    </main>
</div>

@include('layouts.footer')
