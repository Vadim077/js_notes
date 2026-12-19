<script setup>
defineProps({
    searchQuery: { type: String, required: true },
    selectedCategory: { type: String, required: true }
})

const emit = defineEmits(['update:searchQuery', 'update:selectedCategory'])

const categories = ['Все', 'Личное', 'Работа', 'Учёба', 'Идеи']
</script>

<template>
    <div class="row g-2 align-items-center mb-3">
        <div class="col-sm-7">
            <input
                type="text"
                class="form-control form-control-sm"
                placeholder="Поиск..."
                :value="searchQuery"
                @input="emit('update:searchQuery', $event.target.value)"
            />
        </div>

        <div class="col-sm-5">
            <select
                class="form-select form-select-sm"
                :value="selectedCategory"
                @change="emit('update:selectedCategory', $event.target.value)"
            >
                <option v-for="cat in categories" :key="cat" :value="cat">
                    {{ cat === 'Все' ? 'Все категории' : cat }}
                </option>
            </select>
        </div>
    </div>
</template>
