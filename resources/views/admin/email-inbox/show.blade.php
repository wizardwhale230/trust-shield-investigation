@extends('layouts.app')
@section('content')
@include('admin.topmenu') @include('admin.sidebar')
<div class="main-panel"><div class="content"><div class="page-inner">
    <a class="btn btn-outline-secondary mb-3" href="{{ route('admin.email-inbox.index', ['mailbox'=>$profile->email]) }}">← Back to Inbox</a><x-danger-alert/><x-success-alert/>
    <div class="card"><div class="card-header"><h3>{{ $email['subject'] ?: '(no subject)' }}</h3><div>From: {{ $email['from'] }}</div><small>{{ $email['date'] }}</small></div><div class="card-body"><pre style="white-space:pre-wrap;overflow-wrap:anywhere;font-family:inherit">{{ $email['body'] }}</pre></div></div>
    <div class="card mt-4"><div class="card-header"><h4>Reply</h4></div><div class="card-body"><form method="POST" action="{{ route('admin.email-inbox.reply', ['uid'=>$email['uid'], 'mailbox'=>$profile->email]) }}">@csrf<input type="hidden" name="mailbox" value="{{ $profile->email }}"><div class="form-group"><label>To</label><input class="form-control" type="email" name="to" value="{{ old('to', $email['from']) }}" required></div><div class="form-group"><label>Subject</label><input class="form-control" name="subject" value="{{ old('subject', 'Re: '.$email['subject']) }}" required></div><div class="form-group"><label>Message</label><textarea class="form-control" rows="8" name="message" required>{{ old('message') }}</textarea></div><button class="btn btn-primary">Send reply as {{ $profile->email }}</button></form></div></div>
</div></div></div>
@endsection
