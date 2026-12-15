<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('course page loads with search input and results target', function () {
    $user = User::factory()->create(['role' => 'user']);
    $user->courses()->create([
        'name' => 'Laravel Fundamentals',
        'duration' => 10,
        'fee' => 150.00,
        'difficulty' => 'Easy',
        'is_active' => true,
    ]);

    $this->actingAs($user)
        ->get(route('courses.index'))
        ->assertOk()
        ->assertSee('id="course-search"', false)
        ->assertSee('id="course-results"', false)
        ->assertSee('name="csrf-token"', false)
        ->assertSee('Laravel Fundamentals');
});

test('searching courses returns matching courses and respects empty or non-matching queries', function () {
    $user = User::factory()->create(['role' => 'user']);
    $user->courses()->create([
        'name' => 'Laravel Mastery',
        'duration' => 12,
        'fee' => 200.00,
        'difficulty' => 'Medium',
        'is_active' => true,
    ]);
    $user->courses()->create([
        'name' => 'React Essentials',
        'duration' => 8,
        'fee' => 120.00,
        'difficulty' => 'Easy',
        'is_active' => true,
    ]);

    $this->actingAs($user)
        ->getJson(route('courses.search', ['search' => 'Laravel']))
        ->assertOk()
        ->assertJsonCount(1)
        ->assertJsonFragment(['name' => 'Laravel Mastery'])
        ->assertJsonMissing(['name' => 'React Essentials']);

    $this->actingAs($user)
        ->getJson(route('courses.search', ['search' => 'NonExistentCourseXYZ']))
        ->assertOk()
        ->assertExactJson([]);

    $this->actingAs($user)
        ->getJson(route('courses.search', ['search' => '']))
        ->assertOk()
        ->assertJsonCount(2);
});

test('normal users cannot search another users courses while admins can search all courses', function () {
    $owner = User::factory()->create(['role' => 'user']);
    $otherUser = User::factory()->create(['role' => 'user']);
    $admin = User::factory()->create(['role' => 'admin']);

    $owner->courses()->create([
        'name' => 'Laravel Owner Course',
        'duration' => 10,
        'fee' => 100.00,
        'difficulty' => 'Medium',
        'is_active' => true,
    ]);

    $otherUser->courses()->create([
        'name' => 'Laravel Other Course',
        'duration' => 14,
        'fee' => 250.00,
        'difficulty' => 'Hard',
        'is_active' => true,
    ]);

    $this->actingAs($owner)
        ->getJson(route('courses.search', ['search' => 'Laravel']))
        ->assertOk()
        ->assertJsonCount(1)
        ->assertJsonFragment(['name' => 'Laravel Owner Course'])
        ->assertJsonMissing(['name' => 'Laravel Other Course']);

    $this->actingAs($admin)
        ->getJson(route('courses.search', ['search' => 'Laravel']))
        ->assertOk()
        ->assertJsonCount(2)
        ->assertJsonFragment(['name' => 'Laravel Owner Course'])
        ->assertJsonFragment(['name' => 'Laravel Other Course']);
});

test('unauthenticated users cannot access course search endpoint', function () {
    $this->getJson(route('courses.search', ['search' => 'Laravel']))
        ->assertUnauthorized();
});
