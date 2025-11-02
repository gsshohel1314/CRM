<script setup>
import { XMarkIcon } from '@heroicons/vue/24/solid';

defineProps({
    show: Boolean,
    title: String,
});

const emit = defineEmits(['close']);
</script>

<template>
    <div 
        v-if="show"
        class="overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 flex justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full"
    >
        <div 
            class="fixed inset-0 bg-black/40 backdrop-blur-xs transition-all" 
            @click="emit('close')"
        ></div>
        <div class="relative p-4 w-full max-w-4xl max-h-full">
            <div class="relative bg-white rounded-lg shadow-sm">
                <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">
                        {{ title }}
                    </h3>

                    <button 
                        @click="emit('close')"
                        class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center" 
                    >
                        <XMarkIcon class="size-5" />
                    </button>
                </div>

                <div class="p-4 md:p-5">
                    <slot />
                </div>
            </div>
        </div>
    </div>
</template>