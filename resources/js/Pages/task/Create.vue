<script setup>
import { useForm, Head, Link } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'

const form = useForm({ 
    title: '',
    description:'',
    project_id: '',

})
const props = defineProps({ projects: Array })

function submit() {
    form.post('/tasks', { forceFormData: true })
}
</script>

<template>
    <Head title="Créer une Tâche" />
    <AuthenticatedLayout>
        <div class="py-12 px-4 sm:px-6 lg:px-8 max-w-2xl mx-auto">

            <Link href="/tasks" class="text-sm text-gray-500 hover:text-indigo-600 flex items-center transition mb-6">
                <span class="mr-1">⬅</span> Retour aux tâches
            </Link>

            <div class="bg-white border border-gray-200 rounded-xl p-8 shadow-sm">
                <h1 class="text-2xl font-bold text-gray-900 mb-6">Créer une tâche</h1>

                <form @submit.prevent="submit" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Titre</label>
                        <input
                            v-model="form.title"
                            type="text"
                            placeholder="Ex: Créer la maquette"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                        />
                        <p v-if="form.errors.title" class="text-red-500 text-xs mt-1">{{ form.errors.title }}</p>
                    </div>



                                        <div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
    <textarea
        v-model="form.description"
        placeholder="Décrivez les détails de la tâche..."
        rows="3"
        class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
    ></textarea>
    <p v-if="form.errors.description" class="text-red-500 text-xs mt-1">{{ form.errors.description }}</p>
</div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Projet</label>
                        <select
                            v-model="form.project_id"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                        >
                            <option value="">-- Sélectionner un projet --</option>
                            <option v-for="p in projects" :key="p.id" :value="p.id">{{ p.nom }}</option>
                        </select>
                        <p v-if="form.errors.project_id" class="text-red-500 text-xs mt-1">{{ form.errors.project_id }}</p>
                    </div>

                    <button
                        :disabled="form.processing"
                        class="w-full bg-indigo-600 text-white px-5 py-2.5 rounded-lg font-semibold hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition disabled:opacity-50"
                    >
                        Enregistrer
                    </button>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
