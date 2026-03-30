<template>
    <div class="p-10 text-center">
        <h1 class="text-2xl font-bold">Server Pulse Tracker</h1>
        <div class="mt-4 text-6xl font-mono text-blue-600">
            {{ pulseValue ?? 'Waiting...' }}
        </div>
        <p class="text-gray-500 mt-2">This updates automatically via WebSockets</p>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';

const pulseValue = ref(null);

onMounted(() => {
    window.Echo.channel('pulse-tracker')
        .listen('.pulse.updated', (data) => {
            console.log('Pulse received!', data);
            pulseValue.value = data.value;
        });
});
</script>