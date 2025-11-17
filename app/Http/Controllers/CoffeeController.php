<?php

namespace App\Http\Controllers;

class CoffeeController extends Controller
{
    public function index()
    {
        $coffees = [
            [
                'id' => 1,
                'name' => 'Kopi Kita',
                'address' => 'Denpasar Utara',
                'image' => '/images/kopi1.jpg'
            ],
            [
                'id' => 2,
                'name' => 'Kopi Mantap',
                'address' => 'Denpasar Barat',
                'image' => '/images/kopi2.jpeg'
            ],
            [
                'id' => 3,
                'name' => 'Kopi Hits',
                'address' => 'Denpasar Timur',
                'image' => '/images/kopi3.jpg'
            ]
        ];

        return view('coffee.index', compact('coffees'));
    }

    public function detail($id)
    {
        $coffees = [
            1 => [
                'id' => 1,
                'name' => 'Kopi Kita',
                'address' => 'Denpasar Utara',
                'image' => '/images/kopi1.jpg',
                'menu' => ['Cappuccino', 'Latte', 'Americano']
            ],
            2 => [
                'id' => 2,
                'name' => 'Kopi Mantap',
                'address' => 'Denpasar Barat',
                'image' => '/images/kopi2.jpeg',
                'menu' => ['Creamy Latte', 'Mocca', 'Tubruk']
            ],
            3 => [
                'id' => 3,
                'name' => 'Kopi Hits',
                'address' => 'Denpasar Timur',
                'image' => '/images/kopi3.jpg',
                'menu' => ['Boba Coffee', 'Espresso', 'Vanilla Latte']
            ],
        ];

        return view('coffee.detail', ['coffee' => $coffees[$id]]);
    }
}
