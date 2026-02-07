<?php

class AccountController extends Controller
{
    public function index(): void
    {
        $this->view('site/account');
    }
}
