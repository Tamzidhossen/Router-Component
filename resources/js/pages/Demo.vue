<script setup>
const name = 'Demo Page';
</script>
<template>
    
    <div class="container mx-auto p-4">
        <h1 class="pb-10 text-2xl text-blue-300">Name: {{ name }}</h1>
        <h1 class="text-2xl text-red-400">Title: {{ $page.props.title }}</h1>
        <p>Desc: {{ $page.props.description }}</p>
    </div>
</template>