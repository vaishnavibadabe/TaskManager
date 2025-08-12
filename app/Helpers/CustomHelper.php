<?php
use Illuminate\Support\Facades\Auth;

if(!function_exists('userHasRole')){
    function userHasRole(...$roles){ 
        $userRole = optional(Auth::user()->role)->name;

        if (!$userRole) {
            return false;
        }

        return in_array(strtolower($userRole), array_map('strtolower', $roles));
    }
}
?>