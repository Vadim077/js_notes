<script setup>
defineProps({
    note: {
        type: Object,
        required: true
    }
})

const emit = defineEmits(['toggle-complete', 'toggle-pin', 'edit', 'delete'])
</script>

<template>
    <div class="card mb-3" :class="{ 'bg-light': note.isCompleted }">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div class="form-check">
                    <input
                        :id="'complete-' + note.id"
                        type="checkbox"
                        class="form-check-input"
                        :checked="note.isCompleted"
                        @change="emit('toggle-complete', note.id)"
                    />
                    <label
                        class="form-check-label fw-semibold"
                        :class="{ 'text-decoration-line-through text-muted': note.isCompleted }"
                        :for="'complete-' + note.id"
                    >
                        {{ note.title }}
                    </label>
                </div>

                <div class="d-flex gap-3 align-items-center small text-muted">
                    <span v-if="note.isPinned" class="text-dark fw-semibold">Закреплено</span>
                    <span>{{ note.category }}</span>
                    <span>Приоритет: {{ note.getPriorityLabel() }}</span>
                </div>
            </div>

            <p class="mb-2 text-body-secondary" style="white-space: pre-line;">
                {{ note.content }}
            </p>

            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                <small class="text-muted">{{ note.getFormattedDate() }}</small>

                <div class="d-flex gap-2">
                    <button
                        type="button"
                        class="btn btn-sm btn-link text-decoration-none p-0 text-secondary"
                        @click="emit('toggle-pin', note.id)"
                    >
                        {{ note.isPinned ? 'Открепить' : 'Закрепить' }}
                    </button>
                    <button
                        type="button"
                        class="btn btn-sm btn-link text-decoration-none p-0"
                        @click="emit('edit', note)"
                    >
                        Изменить
                    </button>
                    <button
                        type="button"
                        class="btn btn-sm btn-link text-decoration-none p-0 text-danger"
                        @click="emit('delete', note.id)"
                    >
                        Удалить
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>
