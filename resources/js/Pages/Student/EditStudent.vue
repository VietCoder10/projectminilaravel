<script setup>
import { useForm } from '@inertiajs/vue3'

const props = defineProps({
    student: { type: Object, required: true },
  classes: { type: Array, default: () => [] }
})

const form = useForm({
  student_id: props.student.student_id,
  namestd: props.student.namestd,
  datestd: props.student.datestd,
  codestd: props.student.codestd,
  class_id: props.student.class_id,
  image_path: null
})


const handleFileChange = (event) => {
  form.image_path = event.target.files[0]
}

const submit = () => {
  form.put(`/students/update/${form.student_id}`, {
    onSuccess: () => form.reset(),
    onError: (errors) => console.log('Validation errors:', errors)
  })
}
</script>

<template>
  <div class="min-h-screen flex items-center justify-center bg-gray-100 p-6">
    <div class="bg-white rounded-xl shadow-lg w-full max-w-lg p-8">
      <h1 class="text-3xl font-bold text-center mb-8 text-gray-800">Sửa thông tin sinh viên</h1>

      <form @submit.prevent="submit" enctype="multipart/form-data" class="flex flex-col gap-6">
        <!-- Image -->
        <div class="flex flex-col">
          <label class="text-gray-700 font-semibold mb-2">Ảnh sinh viên</label>
          <input 
            type="file" 
            @change="handleFileChange" 
            class="border border-gray-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-blue-400"
          />
          <p v-if="form.errors.image_path" class="text-red-500 text-sm mt-1">{{ form.errors.image_path }}</p>
        </div>

        <!-- Name -->
        <div class="flex flex-col">
          <label class="text-gray-700 font-semibold mb-2">Tên sinh viên</label>
          <input 
            type="text" 
            v-model="form.namestd" 
            placeholder="Nhập tên sinh viên" 
            class="border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-400"
          />
          <p v-if="form.errors.namestd" class="text-red-500 text-sm mt-1">{{ form.errors.namestd }}</p>
        </div>

        <!-- Date of birth -->
        <div class="flex flex-col">
          <label class="text-gray-700 font-semibold mb-2">Ngày sinh</label>
          <input 
            type="date" 
            v-model="form.datestd" 
            class="border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-400"
          />
          <p v-if="form.errors.datestd" class="text-red-500 text-sm mt-1">{{ form.errors.datestd }}</p>
        </div>

        <!-- Student Code -->
        <div class="flex flex-col">
          <label class="text-gray-700 font-semibold mb-2">Mã sinh viên</label>
          <input 
            type="text" 
            v-model="form.codestd" 
            placeholder="Nhập mã sinh viên" 
            class="border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-400"
          />
          <p v-if="form.errors.codestd" class="text-red-500 text-sm mt-1">{{ form.errors.codestd }}</p>
        </div>

        <!-- Choose a class -->
        <div class="flex flex-col">
          <label class="text-gray-700 font-semibold mb-2">Chọn lớp</label>
          <select 
            v-model="form.class_id" 
            class="border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-400">
            <option value="" disabled>-- Chọn lớp --</option>
            <option v-for="item in props.classes" :key="item.class_id" :value="item.class_id">
              {{ item.classname }}
            </option>
          </select>
          <p v-if="form.errors.class_id" class="text-red-500 text-sm mt-1">{{ form.errors.class_id }}</p>
        </div>

        <!-- Submit -->
        <button 
          type="submit" 
          class="bg-blue-600 text-white font-semibold py-3 rounded-lg hover:bg-blue-500 transition-colors shadow-md">
          Update Student
        </button>
      </form>
    </div>
  </div>
</template>
