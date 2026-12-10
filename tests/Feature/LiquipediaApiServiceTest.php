<?php

use App\Models\MatchDataset;
use App\Models\MatchGame;
use App\Services\LiquipediaApiService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('Liquipedia array payload and map values are stored as JSON strings', function () {
    $item = [
        'match2id' => 'array-map-match',
        'match2opponents' => [
            ['name' => 'Team Alpha'],
            ['name' => 'Team Beta'],
        ],
        'extradata' => [
            'mvp' => [
                'players' => [
                    '1' => ['name' => 'Player One', 'team' => 'Team Alpha'],
                ],
                'points' => 1,
            ],
        ],
        'match2games' => [
            [
                'game' => 1,
                'winner' => 1,
                'map' => ['name' => 'Healing Turtle', 'variant' => 'Night'],
                'team_1_picks' => ['Miya', 'Fanny'],
                'team_2_picks' => ['Tigreal', 'Nana'],
                'extradata' => [],
            ],
        ],
    ];

    app(LiquipediaApiService::class)->parseAndSaveMatchSeries($item);

    $dataset = MatchDataset::firstWhere('match_id', 'array-map-match');
    $game = MatchGame::firstWhere('match_id', 'array-map-match');

    expect(json_decode($dataset->raw_payload, true))->toBe($item)
        ->and(json_decode($dataset->series_mvp, true))->toBe($item['extradata']['mvp'])
        ->and(json_decode($dataset->map_summary, true))->toBe($item['match2games'][0]['map'])
        ->and(json_decode($game->map_type, true))->toBe($item['match2games'][0]['map']);
});

test('Liquipedia extradata mapmode is normalized to Title Case and Week 6 empty falls back to Standard Map', function () {
    $item = [
        'match2id' => 'MPLIDS18_MAP_TEST',
        'match2opponents' => [
            ['name' => 'Alter Ego', 'score' => 1],
            ['name' => 'ONIC', 'score' => 1],
        ],
        'extradata' => [],
        'match2games' => [
            [
                'match2gameid' => 1,
                'map' => '',
                'winner' => 1,
                'team_1_picks' => ['Paquito', 'Suyou', 'Zhuxin', 'Claude', 'Kalea'],
                'team_2_picks' => ['Belerick', 'Fanny', 'Pharsa', 'Moskov', 'Tigreal'],
                'extradata' => ['mapmode' => 'flying cloud'],
            ],
            [
                'match2gameid' => 2,
                'map' => '',
                'winner' => 2,
                'team_1_picks' => ['Paquito', 'Suyou', 'Zhuxin', 'Claude', 'Kalea'],
                'team_2_picks' => ['Belerick', 'Fanny', 'Pharsa', 'Moskov', 'Tigreal'],
                'extradata' => [],
            ],
        ],
    ];

    app(LiquipediaApiService::class)->parseAndSaveMatchSeries($item);

    $g1 = MatchGame::where('match_id', 'MPLIDS18_MAP_TEST')->where('game_number', 1)->first();
    $g2 = MatchGame::where('match_id', 'MPLIDS18_MAP_TEST')->where('game_number', 2)->first();

    expect($g1->map_type)->toBe('Flying Cloud')
        ->and($g2->map_type)->toBe('Standard Map');
});
