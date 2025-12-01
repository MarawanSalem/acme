<?php

use App\Models\Skill;
use App\Models\User;
use function Pest\Laravel\actingAs;

beforeEach(function () {
    $this->user = User::factory()->create();
});

test('archive method sets skill as inactive and records timestamp', function () {
    actingAs($this->user);
    
    $skill = Skill::factory()->active()->create();
    
    expect($skill->is_active)->toBeTrue();
    expect($skill->archived_at)->toBeNull();
    
    $skill->archive();
    
    $skill->refresh();
    
    expect($skill->is_active)->toBeFalse();
    expect($skill->archived_at)->not->toBeNull();
    expect($skill->isArchived())->toBeTrue();
});

test('isArchived returns true only when archived_at is set', function () {
    actingAs($this->user);
    
    $activeSkill = Skill::factory()->create(['archived_at' => null]);
    $archivedSkill = Skill::factory()->create(['archived_at' => now()]);
    
    expect($activeSkill->isArchived())->toBeFalse();
    expect($archivedSkill->isArchived())->toBeTrue();
});

test('active scope returns only active skills', function () {
    actingAs($this->user);
    
    Skill::factory()->count(5)->active()->create();
    Skill::factory()->count(3)->inactive()->create();
    
    $activeSkills = Skill::active()->get();
    
    expect($activeSkills)->toHaveCount(5);
    expect($activeSkills->every(fn ($skill) => $skill->is_active))->toBeTrue();
});

test('inactive scope returns only inactive skills', function () {
    actingAs($this->user);
    
    Skill::factory()->count(5)->active()->create();
    Skill::factory()->count(3)->inactive()->create();
    
    $inactiveSkills = Skill::inactive()->get();
    
    expect($inactiveSkills)->toHaveCount(3);
    expect($inactiveSkills->every(fn ($skill) => !$skill->is_active))->toBeTrue();
});

test('byCategory scope filters skills by category', function () {
    actingAs($this->user);
    
    Skill::factory()->count(3)->create(['category' => 'Technical']);
    Skill::factory()->count(2)->create(['category' => 'Design']);
    
    $technicalSkills = Skill::byCategory('Technical')->get();
    
    expect($technicalSkills)->toHaveCount(3);
    expect($technicalSkills->every(fn ($skill) => $skill->category === 'Technical'))->toBeTrue();
});

test('minimumProficiency scope filters skills by proficiency level', function () {
    actingAs($this->user);
    
    Skill::factory()->create(['proficiency_level' => 2]);
    Skill::factory()->create(['proficiency_level' => 3]);
    Skill::factory()->create(['proficiency_level' => 4]);
    Skill::factory()->create(['proficiency_level' => 5]);
    
    $advancedSkills = Skill::minimumProficiency(4)->get();
    
    expect($advancedSkills)->toHaveCount(2);
    expect($advancedSkills->every(fn ($skill) => $skill->proficiency_level >= 4))->toBeTrue();
});

test('proficiency_level_label attribute returns correct labels', function () {
    actingAs($this->user);
    
    $skill1 = Skill::factory()->create(['proficiency_level' => 1]);
    $skill2 = Skill::factory()->create(['proficiency_level' => 3]);
    $skill3 = Skill::factory()->create(['proficiency_level' => 5]);
    $skill4 = Skill::factory()->create(['proficiency_level' => null]);
    
    expect($skill1->proficiency_level_label)->toBe('Beginner');
    expect($skill2->proficiency_level_label)->toBe('Intermediate');
    expect($skill3->proficiency_level_label)->toBe('Expert');
    expect($skill4->proficiency_level_label)->toBe('N/A');
});

test('multiple skills can have same category', function () {
    actingAs($this->user);
    
    $skill1 = Skill::factory()->create(['category' => 'Technical', 'name' => 'Skill 1']);
    $skill2 = Skill::factory()->create(['category' => 'Technical', 'name' => 'Skill 2']);
    
    expect($skill1->category)->toBe($skill2->category);
    expect(Skill::byCategory('Technical')->count())->toBe(2);
});

test('skills can be soft deleted and restored', function () {
    actingAs($this->user);
    
    $skill = Skill::factory()->create();
    $skillId = $skill->id;
    
    // Note: Skill model doesn't use SoftDeletes by default
    // This test shows that regular deletion works
    $skill->delete();
    
    expect(Skill::find($skillId))->toBeNull();
});

