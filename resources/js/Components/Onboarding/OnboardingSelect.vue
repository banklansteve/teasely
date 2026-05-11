<template>
    <label class="block text-sm text-slate-700">
        {{ label }}
        <select
            :value="modelValue"
            class="mt-2 w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-slate-800 focus:border-primary-400 focus:outline-none focus:ring-2 focus:ring-primary-200"
            @change="$emit('update:modelValue', $event.target.value)"
        >
            <option disabled value="">Select…</option>
            <option v-for="o in options" :key="o" :value="o">{{ o }}</option>
        </select>
    </label>
</template>

<script setup>
defineProps({
    label: { type: String, required: true },
    modelValue: { type: String, default: '' },
    options: { type: Array, default: () => [] },
});

defineEmits(['update:modelValue']);
</script>
