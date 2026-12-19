export class Note {
    constructor({
        id = Date.now(),
        title = '',
        content = '',
        category = 'Личное',
        priority = 'medium',
        isPinned = false,
        isCompleted = false,
        createdAt = new Date().toISOString()
    } = {}) {
        this.id = id
        this.title = title
        this.content = content
        this.category = category
        this.priority = priority
        this.isPinned = Boolean(isPinned)
        this.isCompleted = Boolean(isCompleted)
        this.createdAt = createdAt
    }

    isValid() {
        return this.title.trim().length > 0 && this.content.trim().length > 0
    }

    getFormattedDate() {
        return new Date(this.createdAt).toLocaleString('ru-RU', {
            day: '2-digit',
            month: '2-digit',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        })
    }

    getPriorityLabel() {
        const labels = {
            low: 'Низкий',
            medium: 'Средний',
            high: 'Высокий'
        }
        return labels[this.priority] || 'Средний'
    }
}
