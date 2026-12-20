@php
    $isLight = Auth('admin')->user()->dashboard_style === 'light';
    $text = $isLight ? 'dark' : 'light';
@endphp
@extends('layouts.app')

@section('styles')
    @parent
    <style>
        .admin-email-page .select2-container { width: 100% !important; max-width: 100%; }
        .admin-email-page .select2-selection--multiple {
            min-height: 48px;
            height: auto;
            padding: 5px 8px;
            border: 1px solid #cbd5e1;
        }
        .admin-email-page .select2-selection__rendered {
            display: flex !important;
            flex-wrap: wrap;
            gap: 4px;
            white-space: normal !important;
        }
        .admin-email-page .select2-selection__choice,
        .admin-email-page .select2-results__option {
            max-width: 100%;
            white-space: normal;
            overflow-wrap: anywhere;
            line-height: 1.4;
        }
        .admin-email-page .select2-selection__choice { padding: 5px 8px; }
        .admin-email-page .form-control { min-height: 44px; }
        .admin-email-page textarea.form-control { min-height: 190px; }
        .admin-email-page .recipient-summary { font-size: 1rem; font-weight: 600; }
        .admin-email-page .email-actions { display: flex; flex-wrap: wrap; gap: 12px; align-items: center; }
        .admin-email-page .btn { min-height: 44px; padding: 10px 18px; font-weight: 600; }
        .admin-email-page .breadcrumb { background: transparent; padding: 0; }
        .admin-email-page .breadcrumb a { text-decoration: underline; }
        @media (max-width: 575px) {
            .admin-email-page .email-actions .btn { width: 100%; }
            .admin-email-page .input-group { display: block; }
            .admin-email-page .input-group .form-control { width: 100%; margin-bottom: 8px; }
        }
    </style>
@endsection

@section('content')
    @include('admin.topmenu')
    @include('admin.sidebar')
    <div class="main-panel admin-email-page">
        <div class="content">
            <div class="page-inner">
                <nav aria-label="Breadcrumb" class="mb-3">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ url('/admin/dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Email services</li>
                    </ol>
                </nav>

                <div class="d-flex flex-wrap justify-content-between align-items-center mb-4" style="gap: 12px">
                    <div>
                        <h1 class="title1 text-{{ $text }} mb-1">Email services</h1>
                        <p class="text-muted mb-0">Compose and send a clear update to the right group of users.</p>
                    </div>
                    <a class="btn btn-outline-primary" href="{{ route('appsettingshow') }}">
                        <i class="fas fa-cog mr-1" aria-hidden="true"></i> Email settings
                    </a>
                </div>

                <x-danger-alert />
                <x-success-alert />

                <div class="card shadow-sm">
                    <div class="card-header">
                        <h2 class="card-title mb-1">Compose email</h2>
                        <p class="text-muted mb-0">Choose recipients, write your message, then review before sending.</p>
                    </div>
                    <div class="card-body">
                        <form method="post" action="{{ route('sendmailtoall') }}" id="admin-email-form">
                            @csrf

                            <div class="form-group">
                                <label for="from_email"><strong>Send from</strong></label>
                                <select name="from_email" id="from_email" class="form-control" required>
                                    @foreach ($emailSignatures as $signature)
                                        <option value="{{ $signature->email }}"
                                            {{ strtolower($signature->email) === strtolower($settings->emailfrom ?? '') ? 'selected' : '' }}>
                                            {{ $signature->name }}{{ $signature->position ? ' — ' . $signature->position : '' }} — {{ $signature->email }}
                                        </option>
                                    @endforeach
                                </select>
                                <small class="form-text text-muted">The selected mailbox’s signature is added automatically. Each mailbox needs valid SMTP credentials in Email settings.</small>
                            </div>

                            <div class="form-group">
                                <label for="category"><strong>Recipients</strong></label>
                                <select class="form-control" id="category" name="category" required>
                                    <option value="All">All users</option>
                                    <option value="No active plans">Users without an active plan</option>
                                    <option value="No deposit">Users without a deposit</option>
                                    <option value="Select Users">Choose individual users</option>
                                </select>
                                <small class="form-text text-muted">Selecting “All users” sends this email to every user account.</small>
                            </div>

                            <div class="form-group d-none" id="select-user-view">
                                <label for="showusers"><strong>Choose users</strong></label>
                                <select name="users[]" multiple class="form-control select2" id="showusers"
                                    data-placeholder="Search by name or email address" aria-describedby="recipient-count"></select>
                                <small class="form-text text-muted recipient-summary" id="recipient-count" aria-live="polite">
                                    <span id="numofusers">0</span> users selected
                                </small>
                                <div class="alert alert-danger d-none mt-2" role="alert" id="user-load-error">
                                    Could not load the user list. Please refresh and try again.
                                </div>
                            </div>

                            <div class="form-group">
                                <label><strong>Greeting</strong></label>
                                <div class="input-group">
                                    <input type="text" aria-label="Greeting" value="{{ old('greet', 'Hello') }}" name="greet" class="form-control">
                                    <input type="text" aria-label="Recipient title" value="{{ old('title', 'Investor') }}" name="title" class="form-control">
                                </div>
                                <small class="form-text text-muted">For example: “Hello Investor,”. The first field is the greeting; the second is the recipient label.</small>
                            </div>

                            <div class="form-group">
                                <label for="subject"><strong>Subject</strong></label>
                                <input type="text" id="subject" name="subject" class="form-control" value="{{ old('subject') }}"
                                    placeholder="Enter a short, descriptive subject" maxlength="255" required>
                            </div>

                            <div class="form-group">
                                <label for="message"><strong>Message</strong></label>
                                <textarea id="message" class="form-control ckeditor" name="message" rows="8"
                                    placeholder="Write your message here" required>{{ old('message') }}</textarea>
                            </div>

                            <div class="email-actions">
                                <button type="submit" class="btn btn-primary" id="send-email-button">
                                    <i class="fas fa-paper-plane mr-2" aria-hidden="true"></i> Send email
                                </button>
                                <span class="text-muted">Your configured email signature will be added automatically.</span>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const category = document.getElementById('category');
            const userPanel = document.getElementById('select-user-view');
            const usersSelect = document.getElementById('showusers');
            const countLabel = document.getElementById('numofusers');
            const loadError = document.getElementById('user-load-error');
            let usersLoaded = false;

            function updateCount() {
                countLabel.textContent = usersSelect.selectedOptions.length;
            }

            function showUserSelector() {
                const choosingUsers = category.value === 'Select Users';
                userPanel.classList.toggle('d-none', !choosingUsers);

                if (!choosingUsers || usersLoaded) return;

                fetch("{{ route('fetchusers') }}", { headers: { 'Accept': 'application/json' } })
                    .then(function (response) {
                        if (!response.ok) throw new Error('User list request failed');
                        return response.json();
                    })
                    .then(function (result) {
                        (result.data || []).forEach(function (user) {
                            const option = document.createElement('option');
                            option.value = user.id;
                            option.textContent = [user.name, user.email].filter(Boolean).join(' — ');
                            usersSelect.appendChild(option);
                        });
                        usersLoaded = true;
                        $('#showusers').trigger('change.select2');
                    })
                    .catch(function () {
                        loadError.classList.remove('d-none');
                    });
            }

            $('#showusers').select2({
                width: '100%',
                placeholder: usersSelect.dataset.placeholder,
                closeOnSelect: false
            }).on('change', updateCount);

            category.addEventListener('change', showUserSelector);
            showUserSelector();

            document.getElementById('admin-email-form').addEventListener('submit', function (event) {
                if (category.value === 'Select Users' && usersSelect.selectedOptions.length === 0) {
                    event.preventDefault();
                    window.alert('Choose at least one user before sending this email.');
                    return;
                }

                const audience = category.options[category.selectedIndex].text;
                if (!window.confirm('Send this email to: ' + audience + '?')) {
                    event.preventDefault();
                    return;
                }

                const button = document.getElementById('send-email-button');
                button.disabled = true;
                button.innerHTML = '<i class="fas fa-spinner fa-spin mr-2" aria-hidden="true"></i> Sending…';
            });
        }());
    </script>
@endsection

@section('scripts')
    @parent
    <script src="//cdn.ckeditor.com/4.16.2/standard/ckeditor.js"></script>
    <script>
        $(function () {
            $('.ckeditor').ckeditor();
        });
    </script>
@endsection
