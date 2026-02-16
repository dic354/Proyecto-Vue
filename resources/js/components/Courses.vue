<template>
  <section>
    <h2 class="text-lg font-bold text-gray-700 mb-4">Cursos</h2>

    <form @submit.prevent="submitForm" class="flex flex-wrap gap-3 bg-gray-50 border border-gray-200 rounded-xl p-4 mb-6">
      <input
        v-model="form.name"
        placeholder="Nombre del curso"
        required
        class="flex-1 min-w-[180px] border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-gray-900"
      />
      <input
        v-model="form.description"
        placeholder="Descripción"
        class="flex-1 min-w-[180px] border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-gray-900"
      />
      <button type="submit" class="bg-gray-900 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:opacity-80 transition">
        {{ editingCourse ? 'Actualizar' : 'Crear' }}
      </button>
      <button v-if="editingCourse" type="button" @click="cancelEdit" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-semibold hover:opacity-80 transition">
        Cancelar
      </button>
    </form>

    <ul class="flex flex-col gap-3">
      <li
        v-for="course in courses"
        :key="course.id"
        class="flex items-center gap-3 bg-gray-50 border border-gray-200 rounded-xl px-4 py-3"
      >
        <span class="flex-1 text-sm">
          <strong class="text-gray-800">{{ course.name }}</strong>
          <span class="text-gray-500"> — {{ course.description }}</span>
        </span>
        <button @click="startEdit(course)" class="bg-blue-500 text-white px-3 py-1.5 rounded-lg text-sm font-semibold hover:opacity-80 transition">
          Editar
        </button>
        <button @click="deleteCourse(course.id)" class="bg-red-500 text-white px-3 py-1.5 rounded-lg text-sm font-semibold hover:opacity-80 transition">
          Borrar
        </button>
      </li>
    </ul>
  </section>
</template>

<script setup>
import { ref, onMounted } from 'vue'

const courses = ref([])
const form = ref({ name: '', description: '' })
const editingCourse = ref(null)

onMounted(() => fetchCourses())

async function fetchCourses() {
  const res = await fetch('/api/courses')
  courses.value = await res.json()
}

async function submitForm() {
  editingCourse.value ? await updateCourse() : await createCourse()
}

async function createCourse() {
  await fetch('/api/courses', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(form.value)
  })
  resetForm()
  fetchCourses()
}

async function updateCourse() {
  await fetch(`/api/courses/${editingCourse.value.id}`, {
    method: 'PUT',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(form.value)
  })
  resetForm()
  fetchCourses()
}

async function deleteCourse(id) {
  await fetch(`/api/courses/${id}`, { method: 'DELETE' })
  fetchCourses()
}

function startEdit(course) {
  editingCourse.value = course
  form.value = { name: course.name, description: course.description }
}

function cancelEdit() { resetForm() }

function resetForm() {
  form.value = { name: '', description: '' }
  editingCourse.value = null
}
</script>