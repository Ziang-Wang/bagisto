<?php

namespace Webkul\Shop\Tests\Concerns;

use Webkul\Customer\Contracts\Customer as CustomerContract;
use Webkul\Faker\Helpers\Customer as CustomerFaker;
use Webkul\Faker\Helpers\Product as ProductFaker;
use Webkul\Product\Models\Product;

trait ShopTestBench
{
    /**
     * Login as customer.
     */
    public function loginAsCustomer(?CustomerContract $customer = null): CustomerContract
    {
        $customer = $customer ?? (new CustomerFaker)->factory()->create();

        $this->actingAs($customer);

        return $customer;
    }

    /**
     * Create a sellable simple product, with the attribute values given replacing the generated ones.
     */
    public function createSimpleProduct(array $attributeValues = []): Product
    {
        return (new ProductFaker(['attribute_value' => $attributeValues]))
            ->getSimpleProductFactory()
            ->create()
            ->fresh();
    }
}
