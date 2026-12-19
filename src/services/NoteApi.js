import { Note } from '../models/Note.js'

const BASE_URL = '/api/notes'

export class NoteApi {
    async request(url, options = {}) {
        const response = await fetch(url, {
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                ...options.headers
            },
            ...options
        })

        if (!response.ok) {
            throw new Error(`Ошибка сервера: ${response.status}`)
        }

        return response.json()
    }

    async getAll() {
        const json = await this.request(BASE_URL)
        return json.data.map((item) => new Note(item))
    }

    async create(note) {
        const json = await this.request(BASE_URL, {
            method: 'POST',
            body: JSON.stringify({
                title: note.title,
                content: note.content,
                category: note.category,
                priority: note.priority,
                isPinned: note.isPinned,
                isCompleted: note.isCompleted
            })
        })
        return new Note(json.data)
    }

    async update(id, data) {
        const json = await this.request(`${BASE_URL}/${id}`, {
            method: 'PUT',
            body: JSON.stringify(data)
        })
        return new Note(json.data)
    }

    async remove(id) {
        await this.request(`${BASE_URL}/${id}`, {
            method: 'DELETE'
        })
    }
}
