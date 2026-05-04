<script setup>
import { useForm } from '@inertiajs/vue3';

const props = defineProps({
    task: Object,
    projects: Array
});

const form = useForm({
    title: props.task.title,
    description: props.task.description,
    project_id: props.task.project_id,
    status: props.task.status,
});

const submit = () => {
    form.put(route('tasks.update', props.task.id));
};
</script>

<template>
    <div class="max-w-2xl mx-auto p-8 bg-white rounded-xl shadow">
        <h1 class="text-xl font-bold mb-4">Modifier la tâche</h1>
        
        <form @submit.prevent="submit" class="space-y-4">
            <div>
                <label>Titre</label>
                <input v-model="form.title" type="text" class="w-full border rounded p-2" />
                <p v-if="form.errors.title" class="text-red-500 text-xs">{{ form.errors.title }}</p>
            </div>

            <div>
                <label>Description</label>
                <textarea v-model="form.description" class="w-full border rounded p-2"></textarea>
            </div>

            <div>
                <label>Projet</label>
                <select v-model="form.project_id" class="w-full border rounded p-2">
                    <option v-for="p in projects" :key="p.id" :value="p.id">{{ p.nom }}</option>
                </select>
            </div>

            <div>
                <label>Statut</label>
                <select v-model="form.status" class="w-full border rounded p-2">
                    <option value="todo">À faire</option>
                    <option value="doing">En cours</option>
                    <option value="done">Terminé</option>
                </select>
            </div>

            <button :disabled="form.processing" class="bg-indigo-600 text-white px-4 py-2 rounded">
                Mettre à jour
            </button>
        </form>
    </div>
</template>