<script setup>
import { ref, watch } from 'vue'
import { Note } from '../models/Note.js'

const props = defineProps({
    editingNote: {
        type: Object,
        default: null
    }
})

const emit = defineEmits(['save', 'cancel'])

const categories = ['Личное', 'Работа', 'Учёба', 'Идеи']

const title = ref('')
const content = ref('')
const category = ref('Личное')
const priority = ref('medium')

function resetForm() {
    title.value = ''
    content.value = ''
    category.value = 'Личное'
    priority.value = 'medium'
}

watch(
    () => props.editingNote,
    (note) => {
        if (!note) {
            resetForm()
            return
        }
        title.value = note.title
        content.value = note.content
        category.value = note.category
        priority.value = note.priority
    },
    { immediate: true }
)

function handleSubmit() {
    const note = new Note({
        id: props.editingNote ? props.editingNote.id : Date.now(),
        createdAt: props.editingNote ? props.editingNote.createdAt : new Date().toISOString(),
        title: title.value,
        content: content.value,
        category: category.value,
        priority: priority.value,
        isPinned: props.editingNote ? props.editingNote.isPinned : false,
        isCompleted: props.editingNote ? props.editingNote.isCompleted : false
    })

    if (!note.isValid()) {
        alert('Заполните заголовок и текст заметки!')
        return
    }

    emit('save', note)
    resetForm()
}

function handleCancel() {
    resetForm()
    emit('cancel')
}
</script>

<template>
    <div class="card border mb-4">
        <div class="card-body">
            <h5 class="card-title mb-3">
                {{ editingNote ? 'Редактировать заметку' : 'Добавить заметку' }}
            </h5>

            <form @submit.prevent="handleSubmit">
                <div class="row g-3">
                    <div class="col-md-8">
                        <label for="noteTitle" class="form-label">Заголовок</label>
                        <input
                            id="noteTitle"
                            v-model="title"
                            type="text"
                            class="form-control"
                            placeholder="Название заметки"
                            required
                        />
                    </div>

                    <div class="col-md-4">
                        <label for="noteCategory" class="form-label">Категория</label>
                        <select id="noteCategory" v-model="category" class="form-select">
                            <option v-for="cat in categories" :key="cat" :value="cat">
                                {{ cat }}
                            </option>
                        </select>
                    </div>

                    <div class="col-12">
                        <label for="noteContent" class="form-label">Текст</label>
                        <textarea
                            id="noteContent"
                            v-model="content"
                            class="form-control"
                            rows="2"
                            placeholder="Текст заметки..."
                            required
                        ></textarea>
                    </div>

                    <div class="col-12">
                        <span class="form-label d-block">Приоритет</span>
                        <div class="form-check form-check-inline">
                            <input id="prioLow" v-model="priority" class="form-check-input" type="radio" value="low" />
                            <label class="form-check-label" for="prioLow">Низкий</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input id="prioMedium" v-model="priority" class="form-check-input" type="radio" value="medium" />
                            <label class="form-check-label" for="prioMedium">Средний</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input id="prioHigh" v-model="priority" class="form-check-input" type="radio" value="high" />
                            <label class="form-check-label" for="prioHigh">Высокий</label>
                        </div>
                    </div>

                    <div class="col-12 d-flex justify-content-end gap-2 pt-2">
                        <button v-if="editingNote" type="button" class="btn btn-light border" @click="handleCancel">
                            Отмена
                        </button>
                        <button type="submit" class="btn btn-dark">
                            {{ editingNote ? 'Сохранить' : 'Добавить' }}
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</template>
