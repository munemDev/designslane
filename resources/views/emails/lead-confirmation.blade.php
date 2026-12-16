<x-mail::message>
# Thanks, {{ $lead->name }}!

We’ve received your project brief for **{{ $lead->project_type }}**. A member of our team will reply with a tailored proposal within 24 hours.

If you’d like to add anything, simply reply to this email.{{-- or call us at {{ site('phone') }}. --}}

<x-mail::button :url="route('portfolio')">
Browse our portfolio
</x-mail::button>

{{ site('brand_name') }}
</x-mail::message>
