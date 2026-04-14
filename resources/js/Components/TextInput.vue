<script setup>
import { computed, onMounted, ref } from 'vue';

const props = defineProps({
    variant: {
        type: String,
        default: 'default',
    },
});

const model = defineModel({
    type: String,
    required: true,
});

const input = ref(null);

const inputClass = computed(() =>
    props.variant === 'ghost' ? 'input-ui-ghost' : 'input-ui',
);

onMounted(() => {
    if (input.value.hasAttribute('autofocus')) {
        input.value.focus();
    }
});

defineExpose({ focus: () => input.value.focus() });
</script>

<template>
    <input
        ref="input"
        v-bind="$attrs"
        v-model="model"
        :class="inputClass"
    />
</template>
