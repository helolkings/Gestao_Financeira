<template>
  <transition name="fade">
  </transition>
</template>
<script setup lang="ts">
defineProps<{
  isLoading: boolean
}>()
</script>

<style scoped>
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.2s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}
</style>