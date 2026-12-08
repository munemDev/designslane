<x-mail::message>
# New {{ \App\Models\Lead::TYPES[$lead->type] ?? 'lead' }}

<x-mail::table>
| Field | Value |
|:--|:--|
| Name | {{ $lead->name }} |
| Email | {{ $lead->email }} |
| Phone | {{ $lead->phone }} |
| Project type | {{ $lead->project_type }} |
| Budget | {{ $lead->budget }} |
| NDA requested | {{ $lead->nda ? 'Yes' : 'No' }} |
@if ($lead->package_slug)
| Package | {{ $lead->package_slug }} |
@endif
| Page | {{ $lead->source_url }} |
</x-mail::table>

**Brief**

{{ $lead->message }}

<x-mail::button :url="route('admin.leads.show', $lead)">
Open in admin
</x-mail::button>
</x-mail::message>
