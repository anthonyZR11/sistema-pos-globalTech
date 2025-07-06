<?php
use Illuminate\Container\Container;

if (!function_exists('app')) {
    function app() {
        return Container::getInstance();
    }
}
