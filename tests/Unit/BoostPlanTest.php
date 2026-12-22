<?php

namespace Tests\Unit;

use App\Models\BoostPlan;
use Tests\TestCase;

class BoostPlanTest extends TestCase
{
    public function test_plan_with_all_categories_enabled_accepts_any_selection_count(): void
    {
        $plan = new BoostPlan(['allowed_categories' => 0]);

        $this->assertTrue($plan->allowsAllCategories());
        $this->assertTrue($plan->canSelectCategories([1, 2, 3, 4]));
    }

    public function test_plan_with_specific_limit_rejects_more_than_allowed_categories(): void
    {
        $plan = new BoostPlan(['allowed_categories' => 3]);

        $this->assertFalse($plan->canSelectCategories([1, 2, 3, 4]));
        $this->assertTrue($plan->canSelectCategories([1, 2, 3]));
    }
}
