<x-mail::message>
# New application {{ $application->reference }}

**Position:** {{ $position }}

**Candidate:** {{ $application->full_name }}

For data protection, the CV is not attached. Open the application in the dashboard to review it.

<x-mail::button :url="$url">
Open application
</x-mail::button>
</x-mail::message>
