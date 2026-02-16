<template>
  <div class="min-h-screen bg-gray-100">
    <header class="bg-white shadow mb-8">
      <div class="max-w-4xl mx-auto px-6 py-4 flex items-center gap-8">
        <h1 class="text-xl font-bold text-gray-800">Gestión Cursos</h1>
        <nav class="flex gap-4">
          <RouterLink
            to="/courses"
            active-class="bg-gray-900 text-white"
            class="px-4 py-2 rounded-lg font-semibold text-gray-600 hover:bg-gray-100 transition"
          >
            Cursos
          </RouterLink>
          <RouterLink
            to="/students"
            active-class="bg-gray-900 text-white"
            class="px-4 py-2 rounded-lg font-semibold text-gray-600 hover:bg-gray-100 transition"
          >
            Estudiantes
          </RouterLink>
        </nav>
      </div>
    </header>

    <main class="max-w-4xl mx-auto px-6">
      <RouterView />
    </main>
  </div>
</template>

<script setup>
</script>