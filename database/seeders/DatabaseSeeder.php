<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $user = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'role' => 'admin',
        ]);

        $ontbijt = Category::create(['name' => 'ontbijt']);
        $lunch = Category::create(['name' => 'lunch']);
        $diner = Category::create(['name' => 'diner']);
        $dessert = Category::create(['name' => 'dessert']);

        Recipe::create([
            'title' => 'Pannenkoeken',
            'ingredients' => "250 gram bloem\n2 eieren\n500 ml melk\nsnufje zout",
            'instructions' => 'Meng de bloem met het zout. Klop de eieren en melk erdoor tot een glad beslag. Bak de pannenkoeken in een hete pan met een beetje boter.',
            'cooking_time' => 30,
            'user_id' => $user->id,
            'category_id' => $ontbijt->id,
        ]);

        Recipe::create([
            'title' => 'Tosti ham kaas',
            'ingredients' => "2 sneetjes brood\n1 plak ham\n2 plakken kaas\nboter",
            'instructions' => 'Besmeer het brood aan de buitenkant met boter. Leg de ham en kaas ertussen. Bak de tosti in een pan of tosti-ijzer tot de kaas gesmolten is.',
            'cooking_time' => 10,
            'user_id' => $user->id,
            'category_id' => $lunch->id,
        ]);

        Recipe::create([
            'title' => 'Pasta pesto',
            'ingredients' => "300 gram pasta\n1 potje groene pesto\n100 gram cherrytomaten\nparmezaanse kaas",
            'instructions' => 'Kook de pasta volgens de verpakking. Halveer de tomaten. Giet de pasta af en meng met de pesto en tomaten. Strooi er kaas over.',
            'cooking_time' => 20,
            'user_id' => $user->id,
            'category_id' => $diner->id,
        ]);

        Recipe::create([
            'title' => 'Chocolademousse',
            'ingredients' => "200 gram pure chocolade\n4 eieren\n2 eetlepels suiker",
            'instructions' => 'Smelt de chocolade au bain-marie. Splits de eieren. Roer de dooiers door de chocolade. Klop de eiwitten met de suiker stijf en spatel ze erdoor. Laat minstens 3 uur opstijven in de koelkast.',
            'cooking_time' => 25,
            'user_id' => $user->id,
            'category_id' => $dessert->id,
        ]);
    }
}
