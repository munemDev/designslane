<x-mail::message>
# Your brief is in{{ $brief->name ? ", ".$brief->name : "" }}!

Thanks for telling us about **{{ $brief->business_name }}**. Our designers will review your answers and get in touch {{ $brief->preferred_contact ? 'by '.$brief->preferred_contact : 'shortly' }}.

@if ($brief->wasSkipped())
You skipped a few creative questions — no problem. We’ll ask anything we still need when we contact you.
@endif

@if ($brief->package)
You selected the **{{ $brief->package->category?->name }} {{ $brief->package->name }}** package ({{ $brief->package->formattedPrice() }}).

<x-mail::button :url="$brief->package->orderUrl()">
Continue to checkout
</x-mail::button>
@else
<x-mail::button :url="route('pricing')">
View packages
</x-mail::button>
@endif

{{ site('brand_name') }}
</x-mail::message>
