<?php

use Inertia\Testing\AssertableInertia;

it('stores the selected locale in the session', function () {
    $this->post('/locale', ['locale' => 'ro'])
        ->assertRedirect()
        ->assertSessionHas('locale', 'ro');
});

it('rejects an unsuported locale', function () {
    $this->post('/locale', ['locale' => 'de'])
        ->assertSessionHasErrors('locale');
});

it('shares the current locale and its translations', function () {
    $this->withSession(['locale' => 'ru'])
        ->get('/')
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Home')
            ->where('locale', 'ru')
            ->where('translations.Home', 'Главная')
            ->where('caseTitle', 'Дело №1: Смерть в оранжерее'));
});
