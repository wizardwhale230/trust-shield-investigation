@component('mail::message')
# New Contact Enquiry

@if($agent)
This message was addressed directly to **{{ $agent['name'] }}** ({{ $agent['role'] }}) via the contact form.
@else
This message was submitted as a general enquiry via the contact form.
@endif

@component('mail::table')
|                       |                                                                                                       |
|:----------------------|:------------------------------------------------------------------------------------------------------|
| **Name**              | {{ $data['name'] }}                                                                                   |
| **Email**              | {{ $data['email'] }}                                                                                  |
@if(!empty($data['phone']))
| **Phone**              | {{ $data['phone'] }}                                                                                  |
@endif
@if(!empty($data['service']))
| **Service**            | {{ ucwords(str_replace('-', ' ', $data['service'])) }}                                                |
@endif
@endcomponent

@component('mail::panel')
{{ $data['message'] }}
@endcomponent

You can reply directly to this email to respond to {{ $data['name'] }}.

Regards,<br>
**{{ $settings->site_name ?? config('app.name') }}**

@component('mail::subcopy')
@if($agent)
{{ $agent['name'] }} &mdash; {{ $agent['role'] }}<br>
{{ $agent['email'] }}
@else
{{ $settings->site_name ?? config('app.name') }}<br>
{{ $settings->contact_email ?? '' }}
@endif
@endcomponent
@endcomponent
