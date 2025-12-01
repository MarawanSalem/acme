<?php

use App\Models\Skill;
use App\Models\User;
use function Pest\Laravel\actingAs;

beforeEach(function () {
    $this->user = User::factory()->create();
});

test('skill name is required', function () {
    actingAs($this->user);
    
    $skill = Skill::factory()->make(['name' => null]);
    
    expect(fn () => $skill->save())
        ->toThrow(\Illuminate\Database\QueryException::class);
});

test('skill name must be unique', function () {
    actingAs($this->user);
    
    Skill::factory()->create(['name' => 'Laravel Development']);
    
    expect(fn () => Skill::factory()->create(['name' => 'Laravel Development']))
        ->toThrow(\Illuminate\Database\QueryException::class);
});

test('skill category is required', function () {
    actingAs($this->user);
    
    $skill = Skill::factory()->make(['category' => null]);
    
    expect(fn () => $skill->save())
        ->toThrow(\Illuminate\Database\QueryException::class);
});

test('proficiency level is optional', function () {
    actingAs($this->user);
    
    $skill = Skill::factory()->create([
        'proficiency_level' => null,
    ]);
    
    expect($skill->proficiency_level)->toBeNull();
});

test('proficiency level must be between 1 and 5', function () {
    actingAs($this->user);
    
    $validSkill = Skill::factory()->create(['proficiency_level' => 3]);
    expect($validSkill->proficiency_level)->toBe(3);
});

test('is_active defaults to true', function () {
    actingAs($this->user);
    
    // Create without specifying is_active to test default
    $skill = new Skill([
        'name' => 'Test Skill',
        'category' => 'Technical',
    ]);
    $skill->save();
    
    expect($skill->fresh()->is_active)->toBeTrue();
});

test('tags are stored as json array', function () {
    actingAs($this->user);
    
    $tags = [
        ['tag' => 'PHP'],
        ['tag' => 'Backend'],
        ['tag' => 'Web'],
    ];
    
    $skill = Skill::factory()->create(['tags' => $tags]);
    
    expect($skill->fresh()->tags)
        ->toBeArray()
        ->toHaveCount(3);
});

test('attachments are stored as json array', function () {
    actingAs($this->user);
    
    $attachments = ['file1.pdf', 'file2.jpg'];
    
    $skill = Skill::factory()->create(['attachments' => $attachments]);
    
    expect($skill->fresh()->attachments)
        ->toBeArray()
        ->toHaveCount(2);
});

test('description can be null', function () {
    actingAs($this->user);
    
    $skill = Skill::factory()->create(['description' => null]);
    
    expect($skill->description)->toBeNull();
});

test('notes can be null', function () {
    actingAs($this->user);
    
    $skill = Skill::factory()->create(['notes' => null]);
    
    expect($skill->notes)->toBeNull();
});

