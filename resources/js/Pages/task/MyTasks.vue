<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, Link, useForm } from '@inertiajs/vue3'
import { ref, computed } from 'vue'

const props = defineProps({ tasks: Array })
const selectedStatus = ref({})

// --- Logique pour le tableau dynamique en bas ---
const todoTasks = computed(() => props.tasks.filter(t => t.status === 'todo'))
const doingTasks = computed(() => props.tasks.filter(t => t.status === 'doing'))
const doneTasks = computed(() => props.tasks.filter(t => t.status === 'done'))

function updateStatus(task, status) {
    if (!status) return
    useForm({ status }).patch(`/tasks/${task.id}/status`, {
        onSuccess: () => {
            task.status = status 
            selectedStatus.value[task.id] = ''
        }
    })
}

const statusColors = {
    todo: 'bg-gray-100 text-gray-600',
    doing: 'bg-yellow-100 text-yellow-700',
    done: 'bg-green-100 text-green-700',
}
</script>

<template>
    <Head title="Mes Tâches" />
    <AuthenticatedLayout>
        <div class="py-12 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">

            <!-- TON DÉCOR ACTUEL (GARDÉ TEL QUEL) -->
            <div class="mb-8">
                <Link href="/project" class="text-sm text-gray-500 hover:text-indigo-600 flex items-center transition mb-2">
                    <span class="mr-1">⬅</span> Retour aux projets
                </Link>
                <h1 class="text-3xl font-bold text-gray-900 tracking-tight">Mes Tâches</h1>
            </div>

            <div v-if="tasks.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
                <div
                    v-for="task in tasks"
                    :key="task.id"
                    class="bg-white border border-gray-200 rounded-xl p-6 shadow-sm hover:shadow-md transition-shadow duration-300 flex flex-col justify-between"
                >
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <span :class="statusColors[task.status]" class="text-xs font-bold px-2.5 py-0.5 rounded-full uppercase">
                                {{ task.status }}
                            </span>
                            <span class="text-gray-400 text-sm">#{{ task.id }}</span>
                        </div>
                        <h2 class="text-xl font-bold text-gray-800 mb-1">{{ task.title }}</h2>
                        <p class="text-sm text-gray-500">Projet : {{ task.project.nom }}</p>
                    </div>

                    <div class="mt-6 pt-4 border-t border-gray-100">
                        <label class="block text-xs font-medium text-gray-500 mb-1">Changer le statut</label>
                        <select
                            v-model="selectedStatus[task.id]"
                            @change="updateStatus(task, selectedStatus[task.id])"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
                        >
                            <option value="">-- Sélectionner --</option>
                            <option value="todo">Todo</option>
                            <option value="doing">Doing</option>
                            <option value="done">Done</option>
                        </select>
                    </div>
                </div>
            </div>

            <div v-else class="text-center py-20 bg-gray-50 rounded-2xl border-2 border-dashed border-gray-300 mb-12">
                <p class="text-gray-500 text-lg">Aucune tâche assignée pour le moment.</p>
            </div>

            <hr class="my-12 border-gray-200" />

            <!-- AJOUT : LE TABLEAU KANBAN DYNAMIQUE EN DESSOUS -->
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-800 italic">Vue d'ensemble par colonnes</h2>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Colonne TODO -->
                <div class="bg-gray-100/50 p-4 rounded-xl border border-gray-200">
                    <h3 class="font-bold text-gray-600 mb-4 uppercase text-sm tracking-wider">📌 À Faire ({{ todoTasks.length }})</h3>
                    <div class="space-y-4">
                        <div v-for="task in todoTasks" :key="'todo-'+task.id" class="bg-white p-4 rounded-lg shadow-sm border-l-4 border-gray-400">
                            <p class="font-bold text-gray-800">{{ task.title }}</p>
                            <p class="text-xs text-gray-500 mt-1">{{ task.project.nom }}</p>
                        </div>
                    </div>
                </div>

                <!-- Colonne DOING -->
                <div class="bg-yellow-50/50 p-4 rounded-xl border border-yellow-100">
                    <h3 class="font-bold text-yellow-700 mb-4 uppercase text-sm tracking-wider">⏳ En Cours ({{ doingTasks.length }})</h3>
                    <div class="space-y-4">
                        <div v-for="task in doingTasks" :key="'doing-'+task.id" class="bg-white p-4 rounded-lg shadow-sm border-l-4 border-yellow-400">
                            <p class="font-bold text-gray-800">{{ task.title }}</p>
                            <p class="text-xs text-gray-500 mt-1">{{ task.project.nom }}</p>
                        </div>
                    </div>
                </div>

                <!-- Colonne DONE -->
                <div class="bg-green-50/50 p-4 rounded-xl border border-green-100">
                    <h3 class="font-bold text-green-700 mb-4 uppercase text-sm tracking-wider">✅ Terminé ({{ doneTasks.length }})</h3>
                    <div class="space-y-4">
                        <div v-for="task in doneTasks" :key="'done-'+task.id" class="bg-white p-4 rounded-lg shadow-sm border-l-4 border-green-400 text-gray-400">
                            <p class="font-bold line-through">{{ task.title }}</p>
                            <p class="text-xs mt-1">{{ task.project.nom }}</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </AuthenticatedLayout>
</template>