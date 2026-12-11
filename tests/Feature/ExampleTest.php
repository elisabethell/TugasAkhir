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
    $response->assertSeeText('ABSEN DULU');
    $response->assertDontSeeText('Masukanmu langsung ditampilkan pada halaman ini!');
    $response->assertSeeText('List yang Udah Absen');
    $response->assertSeeText('Kirim & Absen');
});

test('coach can submit a review on landing page via form and ajax without rating', function () {
    $response = $this->post('/reviews', [
        'reviewer_name' => '<b>Coach Test</b>',
        'reviewer_role' => 'Ex Proplayer',
        'quote' => 'Sangat membantu saat simulasi draft pick 5v5 tim.',
    ]);

    $response->assertRedirect(route('landing') . '#absenDuluSection');

    $review = CoachReview::first();
    expect($review)->not->toBeNull()
        ->and($review->reviewer_name)->toBe('Coach Test')
        ->and($review->reviewer_role)->toBe('Ex Proplayer')
        ->and($review->quote)->toBe('Sangat membantu saat simulasi draft pick 5v5 tim.');

    $ajaxResponse = $this->postJson('/reviews', [
        'reviewer_name' => 'Coach Zeys',
        'reviewer_role' => 'Head Coach',
        'quote' => 'Hadir!',
    ]);

    $ajaxResponse->assertStatus(201)->assertJson([
        'status' => 'success',
        'review' => [
            'author' => 'Coach Zeys',
            'role'   => 'Head Coach',
            'quote'  => 'Hadir!',
            'isUser' => true,
        ],
    ]);

    $this->get('/')
        ->assertStatus(200)
        ->assertSee('Coach Test')
        ->assertSee('Coach Zeys');
});

test('the homepage dashboard renders successfully', function () {
    $response = $this->get('/home');

    $response->assertStatus(200);
    $response->assertSee('DASHBOARD');
});

