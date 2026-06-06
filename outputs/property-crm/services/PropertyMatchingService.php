<?php

final class PropertyMatchingService
{
    public static function calculate(array $customer, array $property): int
    {
        $points = 0;
        $total = 0;

        $total += 30;
        if ((float) $property['price'] >= (float) $customer['budget_min'] && (float) $property['price'] <= (float) $customer['budget_max']) {
            $points += 30;
        }

        foreach (['property_type' => 20, 'bedrooms' => 15] as $field => $weight) {
            $total += $weight;
            if (!empty($customer[$field]) && (string) $customer[$field] === (string) $property[$field]) {
                $points += $weight;
            }
        }

        $total += 25;
        if (!empty($customer['preferred_locations']) && str_contains(strtolower($customer['preferred_locations']), strtolower($property['location']))) {
            $points += 25;
        }

        $total += 10;
        if (!empty($customer['amenities']) && !empty($property['amenities'])) {
            $points += 10;
        }

        return (int) round(($points / max($total, 1)) * 100);
    }
}
