
<template>
  <div class="min-h-screen bg-gray-50">
    <!-- NAVBAR -->
    <nav :class="['sticky top-0 z-50 bg-white transition-shadow', isScrolled ? 'shadow-md' : '' ]">
      <div class="max-w-7xl mx-auto px-4">
        <div class="flex justify-between items-center h-16">
          
          <!-- Logo -->
          <div class="text-lg font-bold text-primary">
            MyApp
          </div>

          <!-- Desktop Menu -->
          <div class="hidden md:flex items-center space-x-6">
            <a href="#" class="text-gray-600 hover:text-primary">Home</a>
            <a href="#" class="text-gray-600 hover:text-primary">Explore</a>
            <a href="#" class="text-gray-600 hover:text-primary">Vendors</a>
            <a href="#" class="text-gray-600 hover:text-primary">Pricing</a>

            <!-- CTA -->
            <button class="bg-primary text-white px-4 py-2 rounded-xl">
              Get Started
            </button>
          </div>

          <!-- Mobile Button -->
          <button
            @click="toggleMenu"
            class="md:hidden text-gray-700 focus:outline-none"
          >
            <svg
              xmlns="http://www.w3.org/2000/svg"
              class="h-6 w-6"
              fill="none"
              viewBox="0 0 24 24"
              stroke="currentColor"
            >
              <path
                v-if="!isOpen"
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M4 6h16M4 12h16M4 18h16"
              />
              <path
                v-else
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M6 18L18 6M6 6l12 12"
              />
            </svg>
          </button>
        </div>
      </div>

      <!-- Mobile Menu -->
      <div
        v-if="isOpen"
        class="md:hidden px-4 pb-4 space-y-3 bg-white border-t"
      >
        <a href="#" class="block text-gray-700">Home</a>
        <a href="#" class="block text-gray-700">Explore</a>
        <a href="#" class="block text-gray-700">Vendors</a>
        <a href="#" class="block text-gray-700">Pricing</a>

        <button class="w-full bg-primary text-white py-2 rounded-xl">
          Get Started
        </button>
      </div>
    </nav>

    <!-- PAGE CONTENT -->
    <main class="max-w-7xl mx-auto p-4">
      <slot />
    </main>

    <!-- FOOTER -->
    <footer class="text-center text-sm text-gray-500 py-6">
      © 2026 MyApp. All rights reserved.
    </footer>
  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue'

const isOpen = ref(false)
const isScrolled = ref(false)

const toggleMenu = () => {
  isOpen.value = !isOpen.value
}

const handleScroll = () => {
  isScrolled.value = window.scrollY > 10
}

onMounted(() => {
  window.addEventListener('scroll', handleScroll)
})

onUnmounted(() => {
  window.removeEventListener('scroll', handleScroll)
})

</script>