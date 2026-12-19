<script setup>
import { computed, ref, watch } from 'vue'
import { NoteStorage } from './services/NoteStorage.js'
import NoteForm from './components/NoteForm.vue'
import NoteFilters from './components/NoteFilters.vue'
import NoteCard from './components/NoteCard.vue'

const storage = new NoteStorage()

const notes = ref(storage.loadAll())
const editingNote = ref(null)
const searchQuery = ref('')
const selectedCategory = ref('Все')

watch(
    notes,
    (newNotes) => {
        storage.saveAll(newNotes)
    },
    { deep: true }
)

const filteredNotes = computed(() => {
    const query = searchQuery.value.trim().toLowerCase()

    return notes.value
        .filter((note) => {
            const byText =
                !query ||
                note.title.toLowerCase().includes(query) ||
                note.content.toLowerCase().includes(query)

            const byCategory =
                selectedCategory.value === 'Все' || note.category === selectedCategory.value

            return byText && byCategory
        })
        .sort((a, b) => Number(b.isPinned) - Number(a.isPinned))
})

function saveNote(note) {
    const index = notes.value.findIndex((item) => item.id === note.id)
    if (index !== -1) {
        notes.value[index] = note
    } else {
        notes.value.unshift(note)
    }
    editingNote.value = null
}

function deleteNote(id) {
    notes.value = notes.value.filter((item) => item.id !== id)
    if (editingNote.value && editingNote.value.id === id) {
        editingNote.value = null
    }
}

function togglePin(id) {
    const note = notes.value.find((item) => item.id === id)
    if (note) {
        note.isPinned = !note.isPinned
    }
}

function toggleComplete(id) {
    const note = notes.value.find((item) => item.id === id)
    if (note) {
        note.isCompleted = !note.isCompleted
    }
}

function startEdit(note) {
    editingNote.value = note
    window.scrollTo({ top: 0, behavior: 'smooth' })
}
</script>

<template>
    <div class="container py-4" style="max-width: 860px;">
        <div class="d-flex justify-content-between align-items-baseline mb-4">
            <h1 class="h4 mb-0">Мои заметки</h1>
            <span class="text-muted small">Заметок: {{ notes.length }}</span>
        </div>

        <NoteForm
            :editing-note="editingNote"
            @save="saveNote"
            @cancel="editingNote = null"
        />

        <NoteFilters
            v-model:search-query="searchQuery"
            v-model:selected-category="selectedCategory"
        />

        <div v-if="filteredNotes.length === 0" class="text-center text-muted py-4 border">
            Ничего не найдено
        </div>

        <div v-else>
            <NoteCard
                v-for="note in filteredNotes"
                :key="note.id"
                :note="note"
                @toggle-complete="toggleComplete"
                @toggle-pin="togglePin"
                @edit="startEdit"
                @delete="deleteNote"
            />
        </div>
    </div>
</template>
