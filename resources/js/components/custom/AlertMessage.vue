<script setup>
const props = defineProps(['message', 'type']);
const type = props.type;
</script>
<template>
    <div class="bg-white shadow-md rounded px-8 py-4 mb-4">
        <div class="flex items-center">
            <p class="text-sm font-medium" :style="type==success? 'text-green-500':'text-red-500'">{{ message }} - {{ type }}</p>
        </div>
    </div>
</template>