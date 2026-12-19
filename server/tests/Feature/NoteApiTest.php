<?php

namespace Tests\Feature;

use App\Models\Note;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NoteApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_notes_crud_api(): void
    {
        $createResponse = $this->postJson('/api/notes', [
            'title' => 'Тестовая заметка',
            'content' => 'Текст заметки',
            'category' => 'Работа',
            'priority' => 'high',
            'isPinned' => true,
            'isCompleted' => false,
        ]);

        $createResponse->assertStatus(201)
            ->assertJsonPath('data.title', 'Тестовая заметка')
            ->assertJsonPath('data.isPinned', true);

        $noteId = $createResponse->json('data.id');

        $this->getJson('/api/notes')
            ->assertStatus(200)
            ->assertJsonCount(1, 'data');

        $this->putJson("/api/notes/{$noteId}", [
            'isCompleted' => true,
        ])->assertStatus(200)
            ->assertJsonPath('data.isCompleted', true);

        $this->deleteJson("/api/notes/{$noteId}")
            ->assertStatus(200);

        $this->assertDatabaseCount('notes', 0);
    }
}
