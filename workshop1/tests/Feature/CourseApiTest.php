<?php

use App\Models\Course;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('can list all courses via api', function () {
    Course::create([
        'name' => 'Laravel REST APIs',
        'description' => 'Build RESTful services',
        'duration' => 12,
        'fee' => 199.99,
        'difficulty' => 'Medium',
        'is_active' => true,
    ]);

    $response = $this->getJson('/api/courses');

    $response->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonStructure([
            'data' => [
                '*' => ['id', 'name', 'description', 'duration', 'fee', 'difficulty', 'is_active', 'created_at', 'updated_at'],
            ],
        ]);
});

test('can create a course via api', function () {
    $payload = [
        'name' => 'Advanced Full Stack',
        'description' => '6CS056 module',
        'duration' => 24,
        'fee' => 350.50,
        'difficulty' => 'Hard',
    ];

    $response = $this->postJson('/api/courses', $payload);

    $response->assertCreated()
        ->assertJsonPath('data.name', 'Advanced Full Stack')
        ->assertJsonPath('data.difficulty', 'Hard')
        ->assertJsonPath('data.is_active', true);

    $this->assertDatabaseHas('courses', [
        'name' => 'Advanced Full Stack',
        'duration' => 24,
    ]);
});

test('validates course creation payload', function () {
    $response = $this->postJson('/api/courses', [
        'name' => '',
        'duration' => 0,
        'fee' => -5,
        'difficulty' => 'Expert',
    ]);

    $response->assertUnprocessable()
        ->assertJsonValidationErrors(['name', 'duration', 'fee', 'difficulty']);
});

test('can show a single course via api', function () {
    $course = Course::create([
        'name' => 'Web Basics',
        'duration' => 6,
        'fee' => 99.00,
        'difficulty' => 'Easy',
        'is_active' => true,
    ]);

    $response = $this->getJson("/api/courses/{$course->id}");

    $response->assertOk()
        ->assertJsonPath('data.id', $course->id)
        ->assertJsonPath('data.name', 'Web Basics');
});

test('returns 404 json when course is not found', function () {
    $this->getJson('/api/courses/99999')
        ->assertNotFound();
});

test('can replace a course with put via api', function () {
    $course = Course::create([
        'name' => 'Old Course',
        'duration' => 8,
        'fee' => 100.00,
        'difficulty' => 'Easy',
        'is_active' => true,
    ]);

    $response = $this->putJson("/api/courses/{$course->id}", [
        'name' => 'Updated Course',
        'description' => 'Updated description',
        'duration' => 16,
        'fee' => 250.00,
        'difficulty' => 'Medium',
        'is_active' => false,
    ]);

    $response->assertOk()
        ->assertJsonPath('data.name', 'Updated Course')
        ->assertJsonPath('data.difficulty', 'Medium')
        ->assertJsonPath('data.is_active', false);
});

test('can partially update a course with patch via api', function () {
    $course = Course::create([
        'name' => 'Patch Course',
        'duration' => 10,
        'fee' => 150.00,
        'difficulty' => 'Easy',
        'is_active' => true,
    ]);

    $response = $this->patchJson("/api/courses/{$course->id}", [
        'is_active' => false,
    ]);

    $response->assertOk()
        ->assertJsonPath('data.name', 'Patch Course')
        ->assertJsonPath('data.is_active', false);
});

test('can delete a course via api', function () {
    $course = Course::create([
        'name' => 'Remove Course',
        'duration' => 4,
        'fee' => 50.00,
        'difficulty' => 'Easy',
        'is_active' => true,
    ]);

    $this->deleteJson("/api/courses/{$course->id}")
        ->assertNoContent();

    $this->assertDatabaseMissing('courses', ['id' => $course->id]);
});
