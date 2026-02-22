<template>
    <div v-if="visible" class="modal-overlay" @click="close">
        <XMarkIcon class="close-icon" @click.stop="close" />
        <img :src="imageSrc" class="modal-image" @click.stop />
    </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import { XMarkIcon } from '@heroicons/vue/24/solid';

const visible = ref(false);
const imageSrc = ref('');

const showImage = (src) => {
    imageSrc.value = src;
    visible.value = true;
};

const close = () => {
    visible.value = false;
};

const handleEvent = (e) => {
    showImage(e.detail);
};

onMounted(() => {
    window.addEventListener('preview-image', handleEvent);
});

onUnmounted(() => {
    window.removeEventListener('preview-image', handleEvent);
});
</script>

<style>
.modal-overlay {
    position: fixed;
    top: 0; left: 0; right: 0; bottom: 0;
    background: rgba(0, 0, 0, 0.8);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 9999;
}

.modal-image {
    max-width: 90%;
    max-height: 90%;
    border-radius: 8px;
}

/* Close button styling */
.close-icon {
    position: absolute;
    top: 20px;
    right: 20px;
    width: 30px;
    height: 30px;
    color: white;
    cursor: pointer;
}
</style>
