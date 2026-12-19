<script setup>
import { computed, onMounted, ref } from 'vue'
import { NoteApi } from './services/NoteApi.js'
import NoteForm from './components/NoteForm.vue'
import NoteFilters from './components/NoteFilters.vue'
import NoteCard from './components/NoteCard.vue'

const api = new NoteApi()

const notes = ref([])
const editingNote = ref(null)
const searchQuery = ref('')
const selectedCategory = ref('Все')
const loading = ref(true)
const error = ref('')

onMounted(loadNotes)

async function loadNotes() {
    loading.value = true
    error.value = ''
    try {
        notes.value = await api.getAll()
    } catch {
        error.value = 'Не удалось загрузить заметки. Проверьте, запущен ли сервер Laravel.'
    } finally {
        loading.value = false
    }
}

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

async function saveNote(note) {
    error.value = ''
    try {
        if (editingNote.value) {
            const updated = await api.update(editingNote.value.id, {
                title: note.title,
                content: note.content,
                category: note.category,
                priority: note.priority,
                isPinned: note.isPinned,
                isCompleted: note.isCompleted
            })
            const index = notes.value.findIndex((item) => item.id === updated.id)
            if (index !== -1) {
                notes.value[index] = updated
            }
        } else {
            const created = await api.create(note)
            notes.value.unshift(created)
        }
        editingNote.value = null
    } catch {
        error.value = 'Не удалось сохранить заметку на сервере.'
    }
}

async function deleteNote(id) {
    error.value = ''
    try {
        await api.remove(id)
        notes.value = notes.value.filter((item) => item.id !== id)
        if (editingNote.value && editingNote.value.id === id) {
            editingNote.value = null
        }
    } catch {
        error.value = 'Не удалось удалить заметку.'
    }
}

async function togglePin(id) {
    const note = notes.value.find((item) => item.id === id)
    if (!note) return

    try {
        const updated = await api.update(id, { isPinned: !note.isPinned })
        note.isPinned = updated.isPinned
    } catch {
        error.value = 'Не удалось обновить закрепление.'
    }
}

async function toggleComplete(id) {
    const note = notes.value.find((item) => item.id === id)
    if (!note) return

    try {
        const updated = await api.update(id, { isCompleted: !note.isCompleted })
        note.isCompleted = updated.isCompleted
    } catch {
        error.value = 'Не удалось обновить статус заметки.'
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

        <div v-if="error" class="alert alert-danger py-2">
            {{ error }}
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

        <div v-if="loading" class="text-center text-muted py-4">
            Загрузка...
        </div>

        <div v-else-if="filteredNotes.length === 0" class="text-center text-muted py-4 border">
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
