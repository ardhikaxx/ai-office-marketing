<?php

test('guest visiting root is redirected to login screen', function () {
    $this->get('/')->assertRedirect(route('login'));
    $this->get('/login')->assertOk()->assertSee('AI OFFICE MARKETING');
});
