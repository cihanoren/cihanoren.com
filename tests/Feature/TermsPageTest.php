<?php

it('shows the terms of service in English to guests', function () {
    $response = $this->withSession(['locale' => 'en'])->get('/terms');

    $response->assertOk();
    $response->assertSee('<title>Terms of Service — CihanÖren</title>', false);
    $response->assertSee('Terms of Service');
    $response->assertSee('28 December 2026');
    $response->assertSee('Data is handled as described in the Privacy Policy.');
    $this->assertGuest();
});

it('shows the terms of service in Turkish to guests', function () {
    $response = $this->withSession(['locale' => 'tr'])->get('/terms');

    $response->assertOk();
    $response->assertSee('<title>Hizmet Şartları — CihanÖren</title>', false);
    $response->assertSee('Hizmet Şartları');
    $response->assertSee('28 Aralık 2026');
    $response->assertSee('Veriler, Gizlilik Politikası&#039;nda açıklandığı şekilde işlenir.', false);
    $this->assertGuest();
});

it('does not link to the terms page from public pages', function (string $path) {
    $response = $this->get($path);

    $response->assertOk();
    $response->assertDontSee(url('/terms'), false);
    $response->assertDontSee('href="/terms"', false);
})->with(['/', '/contact', '/privacy']);

it('does not link to the privacy page from the terms page', function () {
    $response = $this->get('/terms');

    $response->assertOk();
    $response->assertDontSee(url('/privacy'), false);
    $response->assertDontSee('href="/privacy"', false);
});
