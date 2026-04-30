<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';


const props=defineProps({
    tasks:Array
})


</script>


<template>
    <Head title="Liste des des tâches" />
    <AuthenticatedLayout>

<h1>Bienvenue a vos liste de taches</h1>

<div v-for="task in tasks"
:key="task.id">
<h2>{{ task.title }}</h2>
<h2>{{ task.status }}</h2>
<h2>{{ task.project_id }}</h2>
</div>
</AuthenticatedLayout>
</template>


<style scoped>


</style>