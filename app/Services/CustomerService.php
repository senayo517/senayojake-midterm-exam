<?php

namespace App\Services;

use App\Models\customer;
use Illuminate\Database\Eloquent\Collection;

class CustomerService
{
    public function all(): Collection
    {
        return customer::query()->withCount(['pawnedItems', 'pawnLoans'])->orderBy('customer_name')->get();
    }

    public function create(array $data): customer
    {
        return customer::create($data);
    }

    public function find(customer $customer): customer
    {
        return $customer->loadCount(['pawnedItems', 'pawnLoans']);
    }

    public function update(customer $customer, array $data): customer
    {
        $customer->update($data);

        return $customer->fresh()->loadCount(['pawnedItems', 'pawnLoans']);
    }

    public function delete(customer $customer): void
    {
        $customer->delete();
    }
}
