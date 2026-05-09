<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Category;
use App\Models\Item;
use App\Models\Borrowing;
use App\Models\BorrowingDetail;
use App\Models\ReturnRecord;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Users
        User::create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'phone' => '081111111111',
        ]);
        User::create([
            'name' => 'Petugas',
            'email' => 'petugas@gmail.com',
            'password' => Hash::make('petugas123'),
            'role' => 'petugas',
            'phone' => '082222222222',
        ]);
        $user = User::create([
            'name' => 'User',
            'email' => 'user@gmail.com',
            'password' => Hash::make('user123'),
            'role' => 'user',
            'phone' => '083333333333',
        ]);

        // Categories
        $cat1 = Category::create(['name' => 'Elektronik', 'description' => 'Barang elektronik']);
        $cat2 = Category::create(['name' => 'Alat Camping', 'description' => 'Peralatan camping']);
        $cat3 = Category::create(['name' => 'Peralatan Sekolah', 'description' => 'Barang sekolah']);
        $cat4 = Category::create(['name' => 'Kamera', 'description' => 'Peralatan kamera']);
        Category::create(['name' => 'Musik', 'description' => 'Alat musik']);

        // Items
        $item1 = Item::create([
            'category_id' => $cat1->id,
            'name' => 'Laptop ASUS',
            'code' => 'BRG001',
            'stock' => 10,
            'condition_status' => 'baik',
            'image' => null,
            'description' => 'Laptop untuk peminjaman',
        ]);
        $item2 = Item::create([
            'category_id' => $cat1->id,
            'name' => 'Proyektor Epson',
            'code' => 'BRG002',
            'stock' => 5,
            'condition_status' => 'baik',
            'image' => null,
            'description' => 'Proyektor meeting',
        ]);
        $item3 = Item::create([
            'category_id' => $cat2->id,
            'name' => 'Tenda Camping',
            'code' => 'BRG003',
            'stock' => 7,
            'condition_status' => 'baik',
            'image' => null,
            'description' => 'Tenda kapasitas 4 orang',
        ]);
        Item::create([
            'category_id' => $cat3->id,
            'name' => 'Kalkulator',
            'code' => 'BRG004',
            'stock' => 20,
            'condition_status' => 'baik',
            'image' => null,
            'description' => 'Kalkulator scientific',
        ]);
        Item::create([
            'category_id' => $cat4->id,
            'name' => 'Canon DSLR',
            'code' => 'BRG005',
            'stock' => 3,
            'condition_status' => 'baik',
            'image' => null,
            'description' => 'Kamera DSLR Canon',
        ]);

        // Borrowings
        $borrow1 = Borrowing::create([
            'user_id' => $user->id,
            'borrow_date' => '2026-05-01',
            'return_date' => '2026-05-05',
            'status' => 'dipinjam',
            'note' => 'Dipakai presentasi',
        ]);

        $borrow2 = Borrowing::create([
            'user_id' => $user->id,
            'borrow_date' => '2026-05-02',
            'return_date' => '2026-05-06',
            'status' => 'dikembalikan',
            'note' => 'Dipakai camping',
        ]);

        // Borrowing Details
        BorrowingDetail::create(['borrowing_id' => $borrow1->id, 'item_id' => $item1->id, 'qty' => 1]);
        BorrowingDetail::create(['borrowing_id' => $borrow1->id, 'item_id' => $item2->id, 'qty' => 1]);
        BorrowingDetail::create(['borrowing_id' => $borrow2->id, 'item_id' => $item3->id, 'qty' => 2]);

        // Returns
        ReturnRecord::create([
            'borrowing_id' => $borrow2->id,
            'return_date' => '2026-05-06',
            'fine' => 0,
            'condition_after_return' => 'baik',
            'note' => 'Barang dikembalikan lengkap',
        ]);
    }
}
