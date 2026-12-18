<x-mail::message>
# New enquiry {{ $enquiry->reference }}

**From:** {{ $enquiry->full_name }}@if ($enquiry->company) ({{ $enquiry->company }})@endif

**Email:** {{ $enquiry->email }}

**Business area:** {{ $enquiry->business_area }}

**Subject:** {{ $enquiry->subject }}

<x-mail::panel>
{{ $enquiry->message }}
</x-mail::panel>

<x-mail::button :url="$url">
Open in dashboard
</x-mail::button>

Privacy confirmation recorded {{ $enquiry->consent_at->toDayDateTimeString() }} (policy version {{ $enquiry->privacy_version }}).
</x-mail::message>
