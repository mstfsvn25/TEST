<?php

class AuthMiddleware
{
    public static function handle(): void
    {
        if (!Auth::check()) {
            Helpers::redirect('/admin/login');
        }
    }
}
