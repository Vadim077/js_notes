<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\NoteResource;
use App\Models\Note;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    public function index()
    {
        $notes = Note::orderByDesc('is_pinned')
            ->orderByDesc('id')
            ->get();

        return NoteResource::collection($notes);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category' => 'required|string|max:100',
            'priority' => 'required|in:low,medium,high',
            'isPinned' => 'boolean',
            'isCompleted' => 'boolean',
        ]);

        $note = Note::create([
            'title' => $data['title'],
            'content' => $data['content'],
            'category' => $data['category'],
            'priority' => $data['priority'],
            'is_pinned' => $data['isPinned'] ?? false,
            'is_completed' => $data['isCompleted'] ?? false,
        ]);

        return (new NoteResource($note))
            ->response()
            ->setStatusCode(201);
    }

    public function update(Request $request, Note $note)
    {
        $data = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'content' => 'sometimes|required|string',
            'category' => 'sometimes|required|string|max:100',
            'priority' => 'sometimes|required|in:low,medium,high',
            'isPinned' => 'sometimes|boolean',
            'isCompleted' => 'sometimes|boolean',
        ]);

        $note->update([
            'title' => $data['title'] ?? $note->title,
            'content' => $data['content'] ?? $note->content,
            'category' => $data['category'] ?? $note->category,
            'priority' => $data['priority'] ?? $note->priority,
            'is_pinned' => $data['isPinned'] ?? $note->is_pinned,
            'is_completed' => $data['isCompleted'] ?? $note->is_completed,
        ]);

        return new NoteResource($note);
    }

    public function destroy(Note $note)
    {
        $note->delete();

        return response()->json(['message' => 'Deleted']);
    }
}
