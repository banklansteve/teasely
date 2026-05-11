<template>
    <textarea
        ref="el"
        rows="2"
        :value="modelValue"
        :placeholder="placeholder"
        :disabled="disabled"
        class="textarea-autogrow w-full rounded-xl border border-slate-300 px-4 py-3 text-slate-700 outline-none ring-primary-200 transition-[height] placeholder:text-slate-400 focus:border-primary-400 focus:ring-2"
        style="resize: none; overflow: hidden; field-sizing: content; min-height: 3rem"
        @input="onInput"
    ></textarea>
</template>

<script setup>
import { nextTick, onMounted, ref, watch } from 'vue';

const props = defineProps({
    modelValue: { type: String, default: '' },
    placeholder: { type: String, default: '' },
    disabled: { type: Boolean, default: false },
});

const emit = defineEmits(['update:modelValue']);

const el = ref(null);

function syncHeight() {
    const textarea = el.value;
    if (!textarea) {
        return;
    }
    textarea.style.height = 'auto';
    textarea.style.height = `${textarea.scrollHeight}px`;
}

function onInput(e) {
    const v = e.target.value;
    emit('update:modelValue', v);
    nextTick(syncHeight);
}

onMounted(syncHeight);

watch(
    () => props.modelValue,
    () => nextTick(syncHeight),
);
</script>
