<?php

use App\Models\CoachReview;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('the landing page renders successfully', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
    $response->assertSeeText('Rekomendasi Draft Pick');
    $response->assertSeeText('Mulai Draft');
    $response->assertSeeText('Admin');
    $response->assertSeeText('ANNUAL MAP CHANGES');
    $response->assertSeeText('FAQ');
    $response->assertSeeText('ULASAN');
    $response->assertSeeText('Tulis Ulasan');
});

test('coach can submit a review on landing page and it renders sanitized', function () {
    $response = $this->post('/reviews', [
        'reviewer_name' => '<b>Coach Test</b>',
        'reviewer_role' => 'Head Coach',
        'quote' => 'Sangat membantu saat simulasi draft pick 5v5 tim.',
    ]);

    $response->assertRedirect(route('landing') . '#coachReviewQuotesSection');

    $review = CoachReview::first();
    expect($review)->not->toBeNull()
        ->and($review->reviewer_name)->toBe('Coach Test')
        ->and($review->reviewer_role)->toBe('Head Coach')
        ->and($review->quote)->toBe('Sangat membantu saat simulasi draft pick 5v5 tim.');

    $this->get('/')
        ->assertStatus(200)
        ->assertSeeText('Coach Test')
        ->assertSeeText('Sangat membantu saat simulasi draft pick 5v5 tim.');
});

test('the homepage dashboard renders successfully', function () {
    $response = $this->get('/home');

    $response->assertStatus(200);
    $response->assertSee('DASHBOARD');
});

