{{ $slot }}

@if (!empty($settings))
@php
    $senderEmail = strtolower(trim($settings->emailfrom ?? config('mail.from.address', '')));
    $signatureProfiles = config('email-signatures.profiles', []);
    $senderProfile = $signatureProfiles[$senderEmail] ?? null;
    $signatureName = $senderProfile['name'] ?? ($settings->email_signature_name ?? null);
    $signaturePosition = !empty($senderProfile['position'] ?? null)
        ? $senderProfile['position']
        : ($settings->email_signature_position ?? null);
@endphp
@if (!empty($signatureName) || !empty($signaturePosition))
Kind regards,
@if (!empty($signatureName))
{{ $signatureName }}
@endif
@if (!empty($signaturePosition))
{{ $signaturePosition }}
@endif
@endif
{{ $settings->site_name ?? config('app.name') }}
@if (!empty($senderEmail))
Email: {{ $senderEmail }}
@endif
@if (!empty($settings->office_address))
{{ $settings->office_address }}
@endif
@if (!empty($settings->office_phone))
Telephone: {{ $settings->office_phone }}
@endif
@if (!empty($settings->contact_email) && strtolower($settings->contact_email) !== $senderEmail)
Email: {{ $settings->contact_email }}
@endif
@if (!empty($settings->site_address))
{{ $settings->site_address }}
@endif
@endif
