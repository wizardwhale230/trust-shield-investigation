{{-- Shared company signature and legal footer for outgoing HTML mail. --}}
@php
    $senderEmail = strtolower(trim($settings->emailfrom ?? config('mail.from.address', '')));
    $signatureProfiles = config('email-signatures.profiles', []);
    $senderProfile = $signatureProfiles[$senderEmail] ?? null;
    $signatureName = $senderProfile['name'] ?? ($settings->email_signature_name ?? null);
    $signaturePosition = !empty($senderProfile['position'] ?? null)
        ? $senderProfile['position']
        : ($settings->email_signature_position ?? null);
@endphp
<tr>
<td>
<table class="footer" align="center" width="600" cellpadding="0" cellspacing="0" role="presentation">
<tr>
<td class="content-cell" align="left">
@if (!empty($settings) && (!empty($signatureName) || !empty($signaturePosition)))
<p class="firm-meta" style="margin-bottom: 6px">Kind regards,</p>
@if (!empty($signatureName))
<p class="firm-name" style="margin-bottom: 2px">{{ $signatureName }}</p>
@endif
@if (!empty($signaturePosition))
<p class="firm-meta" style="margin-bottom: 10px">{{ $signaturePosition }}</p>
@endif
@endif
<p class="firm-name">{{ $settings->site_name ?? config('app.name') }}</p>
@if (!empty($senderEmail))
<p class="firm-meta"><a href="mailto:{{ $senderEmail }}">{{ $senderEmail }}</a></p>
@endif
@if (!empty($settings) && !empty($settings->office_address))
<p class="firm-meta">{{ $settings->office_address }}</p>
@endif
@if (!empty($settings) && !empty($settings->office_phone))
<p class="firm-meta"><a href="tel:{{ preg_replace('/[^0-9+]/', '', $settings->office_phone) }}">{{ $settings->office_phone }}</a></p>
@endif
@if (!empty($settings) && !empty($settings->contact_email) && strtolower($settings->contact_email) !== $senderEmail)
<p class="firm-meta">
<a href="mailto:{{ $settings->contact_email }}">{{ $settings->contact_email }}</a>
</p>
@endif
@if (!empty($settings) && !empty($settings->site_address))
<p class="firm-meta"><a href="{{ $settings->site_address }}">{{ $settings->site_address }}</a></p>
@endif
<hr class="footer-divider">
<p class="firm-meta">&copy; {{ date('Y') }} {{ $settings->site_name ?? config('app.name') }}. All rights reserved.</p>
<p class="confidentiality">
This message and any attachments are confidential and may be legally privileged.
If you are not the intended recipient, please notify the sender and delete this email.
</p>
</td>
</tr>
</table>
</td>
</tr>
