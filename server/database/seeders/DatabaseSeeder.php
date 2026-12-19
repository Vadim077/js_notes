<?php

namespace Database\Seeders;

use App\Models\Note;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (Note::count() > 0) {
            return;
        }

        Note::create([
            'title' => 'Сдать практическую по Vue',
            'content' => 'Проверить форму, фильтры и сохранить всё в репозиторий.',
            'category' => 'Учёба',
            'priority' => 'high',
            'is_pinned' => true,
            'is_completed' => false,
        ]);

        Note::create([
            'title' => 'Продукты на завтра',
            'content' => 'Молоко, хлеб, яйца, кофе.',
            'category' => 'Личное',
            'priority' => 'low',
            'is_pinned' => false,
            'is_completed' => false,
        ]);

        Note::create([
            'title' => 'Позвонить в сервис',
            'content' => 'Уточнить, когда будет готов ноутбук.',
            'category' => 'Личное',
            'priority' => 'medium',
            'is_pinned' => false,
            'is_completed' => true,
        ]);
    }
}
