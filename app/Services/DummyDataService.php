<?php

namespace App\Services;

class DummyDataService
{
    public static function getDummyVehicles()
    {
        return [
            (object)[
                'id' => 1,
                'make' => 'Toyota',
                'model' => 'Camry',
                'year' => 2024,
                'price' => 32000,
                'mileage' => 15000,
                'color' => 'Silver',
                'transmission' => 'automatic',
                'fuel_type' => 'petrol',
                'description' => 'Well-maintained Toyota Camry with excellent fuel economy and reliability. Perfect for daily commuting.',
                'image' => null,
                'vin' => '4T1B11HK5JU123456',
                'status' => 'available',
            ],
            (object)[
                'id' => 2,
                'make' => 'Honda',
                'model' => 'Civic',
                'year' => 2023,
                'price' => 28000,
                'mileage' => 22000,
                'color' => 'Blue',
                'transmission' => 'automatic',
                'fuel_type' => 'petrol',
                'description' => 'Sporty Honda Civic with modern features and great performance. Low mileage and clean history.',
                'image' => 'vehicles/honda.png',
                'vin' => '2HGFC2F59MH123456',
                'status' => 'available',
            ],
            (object)[
                'id' => 3,
                'make' => 'Tesla',
                'model' => 'Model 3',
                'year' => 2024,
                'price' => 45000,
                'mileage' => 8000,
                'color' => 'White',
                'transmission' => 'automatic',
                'fuel_type' => 'electric',
                'description' => 'Premium electric vehicle with autopilot, long range battery, and cutting-edge technology.',
                'image' => 'vehicles/tesla.png',
                'vin' => '5YJ3E1EA1KF123456',
                'status' => 'available',
            ],
            (object)[
                'id' => 4,
                'make' => 'Ford',
                'model' => 'F-150',
                'year' => 2023,
                'price' => 52000,
                'mileage' => 18000,
                'color' => 'Black',
                'transmission' => 'automatic',
                'fuel_type' => 'petrol',
                'description' => 'Powerful Ford F-150 pickup truck. Perfect for work or adventure with excellent towing capacity.',
                'image' => 'vehicles/ford.png',
                'vin' => '1FTFW1E85NF123456',
                'status' => 'available',
            ],
            (object)[
                'id' => 5,
                'make' => 'BMW',
                'model' => '3 Series',
                'year' => 2024,
                'price' => 48000,
                'mileage' => 12000,
                'color' => 'Gray',
                'transmission' => 'automatic',
                'fuel_type' => 'petrol',
                'description' => 'Luxury sports sedan with premium interior, advanced safety features, and dynamic driving experience.',
                'image' => 'vehicles/bmw.png',
                'vin' => 'WBA8E9G51JN123456',
                'status' => 'available',
            ],
            (object)[
                'id' => 6,
                'make' => 'Mercedes-Benz',
                'model' => 'C-Class',
                'year' => 2023,
                'price' => 51000,
                'mileage' => 16000,
                'color' => 'Silver',
                'transmission' => 'automatic',
                'fuel_type' => 'petrol',
                'description' => 'Elegant Mercedes-Benz C-Class with luxury appointments and sophisticated styling.',
                'image' => 'vehicles/mercedes.png',
                'vin' => 'WDDWF4JB7JR123456',
                'status' => 'available',
            ],
            (object)[
                'id' => 7,
                'make' => 'Audi',
                'model' => 'A4',
                'year' => 2024,
                'price' => 46000,
                'mileage' => 9000,
                'color' => 'Black',
                'transmission' => 'automatic',
                'fuel_type' => 'petrol',
                'description' => 'Premium Audi A4 with Quattro all-wheel drive and advanced technology package.',
                'image' => 'vehicles/audi.png',
                'vin' => 'WAUFFAFL6JN123456',
                'status' => 'available',
            ],
            (object)[
                'id' => 8,
                'make' => 'Chevrolet',
                'model' => 'Silverado',
                'year' => 2023,
                'price' => 49000,
                'mileage' => 20000,
                'color' => 'Red',
                'transmission' => 'automatic',
                'fuel_type' => 'petrol',
                'description' => 'Dependable Chevrolet Silverado with powerful engine and spacious cabin.',
                'image' => 'vehicles/chevy.png',
                'vin' => '1GCUYEED0NZ123456',
                'status' => 'available',
            ],
        ];
    }

    public static function getDummyVehicleById($id)
    {
        $vehicles = self::getDummyVehicles();
        foreach ($vehicles as $vehicle) {
            if ($vehicle->id == $id) {
                return $vehicle;
            }
        }
        return $vehicles[0]; // Return first vehicle as fallback
    }

    public static function getDummyStats()
    {
        return [
            'total' => 8,
            'available' => 8,
            'sold' => 0,
            'reserved' => 0,
        ];
    }

    public static function getDummyUser()
    {
        return (object)[
            'id' => 1,
            'name' => 'Demo Admin',
            'email' => 'admin@carsales.com',
        ];
    }
}
