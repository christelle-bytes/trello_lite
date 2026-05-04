<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head  ,Link} from '@inertiajs/vue3';
import { usePage } from '@inertiajs/vue3'


const user = usePage().props.auth.user


const props=defineProps({
    projects:Array
})

</script>


<template>
  <Head title="Liste des Projets" />

  <AuthenticatedLayout>
    <div class="py-12 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
      
      <!-- Header avec Titre et Bouton Créer -->
      <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8 gap-4">
        <div>
          <Link href="home" class="text-sm text-gray-500 hover:text-indigo-600 flex items-center transition mb-2">
            <span class="mr-1">⬅</span> Retour au tableau de bord
          </Link>
          <h1 class="text-3xl font-bold text-gray-900 tracking-tight">
            Mes Projets
          </h1>
        </div>

        <Link  v-if="user.role === 'admin'" href="/project/create"
          class="inline-flex items-center justify-center bg-indigo-600 text-white px-5 py-2.5 rounded-lg font-semibold shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition-all duration-200"
        >
          <span class="mr-2 text-lg">+</span> Créer un Projet
        </Link>
      </div>

      <!-- Grille des Projets -->
      <div v-if="projects.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div 
          v-for="p in projects" 
          :key="p.id"
          class="bg-white border border-gray-200 rounded-xl p-6 shadow-sm hover:shadow-md transition-shadow duration-300 flex flex-col justify-between"
        >
          <div>
            <div class="flex items-center justify-between mb-4">
              <span class="bg-indigo-100 text-indigo-700 text-xs font-bold px-2.5 py-0.5 rounded-full uppercase">
               By {{ p.user.name }}
              </span>
              <span class="text-gray-400 text-sm">#{{ p.id }}</span>
            </div>
            
            <h2 class="text-xl font-bold text-gray-800 mb-2">
              {{ p.nom }}
            </h2>
            
            <p class="text-gray-600 text-sm line-clamp-2">
              Cliquez pour voir les détails de ce projet et gérer les tâches associées.
            </p>
          </div>

          <div class="mt-6 pt-4 border-t border-gray-100 flex justify-end">
            <button class="text-indigo-600 font-medium hover:text-indigo-800 transition text-sm">
               <Link :href="user.role === 'admin' ? '/tasks' : '/my-tasks'" class="text-indigo-600 font-medium hover:text-indigo-800 transition text-sm">
    Voir les tâches <span>→</span>
               </Link>
             
            </button>
          </div>
        </div>
      </div>

      <!-- État vide (si aucun projet) -->
      <div v-else class="text-center py-20 bg-gray-50 rounded-2xl border-2 border-dashed border-gray-300">
        <p class="text-gray-500 text-lg">Aucun projet pour le moment.</p>
        <p class="text-gray-400 mb-6">Commencez par en créer un nouveau !</p>
      </div>

    </div>
  </AuthenticatedLayout>
</template>


<style scoped>


</style>