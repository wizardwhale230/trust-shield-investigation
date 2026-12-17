{{ $slot }}

@if (!empty($settings))
@if (!empty($settings->email_signature_name) || !empty($settings->email_signature_position))
Kind regards,
@if (!empty($settings->email_signature_name))
{{ $settings->email_signature_name }}
@endif
@if (!empty($settings->email_signature_position))
{{ $settings->email_signature_position }}
@endif
@endif
{{ $settings->site_name ?? config('app.name') }}
@if (!empty($settings->office_address))
{{ $settings->office_address }}
@endif
@if (!empty($settings->office_phone))
Telephone: {{ $settings->office_phone }}
@endif
@if (!empty($settings->contact_email))
Email: {{ $settings->contact_email }}
@endif
@if (!empty($settings->site_address))
{{ $settings->site_address }}
@endif
@endif
