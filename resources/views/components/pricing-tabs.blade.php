@props(['categories', 'id' => 'pricing'])
@if ($categories->isNotEmpty())
    <div class="text-center">
        <div class="price-tabs nav" role="tablist" aria-label="Package categories">
            @foreach ($categories as $i => $cat)
                <button class="nav-link {{ $i === 0 ? 'active' : '' }}" id="{{ $id }}-tab-{{ $cat->slug }}" data-bs-toggle="tab" data-bs-target="#{{ $id }}-{{ $cat->slug }}" type="button" role="tab" aria-controls="{{ $id }}-{{ $cat->slug }}" aria-selected="{{ $i === 0 ? 'true' : 'false' }}">{{ $cat->name }}</button>
            @endforeach
        </div>
    </div>
    <div class="tab-content">
        @foreach ($categories as $i => $cat)
            <div class="tab-pane fade {{ $i === 0 ? 'show active' : '' }}" id="{{ $id }}-{{ $cat->slug }}" role="tabpanel" aria-labelledby="{{ $id }}-tab-{{ $cat->slug }}" tabindex="0">
                <div class="price-grid {{ $cat->activePackages->count() === 1 ? 'price-grid--single mx-auto' : '' }}">
                    @foreach ($cat->activePackages as $package)
                        <x-price-card :package="$package" />
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
@endif
