<?php

namespace Database\Factories;
use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Invoice>
 */
class InvoiceFactory extends Factory
{

    public function definition(): array
    {
        $status = $this->faker->randomElement(['B' , 'P' , 'V']);

        return [
            'customer_id'=> Customer::factory(),
            'amount'=>$this->faker->numberBetween(200,20000),
            'status'=>$status,
            'billedDate'=>$status =='P'? $this->faker->dateTimeThisDecade() : NULL,
            'paidDate'=>$this->faker->dateTimeThisDecade(),
            
        ];
    }
}
