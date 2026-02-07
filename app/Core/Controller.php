<?php

class Controller
{
    protected function view(string $path, array $data = []): void
    {
        View::render($path, $data);
    }

    protected function redirect(string $url): void
    {
        Helpers::redirect($url);
    }
}
