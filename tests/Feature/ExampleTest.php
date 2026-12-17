<?php

test('the homepage renders the Welcome Inertia page', function () {
    $this->get('/')
        ->assertInertia(fn ($page) => $page->component('Welcome'))
        ->assertSee('id="app"', false);
});
