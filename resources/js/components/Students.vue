<template>
  <section>
    <h2 class="text-lg font-bold text-gray-700 mb-4">Estudiantes</h2>

    <form @submit.prevent="submitForm" class="flex flex-wrap gap-3 bg-gray-50 border border-gray-200 rounded-xl p-4 mb-6">
      <input
        v-model="form.name"
        placeholder="Nombre del estudiante"
        required
        class="flex-1 min-w-[180px] border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-gray-900"
      />
      <input
        v-model="form.email"
        placeholder="Email"
        required
        class="flex-1 min-w-[180px] border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-gray-900"
      />
      <select
        v-model="form.course_id"
        required
        class="flex-1 min-w-[180px] border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-gray-900 bg-white"
      >
        <option value="" disabled>Selecciona un curso</option>
        <option v-for="course in courses" :key="course.id" :value="course.id">
          {{ course.name }}
        </option>
      </select>
      <button type="submit" class="bg-gray-900 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:opacity-80 transition">
        {{ editingStudent ? 'Actualizar' : 'Crear' }}
      </button>
      <button v-if="editingStudent" type="button" @click="cancelEdit" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-semibold hover:opacity-80 transition">
        Cancelar
      </button>
    </form>

    <ul class="flex flex-col gap-3">
      <li
        v-for="student in students"
        :key="student.id"
        class="flex items-center gap-3 bg-gray-50 border border-gray-200 rounded-xl px-4 py-3"
      >
        <span class="flex-1 text-sm">
          <strong class="text-gray-800">{{ student.name }}</strong>
          <span class="text-gray-500"> ({{ student.email }})</span>
          <span class="text-gray-400"> — {{ student.course?.name ?? 'Sin curso' }}</span>
        </span>
        <button @click="startEdit(student)" class="bg-blue-500 text-white px-3 py-1.5 rounded-lg text-sm font-semibold hover:opacity-80 transition">
          Editar
        </button>
        <button @click="deleteStudent(student.id)" class="bg-red-500 text-white px-3 py-1.5 rounded-lg text-sm font-semibold hover:opacity-80 transition">
          Borrar
        </button>
      </li>
    </ul>
  </section>
</template>

<script setup>
import { ref, onMounted } from 'vue'

const students = ref([])
const courses = ref([])
const form = ref({ name: '', email: '', course_id: '' })
const editingStudent = ref(null)

onMounted(() => Promise.all([fetchStudents(), fetchCourses()]))

async function fetchStudents() {
  const res = await fetch('/api/students')
  students.value = await res.json()
}

async function fetchCourses() {
  const res = await fetch('/api/courses')
  courses.value = await res.json()
}

async function submitForm() {
  editingStudent.value ? await updateStudent() : await createStudent()
}

async function createStudent() {
  await fetch('/api/students', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(form.value)
  })
  resetForm()
  fetchStudents()
}

async function updateStudent() {
  await fetch(`/api/students/${editingStudent.value.id}`, {
    method: 'PUT',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(form.value)
  })
  resetForm()
  fetchStudents()
}

async function deleteStudent(id) {
  await fetch(`/api/students/${id}`, { method: 'DELETE' })
  fetchStudents()
}

function startEdit(student) {
  editingStudent.value = student
  form.value = { name: student.name, email: student.email, course_id: student.course_id }
}

function cancelEdit() { resetForm() }

function resetForm() {
  form.value = { name: '', email: '', course_id: '' }
  editingStudent.value = null
}
</script>