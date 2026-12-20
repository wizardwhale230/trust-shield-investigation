@extends('layouts.app')
@section('content')
@include('admin.topmenu') @include('admin.sidebar')
<div class="main-panel"><div class="content"><div class="page-inner">
    <div class="d-flex justify-content-between align-items-center mb-4"><div><h1>Mailbox Inbox</h1><p>Read and reply to email received by your company mailboxes.</p></div><a class="btn btn-outline-primary" href="{{ route('emailservices') }}">Mailbox Settings</a></div>
    <x-danger-alert/><x-success-alert/>
    <form method="GET" class="form-inline mb-3"><label for="mailbox" class="mr-2">Mailbox</label><select id="mailbox" name="mailbox" class="form-control mr-2" onchange="this.form.submit()">@foreach($profiles as $item)<option value="{{ $item->email }}" {{ $profile && $profile->email === $item->email ? 'selected' : '' }}>{{ $item->name }} ({{ $item->email }})</option>@endforeach</select><noscript><button class="btn btn-primary">Open</button></noscript></form>
    @if($error)<div class="alert alert-danger">{{ $error }}</div>@elseif(!$profile || !$profile->smtp_password)<div class="alert alert-warning">Save this mailbox password in App Settings → Email to connect its inbox.</div>@else
    <div class="card"><div class="card-header"><h4 class="mb-0">Inbox — {{ $profile->email }}</h4></div><div class="table-responsive"><table class="table table-hover mb-0"><thead><tr><th>From</th><th>Subject</th><th>Received</th><th></th></tr></thead><tbody>
    @forelse($messages as $message)<tr><td>{{ (string)$message->getFrom() }}</td><td>{{ (string)$message->getSubject() }}</td><td>{{ (string)$message->getDate() }}</td><td><a class="btn btn-sm btn-primary" href="{{ route('admin.email-inbox.show', ['uid'=>$message->getUid(), 'mailbox'=>$profile->email]) }}">Read / Reply</a></td></tr>@empty<tr><td colspan="4" class="text-center py-4">No messages found.</td></tr>@endforelse
    </tbody></table></div></div>
    <div class="mt-3">@if((int)request('page',1)>1)<a class="btn btn-outline-secondary" href="{{ request()->fullUrlWithQuery(['page'=>(int)request('page',1)-1]) }}">Newer</a>@endif <a class="btn btn-outline-secondary" href="{{ request()->fullUrlWithQuery(['page'=>(int)request('page',1)+1]) }}">Older</a></div>
    @endif
</div></div></div>
@endsection
