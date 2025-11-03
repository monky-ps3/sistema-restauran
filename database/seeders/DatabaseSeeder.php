<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\MenuEntry;
use App\Models\User;
use App\Models\Table;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Database\Seeder;

use function Laravel\Prompts\table;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'ivan',
            'email' => 'ivan@example.com',
            'password'=>bcrypt(12345),
            'role' => Role::Frontline,
        ]);
        User::factory()->create([
            'name' => 'John',
            'email' => 'John@example.com',
            'password'=>bcrypt(12345),
            'role' => Role::Kitchen,
        ]);


        Table::factory()->count(5)->state(new Sequence(
            ['name' => ',Mesa 1'],
            ['name' => ',Mesa 2'],
            ['name' => ',Mesa 3'],
            ['name' => ',Mesa 4'],
            ['name' => ',Mesa 5'],


        ))
            ->create();

        MenuEntry::factory()->count(10)->state(new Sequence(
            [ 'name' => 'Hamburguesa sencilla', 'descripcion' => '200 gr de carne, queso cheddar, vegetales', 'price' => 80],
            [ 'name' => 'Hamburguesa doble', 'descripcion' => '400 gr de carne, queso cheddar, tocino, vegetales', 'price' => 120],
            [ 'name' => 'Pizza margarita', 'descripcion' => 'Base de pizza, salsa de tomate, queso mozzarella, albahaca', 'price' => 150],
            [ 'name' => 'Pizza pepperoni', 'descripcion' => 'Base de pizza, salsa de tomate, queso mozzarella, pepperoni', 'price' => 180],
            [ 'name' => 'Ensalada César', 'descripcion' => 'Lechuga, pollo, crutones, aderezo César', 'price' => 90],
            [ 'name' => 'Hot dog clásico', 'descripcion' => 'Pan, salchicha, mostaza, ketchup', 'price' => 60],
            [ 'name' => 'Hot dog con queso', 'descripcion' => 'Pan, salchicha, queso fundido, mostaza, ketchup', 'price' => 80],
            [ 'name' => 'Refresco cola', 'descripcion' => 'Botella de 500 ml', 'price' => 25],
            [ 'name' => 'Agua mineral', 'descripcion' => 'Botella de 500 ml', 'price' => 20],
            [ 'name' => 'Papas fritas', 'descripcion' => 'Porción de papas fritas crujientes', 'price' => 50],

        ))
            ->create();
    }
}
