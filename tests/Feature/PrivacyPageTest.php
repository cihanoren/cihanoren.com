<?php

it('shows the privacy policy in English to guests', function () {
    $response = $this->withSession(['locale' => 'en'])->get('/privacy');

    $response->assertOk();
    $response->assertSee('<title>Privacy Policy — CihanÖren</title>', false);
    $response->assertSee('Privacy Policy');
    $response->assertSee('https://www.googleapis.com/auth/gmail.readonly');
    $response->assertSee('including the Limited Use requirements');
    $response->assertSee('Data is not shared with, sold or transferred to third parties, with one exception: job posting text');
    $response->assertSee('may be sent to an AI model provider solely to score fit');
    $response->assertSee('The app does not use Gmail data to train AI models, for advertising or for profiling.');
    $response->assertSee('https://developers.google.com/terms/api-services-user-data-policy', false);
    $response->assertDontSee(url('/terms'), false);
    $response->assertDontSee('href="/terms"', false);
    $this->assertGuest();
});

it('shows the privacy policy in Turkish to guests', function () {
    $response = $this->withSession(['locale' => 'tr'])->get('/privacy');

    $response->assertOk();
    $response->assertSee('<title>Gizlilik Politikası — CihanÖren</title>', false);
    $response->assertSee('Gizlilik Politikası');
    $response->assertSee('Veriler üçüncü taraflarla paylaşılmaz, satılmaz veya aktarılmaz; tek bir istisna vardır:');
    $response->assertSee('Uygulama Gmail verilerini yapay zekâ modellerini eğitmek, reklam veya profilleme amacıyla kullanmaz.');
    $this->assertGuest();
});

it('does not link to the privacy page from public pages', function (string $path) {
    $response = $this->get($path);

    $response->assertOk();
    $response->assertDontSee(url('/privacy'), false);
    $response->assertDontSee('href="/privacy"', false);
})->with(['/', '/contact']);
