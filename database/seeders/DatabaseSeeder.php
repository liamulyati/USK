<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\Product;
use App\Models\Role;
use App\Models\Transaction;
use App\Models\Category;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);


        User::create([
            "name" => "Nabila Ayu Destalisa",
            "role" => 'siswa',
            "email" => 'nabilaayu@gmail.com',
            "password" => Hash::make("nabila123")
        ]);

        User::create([
            "name" => "Admin",
            "role" => 'admin',
            "email" => 'admin@gmail.com',
            "password" => Hash::make("admin123")
        ]);

        User::create([
            "name" => "Bank",
            "email" => 'bank@gmail.com',
            "role" => 'bank',
            "password" => Hash::make("bank1234")
        ]);

        User::create([
            "name" => "Kantin",
            "email" => 'kantin@gmail.com',
            "role" => 'kantin',
            "password" => Hash::make("kantin1234")
        ]);

        Category::create([
            "name" => "Makanan",
        ]);
        Category::create([
            "name" => "Minuman",
        ]);
        Category::create([
            "name" => "Snack",
        ]);

        Product::create([
            "name" => "Nasi Bakar",
            "price" => 6000,
            "stock" => 80,
            "photo" => "img/nasi.jpg",
            "description" => "Nasi Bakar isi",
        ]);

        Product::create([
            "name" => "Lemon Ice Tea",
            "price" => 3000,
            "stock" => 80,
            "photo" => "img/ice-tea.jpeg",
            "description" => "Lemon teh segar",
        ]);

        Product::create([
            "name" => "nasi kuning",
            "price" => 5000,
            "stock" => 80,
            "photo" => "img/nasi kuning.jpg",
            "description" => "Nasi Kuning Enak",
        ]);


        Product::create([
            "name" => "Sosis Bakar",
            "price" => 15000,
            "stock" => 80,
            "photo" => "img/sosis.jpeg",
            "description" => "Sosis sapi bakar",
        ]);

        
        Product::create([
            "name" => "Risol Ayam",
            "price" => 3000,
            "stock" => 70,
            "photo" => "img/Risol ayam.jpg",
            "description" => "Risol isi ayam",
        ]);

        Product::create([
            "name" => "Es Mambo",
            "price" => 2000,
            "stock" => 70,
            "photo" => "img/es mambo.jpg",
            "description" => "Es Mambo Segar",
        ]);

        Product::create([
            "name" => "Mie Ayam",
            "price" => 20000,
            "stock" => 70,
            "photo" => "img/mie ayam.jpg",
            "description" => "Mie Ayam Enak",
        ]);

        
        Product::create([
            "name" => "Gorengan",
            "price" => 20000,
            "stock" => 70,
            "photo" => "img/gorengan.jpg",
            "description" => "Gorengan renyah",
        ]);

        Product::create([
            "name" => "Bakso Mercon",
            "price" => 7000,
            "stock" => 80,
            "photo" => "img/bakso mercon.jpeg",
            "description" => "Bakso mercon dengan cinta rasa lezat dan pedas",
        ]);

        
        Product::create([
            "name" => "Air Mineral",
            "price" => 2000,
            "stock" => 80,
            "photo" => "img/air mineral.jpg",
            "description" => "Air mineral yang higienis dan terjamin sehat",
        ]);

        
        Product::create([
            "name" => "Spaghetti",
            "price" => 10000,
            "stock" => 80,
            "photo" => "img/Spaghetti.jpg",
            "description" => " Spaghetti memiliki rasa yang enak dan sangat lezat.",
        ]);

        Product::create([
            "name" => "Lontong",
            "price" => 2000,
            "stock" => 80,
            "photo" => "img/lontong.jpg",
            "description" => "Lontong memili rasa gurih dan enak dinikmati saat masih hangat",
        ]);

        Product::create([
            "name" => "Aneka Ciki",
            "price" => 1000,
            "stock" => 80,
            "photo" => "img/aneka ciki.jpg",
            "description" => "Harga Perpcs",
        ]);

        Product::create([
            "name" => "Martabak Mini",
            "price" => 2000,
            "stock" => 80,
            "photo" => "img/martabak mini.jpg",
            "description" => "Memiliki banyak aneka toping",
        ]);

        Product::create([
            "name" => "Sempol Ayam",
            "price" => 1000,
            "stock" => 90,
            "photo" => "img/sempol.jpg",
            "description" => "Asli homemade sehingga campuran daging ayam lebih banyak dan rasa lebih mantap dipadukan dengan saus sambal",
        ]);



        // Wallet::create([
        //     "user_id" => 1,
        //     "credit" => 100000,
        //     "debit" => 0,
        //     "description" => "Open Rekening"
        // ]);


        // Transaction::create([
        //     "user_id" => 1,
        //     "product_id" => 1,
        //     "status" => 'not_paid',
        //     "order_id" => 'INV_12345',
        //     "quantity" => 1,
        //     "price" => 6000
        // ]);


    }
}
