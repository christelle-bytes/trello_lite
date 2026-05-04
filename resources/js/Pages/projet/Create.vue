<script setup>
import { useForm } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, Link } from '@inertiajs/vue3'

const form = useForm({ nom: '' })

function submit() {
    form.post('/project', { forceFormData: true })
}
</script>

<template>
    <Head title="Créer un Projet" />
    <AuthenticatedLayout>
        <div class="py-12 px-4 sm:px-6 lg:px-8 max-w-2xl mx-auto">

            <Link href="/project" class="text-sm text-gray-500 hover:text-indigo-600 flex items-center transition mb-6">
                <span class="mr-1">⬅</span> Retour aux projets
            </Link>

            <div class="bg-white border border-gray-200 rounded-xl p-8 shadow-sm">
                <h1 class="text-2xl font-bold text-gray-900 mb-6">Créer un projet</h1>

                <form @submit.prevent="submit" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nom du projet</label>
                        <input
                            v-model="form.nom"
                            type="text"
                            placeholder="Ex: Refonte site web"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                        />
                        <p v-if="form.errors.nom" class="text-red-500 text-xs mt-1">{{ form.errors.nom }}</p>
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
