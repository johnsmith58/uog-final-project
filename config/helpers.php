<?php

if (!function_exists('format_datetime')) {
    function format_datetime($datetime, $format = 'd M Y, h:i a', $timezone = null)
    {
        $timezone = $timezone ?? config('app.timezone');
        return optional($datetime)->timezone($timezone)->format($format);
    }
}
