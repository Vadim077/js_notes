import { Note } from '../models/Note.js'

const STORAGE_KEY = 'vue_notes_data_v2'

export class NoteStorage {
    loadAll() {
        const raw = localStorage.getItem(STORAGE_KEY)
        if (!raw) {
            const notes = this.getDefaultNotes()
            this.saveAll(notes)
            return notes
        }

        try {
            return JSON.parse(raw).map((item) => new Note(item))
        } catch {
            return this.getDefaultNotes()
        }
    }

    saveAll(notes) {
        localStorage.setItem(STORAGE_KEY, JSON.stringify(notes))
    }

    getDefaultNotes() {
        return [
            new Note({
                id: 1,
                title: 'Сдать практическую по Vue',
                content: 'Проверить форму, фильтры и сохранить всё в репозиторий.',
                category: 'Учёба',
                priority: 'high',
                isPinned: true,
                isCompleted: false
            }),
            new Note({
                id: 2,
                title: 'Продукты на завтра',
                content: 'Молоко, хлеб, яйца, кофе.',
                category: 'Личное',
                priority: 'low',
                isPinned: false,
                isCompleted: false
            }),
            new Note({
                id: 3,
                title: 'Позвонить в сервис',
                content: 'Уточнить, когда будет готов ноутбук.',
                category: 'Личное',
                priority: 'medium',
                isPinned: false,
                isCompleted: true
            })
        ]
    }
}
