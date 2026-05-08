<?php

use Database\Seeders\LinkSeeder;
use App\Models\Link;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('database seeder creates five links', function () {
    // 1. Run the seeder directly
    $this->seed(LinkSeeder::class);

    // 2. Assert that the count matches your expectation
    // If your LinkSeeder creates 5 links, use 5 here.
    expect(Link::count())->toBe(5);
});

test('factory can create a link', function () {
    $link = Link::factory()->create();
    
    expect($link->short_code)->not->toBeEmpty();
});