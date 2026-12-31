<details class="german-level-menu">
    <summary>
        {{ __('messages.test_german_level') }}
        <svg viewBox="0 0 16 16" aria-hidden="true">
            <path d="m4 6 4 4 4-4"></path>
        </svg>
    </summary>
    <div class="german-level-options" role="list" aria-label="{{ __('messages.test_german_level') }}">
        @foreach(['A1', 'A2', 'B1', 'B2', 'C1', 'C2'] as $level)
            <span role="listitem">{{ $level }}</span>
        @endforeach
    </div>
</details>
