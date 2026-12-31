<div class="row">
    @forelse($practiceMaterials as $material)
        <div class="col-lg-3 col-md-6 mb-4">
            <article class="practice-card h-100">
                <div class="practice-card-image">
                    @if($material->image)
                        <img src="{{ $material->image_url }}" alt="{{ $material->title }}" loading="lazy">
                    @else
                        <span class="practice-card-placeholder" aria-hidden="true"><i class="fa fa-book"></i></span>
                    @endif
                </div>
                <div class="practice-card-content">
                    <h3>{{ $material->title }}</h3>
                    @if($material->description)
                        <p>{{ Str::limit($material->description, 120) }}</p>
                    @endif
                    <div class="practice-card-footer">
                        <span class="practice-card-price">
                            @if($material->cost > 0)
                                €{{ number_format($material->cost, 2) }}
                            @else
                                {{ $material->formatted_cost }}
                            @endif
                        </span>
                        @if($material->link)
                            <a href="{{ $material->link }}" target="_blank" rel="noopener noreferrer" class="practice-card-link">
                                {{ __('messages.get_material') }} <span aria-hidden="true">&rarr;</span>
                            </a>
                        @endif
                    </div>
                </div>
            </article>
        </div>
    @empty
        <div class="col-12 text-center">
            <div class="practice-materials-empty">
                <i class="fa fa-book" aria-hidden="true"></i>
                <h3>{{ __('messages.no_practice_materials') }}</h3>
                <p>{{ __('messages.check_back_materials') }}</p>
            </div>
        </div>
    @endforelse
</div>
