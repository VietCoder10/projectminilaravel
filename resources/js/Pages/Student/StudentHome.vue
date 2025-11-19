<script setup>
import { ref } from 'vue'
import { router, Link } from '@inertiajs/vue3'

// Props từ Inertia
const props = defineProps({
  students: { type: Array, default: () => [] },
  links: { type: Array, default: () => [] },
  keyword: { type: String, default: '' }
})

const keywordRef = ref(props.keyword)

const search = () => {
  router.get('/students', { keyword: keywordRef.value }, { preserveState: true, replace: true })
}

const onEnter = (e) => {
  if (e.key === 'Enter') search()
}

const deleteStudent = (id) => {
  if (confirm('Bạn có chắc chắn muốn xóa không?')) {
    router.delete(`/students/delete/${id}`, {
      preserveState: true,
      onSuccess: () => alert('Xóa thành công!')
    })
  }
}

const goPage = (url) => {
  if (!url) return
  router.get(url, {}, { preserveState: true, replace: true })
}
</script>

<template>
  <div class="min-h-screen bg-gray-100 p-6 w-full">
    <!-- Header + Search -->
    <div class="flex flex-col md:flex-row items-center justify-between mb-6 gap-4 w-full">
      <Link href="/students/create" class="bg-blue-600 text-white px-4 py-2 rounded shadow hover:bg-blue-500 transition">
        Add a new student
      </Link>

      <div class="flex gap-2 w-full">
        <input
          v-model="keywordRef"
          @keyup.enter="onEnter"
          type="text"
          placeholder="Tìm kiếm sinh viên..."
          class="flex-1 w-full px-3 py-2 border rounded shadow focus:outline-none focus:ring-2 focus:ring-blue-400"
        />
        <button
          @click="search"
          class="bg-gray-600 text-white px-4 py-2 rounded shadow hover:bg-gray-500 transition"
        >
          Tìm kiếm
        </button>
      </div>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto bg-white rounded shadow w-full">
      <table class="min-w-full w-full divide-y divide-gray-200">
        <thead class="bg-gray-800 text-white">
          <tr>
            <th class="px-4 py-2 text-center">STT</th>
            <th class="px-4 py-2 text-left">Tên sinh viên</th>
            <th class="px-4 py-2 text-center">Mã sinh viên</th>
            <th class="px-4 py-2 text-center">Lớp</th>
            <th class="px-4 py-2 text-center">Hành động</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
          <tr v-for="(student, index) in students" :key="student.student_id" class="hover:bg-gray-100">
            <td class="px-4 py-2 text-center">{{ index + 1 }}</td>
            <td class="px-4 py-2">
              <Link :href="`/students/${student.student_id}`" class="font-semibold text-blue-600 hover:underline">
                {{ student.namestd || 'Chưa có tên' }}
              </Link>
            </td>
            <td class="px-4 py-2 text-center">{{ student.codestd || '-' }}</td>
            <td class="px-4 py-2 text-center">
              <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-sm font-medium">
                {{ student.classes?.classname || '-' }}
              </span>
            </td>
            <td class="px-4 py-2 text-center flex justify-center gap-2">
              <Link
                :href="`/students/${student.student_id}/edit`"
                class="bg-yellow-400 text-black px-3 py-1 rounded hover:bg-yellow-300 transition text-sm"
              >
                Edit
              </Link>
              <button
                @click="deleteStudent(student.student_id)"
                class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-400 transition text-sm"
              >
                Delete
              </button>
            </td>
          </tr>

          <tr v-if="students.length === 0">
            <td colspan="5" class="text-center py-6 text-gray-500">Không có dữ liệu</td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <div class="flex justify-center mt-6 gap-2 flex-wrap w-full">
      <button
        v-for="link in links"
        :key="link.label"
        v-html="link.label"
        @click="goPage(link.url)"
        :disabled="!link.url"
        class="px-3 py-1 rounded border border-gray-300 bg-white text-gray-700 hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed"
        :class="{'bg-blue-600 text-white border-blue-600': link.active}"
      >
      </button>
    </div>
  </div>
</template>
