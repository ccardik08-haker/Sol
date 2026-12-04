<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['last' => 'Иванов', 'first' => 'Иван', 'middle' => 'Сергеевич', 'login' => 'isivanov', 'email' => 'isivanov@chudo-obuv.ru', 'phone' => '+79001000001', 'role' => 'Администратор'],
            ['last' => 'Петров', 'first' => 'Пётр', 'middle' => 'Алексеевич', 'login' => 'papetrov', 'email' => 'papetrov@chudo-obuv.ru', 'phone' => '+79001000002', 'role' => 'Менеджер'],
            ['last' => 'Сидорова', 'first' => 'Анна', 'middle' => 'Дмитриевна', 'login' => 'asidorova', 'email' => 'asidorova@chudo-obuv.ru', 'phone' => '+79001000003', 'role' => 'Авторизованный пользователь'],
            ['last' => 'Кузнецова', 'first' => 'Екатерина', 'middle' => 'Андреевна', 'login' => 'ekuznetsova', 'email' => 'ekuznetsova@chudo-obuv.ru', 'phone' => '+79001000004', 'role' => 'Менеджер'],
            ['last' => 'Смирнов', 'first' => 'Дмитрий', 'middle' => 'Владимирович', 'login' => 'dsmirnov', 'email' => 'dsmirnov@chudo-obuv.ru', 'phone' => '+79001000005', 'role' => 'Авторизованный пользователь'],
            ['last' => 'Попов', 'first' => 'Алексей', 'middle' => 'Николаевич', 'login' => 'apopov', 'email' => 'apopov@chudo-obuv.ru', 'phone' => '+79001000006', 'role' => 'Администратор'],
            ['last' => 'Васильева', 'first' => 'Ольга', 'middle' => 'Игоревна', 'login' => 'ovasileva', 'email' => 'ovasileva@chudo-obuv.ru', 'phone' => '+79001000007', 'role' => 'Авторизованный пользователь'],
            ['last' => 'Соколов', 'first' => 'Павел', 'middle' => 'Викторович', 'login' => 'psokolov', 'email' => 'psokolov@chudo-obuv.ru', 'phone' => '+79001000008', 'role' => 'Менеджер'],
            ['last' => 'Михайлова', 'first' => 'Татьяна', 'middle' => 'Юрьевна', 'login' => 'tmikhailova', 'email' => 'tmikhailova@chudo-obuv.ru', 'phone' => '+79001000009', 'role' => 'Авторизованный пользователь'],
            ['last' => 'Новикова', 'first' => 'Наталья', 'middle' => 'Сергеевна', 'login' => 'nnovikova', 'email' => 'nnovikova@chudo-obuv.ru', 'phone' => '+79001000010', 'role' => 'Менеджер'],
            ['last' => 'Фёдоров', 'first' => 'Андрей', 'middle' => 'Максимович', 'login' => 'afedorov', 'email' => 'afedorov@chudo-obuv.ru', 'phone' => '+79001000011', 'role' => 'Администратор'],
            ['last' => 'Морозов', 'first' => 'Сергей', 'middle' => 'Павлович', 'login' => 'smorozov', 'email' => 'smorozov@chudo-obuv.ru', 'phone' => '+79001000012', 'role' => 'Авторизованный пользователь'],
            ['last' => 'Волкова', 'first' => 'Юлия', 'middle' => 'Александровна', 'login' => 'jvolkova', 'email' => 'jvolkova@chudo-obuv.ru', 'phone' => '+79001000013', 'role' => 'Менеджер'],
            ['last' => 'Алексеев', 'first' => 'Артём', 'middle' => 'Евгеньевич', 'login' => 'aalekseev', 'email' => 'aalekseev@chudo-obuv.ru', 'phone' => '+79001000014', 'role' => 'Авторизованный пользователь'],
            ['last' => 'Лебедева', 'first' => 'Ирина', 'middle' => 'Владимировна', 'login' => 'ilebedeva', 'email' => 'ilebedeva@chudo-obuv.ru', 'phone' => '+79001000015', 'role' => 'Авторизованный пользователь'],
            ['last' => 'Егоров', 'first' => 'Никита', 'middle' => 'Денисович', 'login' => 'negorov', 'email' => 'negorov@chudo-obuv.ru', 'phone' => '+79001000016', 'role' => 'Менеджер'],
            ['last' => 'Павлова', 'first' => 'Елена', 'middle' => 'Петровна', 'login' => 'epavlova', 'email' => 'epavlova@chudo-obuv.ru', 'phone' => '+79001000017', 'role' => 'Авторизованный пользователь'],
            ['last' => 'Козлов', 'first' => 'Роман', 'middle' => 'Олегович', 'login' => 'rkozlov', 'email' => 'rkozlov@chudo-obuv.ru', 'phone' => '+79001000018', 'role' => 'Администратор'],
            ['last' => 'Степанова', 'first' => 'Виктория', 'middle' => 'Романовна', 'login' => 'vstepanova', 'email' => 'vstepanova@chudo-obuv.ru', 'phone' => '+79001000019', 'role' => 'Менеджер'],
            ['last' => 'Николаев', 'first' => 'Владимир', 'middle' => 'Иванович', 'login' => 'vnikolaev', 'email' => 'vnikolaev@chudo-obuv.ru', 'phone' => '+79001000020', 'role' => 'Авторизованный пользователь'],
        ];

        foreach ($users as $row) {
            $role = Role::where('name', $row['role'])->firstOrFail();

            User::updateOrCreate(
                ['login' => $row['login']],
                [
                    'role_id' => $role->id,
                    'last_name' => $row['last'],
                    'first_name' => $row['first'],
                    'middle_name' => $row['middle'] ?: null,
                    'email' => $row['email'],
                    'phone' => $row['phone'],
                    'password' => 'password',
                ]
            );
        }
    }
}
