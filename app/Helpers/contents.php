<?php

use App\Models\Setting;

function getSettingValue($key)
{
    $setting =  Setting::where('key', $key)->first();
    if ($setting) {
        return $setting->value;
    }
    return null;
}

function storeValue($key, $value)
{
    $exists = Setting::where('key', $key)->first();
    if ($exists) {
        $exists->update([
            'value' => $value
        ]);
    } else {
        Setting::create([
            'key' => $key,
            'value' => $value ?? '',
        ]);
    }
}

