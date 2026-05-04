<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, Link, useForm, usePage } from '@inertiajs/vue3'
import { ref } from 'vue'

const props = defineProps({ tasks: Array, users: Array })
const auth = usePage().props.auth.user
const selectedUsers = ref({})


const deleteTask = (id) => {
    if (confirm("Supprimer cette tâche ?")) {
        router.delete(route('tasks.destroy', id));
    }
};

function assign(taskId) {
    useForm({ task_id: taskId, user_id: selectedUsers.value[taskId] }).post('/task-user', {
        onSuccess: () => { selectedUsers.value[taskId] = '' }
    })
}

const statusColors = {
    todo: 'bg-gray-100 text-gray-600',
    doing: 'bg-yellow-100 text-yellow-700',
    done: 'bg-green-100 text-green-700',
}
</script>

<template>

    <Head title="Liste des Tâches" />
    <AuthenticatedLayout>
        <div class="py-12 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">

            <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8 gap-4">
                <div>
                    <Link href="/project"
                        class="text-sm text-gray-500 hover:text-indigo-600 flex items-center transition mb-2">
                        <span class="mr-1">⬅</span> Retour aux projets
                    </Link>
                    <h1 class="text-3xl font-bold text-gray-900 tracking-tight">Tâches</h1>
                </div>
                <Link v-if="auth.role === 'admin'" href="/tasks/create"
                    class="inline-flex items-center justify-center bg-indigo-600 text-white px-5 py-2.5 rounded-lg font-semibold shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition">
                    <span class="mr-2 text-lg">+</span> Créer une Tâche
                </Link>
            </div>

            <div v-if="tasks.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div v-for="task in tasks" :key="task.id"
                    class="bg-white border border-gray-200 rounded-xl p-6 shadow-sm hover:shadow-md transition-shadow duration-300 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <span :class="statusColors[task.status]"
                                class="text-xs font-bold px-2.5 py-0.5 rounded-full uppercase">
                                {{ task.status }}
                            </span>
                            <span class="text-gray-400 text-sm">#{{ task.id }}</span>
                        </div>


                        <div class="flex items-start justify-between mb-2">
                            <div>
                                <h2 class="text-xl font-bold text-gray-800 leading-tight">{{ task.title }}</h2>
                            </div>

                            <!-- BOUTONS ACTIONS ADMIN -->
                            <div v-if="auth.role === 'admin'" class="flex items-center gap-3 ml-4">
                                <!-- MODIFIER -->
                                <Link :href="route('tasks.edit', task.id)"
                                    class="text-gray-400 hover:text-indigo-600 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </Link>

                                <!-- SUPPRIMER -->
                                <button @click="deleteTask(task.id)"
                                    class="text-gray-400 hover:text-red-600 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <p class="text-sm text-gray-500 mb-3">{{ task.description }}</p>
                        <p class="text-sm text-gray-500 mb-3">Projet : {{ task.project.nom }}</p>

                        <p class="text-sm text-gray-500">
                            Assigné à :
                            <span v-if="task.users.length > 0" class="font-medium text-gray-700">
                                <span v-for="u in task.users" :key="u.id">{{ u.name }} </span>
                            </span>
                            <span v-else class="italic">Personne</span>
                        </p>
                    </div>

                    <div v-if="auth.role === 'admin'" class="mt-6 pt-4 border-t border-gray-100 flex gap-2">
                        <select v-model="selectedUsers[task.id]"
                            class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            <option value="">-- Assigner --</option>
                            <option v-for="u in users" :key="u.id" :value="u.id">{{ u.name }}</option>
                        </select>
                        <button @click="assign(task.id)"
                            class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-indigo-700 transition">
                            OK
                        </button>
                    </div>
                </div>
            </div>

            <div v-else class="text-center py-20 bg-gray-50 rounded-2xl border-2 border-dashed border-gray-300">
                <p class="text-gray-500 text-lg">Aucune tâche pour le moment.</p>
            </div>

        </div>
    </AuthenticatedLayout>
</template>
