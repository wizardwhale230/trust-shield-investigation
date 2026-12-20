@component('mail::message')
# {{ $salutaion ?: 'Hello' }} {{ $recipient }},

@if ($attachment != null)
<div style="text-align:center;">
<img src="{{ $message->embed(asset('storage/'. $attachment)) }}" alt="">
</div>
@endif

{!! $body !!}

@if (!empty($url))
@component('mail::button', ['url' => $url])
Open Dashboard
@endcomponent
@endif

@if (!empty($senderProfile) || ($settings && ($settings->office_address || $settings->office_phone || $settings->logo)))
<hr>
<table role="presentation" cellpadding="0" cellspacing="0" style="border:0;border-collapse:collapse">
    <tr>
        @if ($settings && $settings->logo)
        <td style="padding:0 14px 0 0;vertical-align:top"><img src="{{ asset('storage/' . $settings->logo) }}" alt="{{ $settings->site_name ?? 'Company logo' }}" width="72" style="max-width:72px;height:auto"></td>
        @endif
        <td style="vertical-align:top">
            <strong>{{ $senderProfile->name ?? ($settings->email_signature_name ?? $settings->emailfromname ?? $settings->site_name ?? '') }}</strong><br>
            @if (!empty($senderProfile->position ?? $settings->email_signature_position)){{ $senderProfile->position ?? $settings->email_signature_position }}<br>@endif
            @if (!empty($senderProfile->email ?? $settings->emailfrom)){{ $senderProfile->email ?? $settings->emailfrom }}<br>@endif
            @if ($settings && $settings->office_phone){{ $settings->office_phone }}<br>@endif
            @if ($settings && $settings->office_address){{ $settings->office_address }}@endif
        </td>
    </tr>
</table>
@endif

@endcomponent
