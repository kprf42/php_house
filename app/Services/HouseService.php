<?php

namespace App\Services;

use App\Models\House;

class HouseService
{
    public function create(array $data): House
    {
        return House::create($data);
    }

    public function update(House $house, array $data): House
    {
        $house->update($data);
        return $house;
    }

    public function delete(House $house): void
    {
        if ($house->bookings()->whereIn('status', ['pending', 'confirmed'])->exists()) {
            throw new \Exception('Нельзя удалить домик с активными бронированиями.');
        }
        $house->delete();
    }
}