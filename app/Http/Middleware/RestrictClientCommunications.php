<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RestrictClientCommunications
{
    public function handle(Request $request, Closure $next)
    {
        $admin = auth('admin')->user();
        if (!$admin || $admin->type !== 'Client Communications') {
            return $next($request);
        }

        if ($request->route()->getName() === 'admin.dashboard') {
            return redirect()->route('admin.email-inbox.index');
        }

        $allowed = [
            'admin.dashboard', 'emailservices', 'admin.email-inbox.index',
            'admin.email-inbox.show', 'admin.email-inbox.reply',
            'sendmailtooneuser', 'sendmailtoall',
            'admin.support-tickets.index', 'admin.support-tickets.show',
            'admin.support-tickets.reply', 'admin.support-tickets.status',
            'admin.cases', 'admin.cases.show', 'admin.cases.take',
            'admin.cases.status', 'admin.cases.addnote', 'admin.cases.document.download',
            'adminprofile', 'adminchangepassword', 'adminupdatepass',
            'upadprofile', 'changestyle', 'adminlogout',
        ];

        if (!in_array($request->route()->getName(), $allowed, true)) {
            return redirect()->route('admin.email-inbox.index');
        }

        return $next($request);
    }
}
