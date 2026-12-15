<?php

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('student index page loads without rendering student rows in blade', function () {
    $user = User::factory()->create();
    Student::create([
        'name' => 'Initial Hidden Student',
        'email' => 'hidden@example.com',
        'phone' => '9800000001',
    ]);

    $this->actingAs($user)
        ->get(route('students.index'))
        ->assertOk()
        ->assertSee('id="student-table-body"', false)
        ->assertSee('id="student-search"', false)
        ->assertSee('id="student-previous"', false)
        ->assertSee('id="student-next"', false)
        ->assertDontSee('Initial Hidden Student');
});

test('students data endpoint paginates 10 students per page and supports page navigation', function () {
    $user = User::factory()->create();

    for ($i = 1; $i <= 23; $i++) {
        Student::create([
            'name' => "Student {$i}",
            'email' => "student{$i}@example.com",
            'phone' => '98000000'.str_pad((string) $i, 2, '0', STR_PAD_LEFT),
        ]);
    }

    $pageOne = $this->actingAs($user)
        ->getJson(route('students.data', ['page' => 1]))
        ->assertOk()
        ->assertJsonPath('current_page', 1)
        ->assertJsonPath('last_page', 3);

    expect($pageOne->json('students'))->toHaveCount(10);

    $pageThree = $this->actingAs($user)
        ->getJson(route('students.data', ['page' => 3]))
        ->assertOk()
        ->assertJsonPath('current_page', 3)
        ->assertJsonPath('last_page', 3);

    expect($pageThree->json('students'))->toHaveCount(3);
});

test('students data endpoint filters by search term and resets pagination totals', function () {
    $user = User::factory()->create();

    for ($i = 1; $i <= 12; $i++) {
        Student::create([
            'name' => "Other Person {$i}",
            'email' => "other{$i}@example.com",
            'phone' => '98100000'.str_pad((string) $i, 2, '0', STR_PAD_LEFT),
        ]);
    }

    Student::create([
        'name' => 'John Doe',
        'email' => 'john@example.com',
        'phone' => '9899999991',
    ]);

    $this->actingAs($user)
        ->getJson(route('students.data', ['search' => 'John', 'page' => 1]))
        ->assertOk()
        ->assertJsonPath('current_page', 1)
        ->assertJsonPath('last_page', 1)
        ->assertJsonCount(1, 'students')
        ->assertJsonFragment(['name' => 'John Doe']);

    $this->actingAs($user)
        ->getJson(route('students.data', ['search' => 'NoMatchStudentXYZ', 'page' => 1]))
        ->assertOk()
        ->assertJsonPath('current_page', 1)
        ->assertJsonPath('last_page', 1)
        ->assertJsonCount(0, 'students');
});

test('unauthenticated users cannot access students data endpoint', function () {
    $this->getJson(route('students.data'))
        ->assertUnauthorized();
});
