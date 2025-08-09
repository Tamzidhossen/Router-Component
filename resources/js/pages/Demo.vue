<script setup>
const name = 'Demo Page';
// const props = defineProps(['title', 'description', 'currency', 'population']);   //OR
import { usePage } from '@inertiajs/vue3';
import AlertMessage from '@/components/custom/AlertMessage.vue';
import CardMessage from '@/components/custom/CardDemo.vue';
const props = usePage().props;

</script>
<template>
    
    <div class="container mx-auto p-4">
        <h1 class="pb-10 text-2xl text-blue-300">Name: {{ name }}</h1>
        <h1 class="text-2xl text-red-400">Title: {{ $page.props.title }}</h1>
        <p>Desc: {{ $page.props.description }}</p>
        <p>population: {{ props.population }}</p>
        <p>currency: {{ props.currency }}</p>
        <p><AlertMessage message="This is a message" type="success"/></p>
        <p><AlertMessage message="This is a message" type="error"/></p>

        <p><CardMessage title="John Joe" location="Dhaka, Bangladesh" time="50" tourPlan="23"/></p>
    </div>
</template>