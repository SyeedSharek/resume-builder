<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ResignationLetter>
 */
class ResignationLetterFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $reasons = ['Career Growth', 'Better Opportunity', 'Personal Reasons', 'Relocation', 'Health Issues', 'Family Commitments'];
        
        return [
            'user_id' => User::factory(),
            'title' => $this->faker->randomElement([
                'Resignation Letter - Software Developer',
                'Resignation Letter - Marketing Manager',
                'Resignation Letter - Sales Executive',
                'Resignation Letter - HR Specialist',
                'Resignation Letter - Project Manager'
            ]),
            'company_name' => $this->faker->company(),
            'position' => $this->faker->jobTitle(),
            'manager_name' => $this->faker->name(),
            'last_working_day' => $this->faker->dateTimeBetween('+1 week', '+1 month'),
            'reason' => $this->faker->randomElement($reasons),
            'content' => $this->generateResignationContent(),
            'template_id' => 1,
            'is_active' => true,
        ];
    }
    
    private function generateResignationContent(): string
    {
        return "Dear [Manager Name],\n\nI am writing to formally notify you of my resignation from my position as [Your Position] at [Company Name]. My last day of work will be [Last Working Day].\n\nI have enjoyed working at [Company Name] and appreciate the opportunities for professional growth during my time here. I am committed to ensuring a smooth transition of my responsibilities.\n\nDuring my remaining time, I will do everything possible to wrap up my current projects and assist in training my replacement. Please let me know how I can help make this transition as seamless as possible.\n\nThank you for your understanding and support.\n\nSincerely,\n[Your Name]";
    }
}
