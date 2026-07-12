<?php

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;

if (!function_exists('getModelClassName')) {
    function getModelClassName(Model $model)
    {
        return strtolower((new \ReflectionClass(get_class($model)))->getShortName());
    }
}

if (!function_exists('getClassName')) {
    function getClassName(Model $model)
    {
        return (new \ReflectionClass(get_class($model)))->getShortName();
    }
}

if (!function_exists('userHasPermission')) {
    function userHasPermission($permissions)
    {
        $userPermissions = Auth::user()->getAllPermissions()->pluck('name')->toArray();
        foreach ($permissions as $permission) {
            if (!in_array($permission, $userPermissions)) {
                return false;
            }
        }
        return true;
    }
}

if (!function_exists('characterLimit')) {
    function characterLimit(string $sentences, int $characterCount)
    {
        return Str::words($sentences, $characterCount, '...');
        return $limited;
    }
}

if (!function_exists('multiLangInputName')) {
    function multiLangInputName(string $langKey, string $inputName)
    {
        if($langKey == "en")
        {
            return $inputName;
        }
        return $langKey . "_" . $inputName;
    }
}

if (!function_exists('langTranform')) {
    function langTranform(string $langKey, string $inputName, $data)
    {
        if($langKey == "en")
        {
            return $data->{$inputName};
        }
        return $data->{"zh_" . $inputName} ?? $data->{$inputName};
    }
}

