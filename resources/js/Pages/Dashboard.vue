<script setup>
import { Link } from '@inertiajs/vue3'
// Sử dụng SPA tránh reload lại trang
</script>

<template>
  <main class="min-h-screen bg-gray-100 flex flex-col">
    <!-- Header -->
    <header class="bg-indigo-400 text-white shadow-md">
      <div class="max-w-7xl mx-auto flex items-center justify-between p-4">
        <h1 class="text-2xl font-bold">My Website</h1>
        <nav class="space-x-4">
          <Link 
            href="/" 
            class="px-3 py-2 rounded-md hover:bg-indigo-500 transition"
          >
            Home
          </Link>
          <Link 
            href="/about" 
            class="px-3 py-2 rounded-md hover:bg-indigo-500 transition"
          >
            About
          </Link>
          <Link 
            href="/students" 
            class="px-3 py-2 rounded-md hover:bg-indigo-500 transition"
          >
            Student Management
          </Link>
        </nav>
      </div>
    </header>

    <!-- Main Content -->
    <article class="flex-1 max-w-7xl mx-auto p-6">
      <slot />
    </article>

    <!-- Footer -->
    <footer class="bg-gray-200 text-gray-700 text-center p-4 mt-auto">
      &copy; {{ new Date().getFullYear() }} My Website. All rights reserved.
    </footer>
  </main>
</template>
