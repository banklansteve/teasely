<template>
    <label class="block text-sm text-slate-700">
        {{ label }}
        <textarea
            :value="modelValue"
            rows="2"
            class="mt-2 w-full resize-none rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 focus:border-primary-400 focus:outline-none focus:ring-2 focus:ring-primary-200"
            @input="$emit('update:modelValue', $event.target.value)"
        ></textarea>
    </label>
</template>

<script setup>
defineProps({
    label: { type: String, required: true },
    modelValue: { type: String, default: '' },
});

defineEmits(['update:modelValue']);
</script>
