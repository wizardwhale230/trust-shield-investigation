<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agent;
use App\Models\User;
use Illuminate\Http\Request;

class LogicController extends Controller
{
    public function addagent(Request $request)
    {
        $data = $request->validate([
            'user' => 'required|exists:users,id|unique:agents,agent',
            'referred_users' => 'nullable|integer|min:0',
        ]);

        $agent = new Agent();
        $agent->agent = $data['user'];
        $agent->total_refered = (string) ($data['referred_users'] ?? 0);
        $agent->total_activated = '0';
        $agent->earnings = '0';
        $agent->save();

        return redirect()->route('agents')->with('success', 'Agent added successfully.');
    }

    public function viewagent($agent)
    {
        $user = User::findOrFail($agent);

        return view('admin.viewagent', [
            'title' => 'Agent record',
            'agent' => $user,
            'ag_r' => User::where('ref_by', $agent)->get(),
        ]);
    }

    public function delagent($id)
    {
        Agent::findOrFail($id)->delete();

        return redirect()->route('agents')->with('success', 'Agent removed successfully.');
    }
}
