<x-mail::message>
# New logo brief: {{ $brief->business_name }}

@if ($brief->wasSkipped())
> The client used **Skip Brief** — some creative questions are unanswered. Follow up for the remaining details.
@endif

<x-mail::table>
| Field | Value |
|:--|:--|
| Name | {{ $brief->name }} |
| Email | {{ $brief->email }} |
| Phone | {{ $brief->phone }} |
| Country | {{ $brief->country }} |
| Preferred contact | {{ $brief->preferred_contact }} |
| Business | {{ \App\Services\BriefWizard::BUSINESS_STAGES[$brief->business_stage] ?? '—' }} |
| Industry | {{ $brief->industry }} |
| Slogan | {{ $brief->slogan }} |
| Keyword | {{ $brief->keyword }} |
| Package | {{ $brief->package_slug ?: '—' }} |
</x-mail::table>

<x-mail::button :url="route('admin.briefs.show', $brief->id)">
View full brief
</x-mail::button>
</x-mail::message>
