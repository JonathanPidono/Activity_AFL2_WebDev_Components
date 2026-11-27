@props(['title', 'subtitle' => null])

<div {{ $attributes->merge(['class' => 'card card-border bg-base-100 w-full']) }}>
    <div class="card-body">
        <h2>{{ $title }}</h2>
        @if ($subtitle)
            <h3>{{ $subtitle }}</h3>
        @endif
        <p>{{ $slot }}</p>
    </div>
</div>
