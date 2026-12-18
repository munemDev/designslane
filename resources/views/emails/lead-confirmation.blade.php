<x-mail::message>
# Thanks, {{ $lead->name }}!

@if ($lead->type === 'package')
We’ve received your order for **{{ $lead->subject() }}**. A member of our team will contact you within 24 hours to confirm the details. No payment has been taken.
@else
We’ve received your project brief for **{{ $lead->project_type }}**. A member of our team will reply with a tailored proposal within 24 hours.
@endif

If you’d like to add anything, simply reply to this email.{{-- or call us at {{ site('phone') }}. --}}

<x-mail::button :url="route('portfolio')">
Browse our portfolio
</x-mail::button>

{{ site('brand_name') }}
</x-mail::message>
