<script setup>
import { Link, router , Head } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
 
</script>
<template>
  <AuthenticatedLayout>
 <Head title="Accueil" />
    <div class="p-6">
      <h1 class="text-2xl font-bold">Accueil</h1>
 
      <Link href="/project" class="text-blue-500 underline">
        Voir les projects
    </Link>
    </div>
  </AuthenticatedLayout>
</template>