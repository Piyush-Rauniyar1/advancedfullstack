<?php

use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('can list all students via api', function () {
    Student::create([
        'name' => 'Alice Sharma',
        'email' => 'alice@example.com',
        'phone' => '9800000001',
        'address' => 'Biratnagar',
        'date_of_birth' => '2002-05-14',
    ]);

    Student::create([
        'name' => 'Bob Thapa',
        'email' => 'bob@example.com',
        'phone' => '9800000002',
    ]);

    $response = $this->getJson('/api/students');

    $response->assertOk()
        ->assertJsonCount(2, 'data')
        ->assertJsonStructure([
            'data' => [
                '*' => ['id', 'name', 'email', 'phone', 'address', 'date_of_birth', 'age', 'created_at', 'updated_at'],
            ],
        ]);
});

test('can create a student via api', function () {
    $payload = [
        'name' => 'Sita Rai',
        'email' => 'sita@example.com',
        'phone' => '9811111111',
        'address' => 'Kathmandu',
        'date_of_birth' => '2003-01-10',
    ];

    $response = $this->postJson('/api/students', $payload);

    $response->assertCreated()
        ->assertJsonPath('data.name', 'Sita Rai')
        ->assertJsonPath('data.email', 'sita@example.com')
        ->assertJsonPath('data.date_of_birth', '2003-01-10');

    $this->assertDatabaseHas('students', [
        'email' => 'sita@example.com',
        'phone' => '9811111111',
    ]);
});

test('validates student creation payload', function () {
    $response = $this->postJson('/api/students', [
        'name' => '',
        'email' => 'not-an-email',
    ]);

    $response->assertUnprocessable()
        ->assertJsonValidationErrors(['name', 'email', 'phone']);
});

test('can show a single student via api', function () {
    $student = Student::create([
        'name' => 'Hari Karki',
        'email' => 'hari@example.com',
        'phone' => '9822222222',
    ]);

    $response = $this->getJson("/api/students/{$student->id}");

    $response->assertOk()
        ->assertJsonPath('data.id', $student->id)
        ->assertJsonPath('data.name', 'Hari Karki');
});

test('returns 404 json when student is not found', function () {
    $this->getJson('/api/students/99999')
        ->assertNotFound();
});

test('can replace a student with put via api', function () {
    $student = Student::create([
        'name' => 'Old Name',
        'email' => 'old@example.com',
        'phone' => '9800000000',
    ]);

    $response = $this->putJson("/api/students/{$student->id}", [
        'name' => 'New Name',
        'email' => 'old@example.com',
        'phone' => '9833333333',
        'address' => 'Pokhara',
    ]);

    $response->assertOk()
        ->assertJsonPath('data.name', 'New Name')
        ->assertJsonPath('data.phone', '9833333333')
        ->assertJsonPath('data.address', 'Pokhara');
});

test('can partially update a student with patch via api', function () {
    $student = Student::create([
        'name' => 'Initial Name',
        'email' => 'initial@example.com',
        'phone' => '9800000003',
    ]);

    $response = $this->patchJson("/api/students/{$student->id}", [
        'phone' => '9844444444',
    ]);

    $response->assertOk()
        ->assertJsonPath('data.name', 'Initial Name')
        ->assertJsonPath('data.phone', '9844444444');
});

test('can delete a student via api', function () {
    $student = Student::create([
        'name' => 'Delete Me',
        'email' => 'delete@example.com',
        'phone' => '9855555555',
    ]);

    $this->deleteJson("/api/students/{$student->id}")
        ->assertNoContent();

    $this->assertDatabaseMissing('students', ['id' => $student->id]);
});
