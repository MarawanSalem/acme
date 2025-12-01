<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Skill>
 */
class SkillFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categories = ['Technical', 'Soft Skills', 'Management', 'Design', 'Communication'];
        $category = $this->faker->randomElement($categories);
        
        $skillNames = [
            'Technical' => ['Laravel Development', 'Vue.js', 'React', 'PHP Programming', 'Database Design', 'API Development', 'Docker', 'Kubernetes', 'AWS', 'DevOps'],
            'Soft Skills' => ['Team Leadership', 'Problem Solving', 'Critical Thinking', 'Adaptability', 'Time Management', 'Communication', 'Collaboration', 'Creativity'],
            'Management' => ['Project Management', 'Agile Methodology', 'Scrum Master', 'Resource Planning', 'Risk Management', 'Stakeholder Management'],
            'Design' => ['UI/UX Design', 'Graphic Design', 'Prototyping', 'Wireframing', 'Adobe XD', 'Figma', 'User Research'],
            'Communication' => ['Public Speaking', 'Technical Writing', 'Presentation Skills', 'Negotiation', 'Active Listening', 'Conflict Resolution'],
        ];
        
        $tags = [
            'Technical' => [['tag' => 'Backend'], ['tag' => 'Frontend'], ['tag' => 'Full Stack'], ['tag' => 'Cloud'], ['tag' => 'DevOps']],
            'Soft Skills' => [['tag' => 'Leadership'], ['tag' => 'Teamwork'], ['tag' => 'Personal Development']],
            'Management' => [['tag' => 'PM'], ['tag' => 'Agile'], ['tag' => 'Leadership']],
            'Design' => [['tag' => 'UI'], ['tag' => 'UX'], ['tag' => 'Visual']],
            'Communication' => [['tag' => 'Verbal'], ['tag' => 'Written'], ['tag' => 'Interpersonal']],
        ];
        
        $skillName = $this->faker->randomElement($skillNames[$category] ?? ['Generic Skill']);
        $isActive = $this->faker->boolean(80);
        
        return [
            'name' => $skillName . ' ' . $this->faker->unique()->numberBetween(1, 1000),
            'category' => $category,
            'proficiency_level' => $category === 'Technical' ? $this->faker->numberBetween(1, 5) : null,
            'is_active' => $isActive,
            'description' => $this->faker->paragraphs(3, true),
            'attachments' => [],
            'tags' => $this->faker->randomElements($tags[$category] ?? [], min(count($tags[$category] ?? []), $this->faker->numberBetween(1, 3))),
            'notes' => $this->faker->optional(0.7)->text(500),
            'archived_at' => !$isActive && $this->faker->boolean(30) ? $this->faker->dateTimeBetween('-1 month', 'now') : null,
        ];
    }
    
    /**
     * Indicate that the skill is active.
     */
    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => true,
            'archived_at' => null,
        ]);
    }
    
    /**
     * Indicate that the skill is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
    
    /**
     * Indicate that the skill is archived.
     */
    public function archived(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
            'archived_at' => $this->faker->dateTimeBetween('-6 months', 'now'),
        ]);
    }
    
    /**
     * Indicate that the skill is technical.
     */
    public function technical(): static
    {
        return $this->state(fn (array $attributes) => [
            'category' => 'Technical',
            'proficiency_level' => $this->faker->numberBetween(1, 5),
        ]);
    }
}
