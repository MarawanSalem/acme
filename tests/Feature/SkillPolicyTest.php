<?php

use App\Models\Skill;
use App\Models\User;
use App\Policies\SkillPolicy;
use function Pest\Laravel\actingAs;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->policy = new SkillPolicy();
});

test('authenticated users can view any skills', function () {
    actingAs($this->user);
    
    $canViewAny = $this->policy->viewAny($this->user);
    
    expect($canViewAny)->toBeTrue();
});

test('authenticated users can view individual skills', function () {
    actingAs($this->user);
    
    $skill = Skill::factory()->create();
    
    $canView = $this->policy->view($this->user, $skill);
    
    expect($canView)->toBeTrue();
});

test('authenticated users can create skills', function () {
    actingAs($this->user);
    
    $canCreate = $this->policy->create($this->user);
    
    expect($canCreate)->toBeTrue();
});

test('authenticated users can update skills', function () {
    actingAs($this->user);
    
    $skill = Skill::factory()->create();
    
    $canUpdate = $this->policy->update($this->user, $skill);
    
    expect($canUpdate)->toBeTrue();
});

test('users cannot delete active skills', function () {
    actingAs($this->user);
    
    $activeSkill = Skill::factory()->active()->create();
    
    $canDelete = $this->policy->delete($this->user, $activeSkill);
    
    expect($canDelete)->toBeFalse();
});

test('users can delete inactive skills', function () {
    actingAs($this->user);
    
    $inactiveSkill = Skill::factory()->inactive()->create();
    
    $canDelete = $this->policy->delete($this->user, $inactiveSkill);
    
    expect($canDelete)->toBeTrue();
});

test('users can only archive active non-archived skills', function () {
    actingAs($this->user);
    
    $activeSkill = Skill::factory()->active()->create(['archived_at' => null]);
    $inactiveSkill = Skill::factory()->inactive()->create(['archived_at' => null]);
    $archivedSkill = Skill::factory()->create(['archived_at' => now()]);
    
    expect($this->policy->archive($this->user, $activeSkill))->toBeTrue();
    expect($this->policy->archive($this->user, $inactiveSkill))->toBeFalse();
    expect($this->policy->archive($this->user, $archivedSkill))->toBeFalse();
});

test('users can force delete only archived skills', function () {
    actingAs($this->user);
    
    $archivedSkill = Skill::factory()->archived()->create();
    $nonArchivedSkill = Skill::factory()->create(['archived_at' => null]);
    
    expect($this->policy->forceDelete($this->user, $archivedSkill))->toBeTrue();
    expect($this->policy->forceDelete($this->user, $nonArchivedSkill))->toBeFalse();
});

test('policy prevents deleting skills that are both active and archived', function () {
    actingAs($this->user);
    
    // This is an edge case - a skill that's somehow both active and archived
    $skill = Skill::factory()->create([
        'is_active' => true,
        'archived_at' => now(),
    ]);
    
    // Should not be deletable because it's active
    $canDelete = $this->policy->delete($this->user, $skill);
    
    expect($canDelete)->toBeFalse();
});

test('users can restore skills', function () {
    actingAs($this->user);
    
    $skill = Skill::factory()->create();
    
    $canRestore = $this->policy->restore($this->user, $skill);
    
    expect($canRestore)->toBeTrue();
});

