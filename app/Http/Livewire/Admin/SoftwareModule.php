<?php

namespace App\Http\Livewire\Admin;

use App\Models\Settings;
use App\Traits\PingServer;
use Livewire\Component;

class SoftwareModule extends Component
{
    use PingServer;

    public function render()
    {
        $settings = Settings::find(1);
        $modules = is_array($settings->modules ?? null) ? $settings->modules : [];
        $mod = array_merge([
            'investment' => 'true',
            'cryptoswap' => false,
        ], $modules);

        return view('livewire.admin.software-module', compact('mod'));
    }

    public function updateModule($module, $value)
    {
        $settings = Settings::find(1);
        if (!$settings) {
            return redirect()->route('appsettingshow')->with('message', 'Site settings are not available yet.');
        }

        if ($module == 'membership' or $module == 'signal') {

            $response = $this->fetctApi('/set-modules', [
                'value' => $value,
                'module' => $module
            ], 'POST');
            $info = json_decode($response);

            if ($response->failed() or $info->error) {
                return redirect()->route('appsettingshow')->with('message', $info->message);
            }
            if (!$info->error or $response->successful()) {
                $options = is_array($settings->modules) ? $settings->modules : [];
                $options[$module] = $value == 'true' ? true : false;
                $settings->modules = $options;
                $settings->save();
                return redirect()->route('appsettingshow')->with('success', $info->message);
            }
        } else {
            //save option
            $options = is_array($settings->modules) ? $settings->modules : [];
            $options[$module] = $value == 'true' ? true : false;
            $settings->modules = $options;
            $settings->save();
            return redirect()->route('appsettingshow')->with('success', 'Action Successful');
        }
    }
}
