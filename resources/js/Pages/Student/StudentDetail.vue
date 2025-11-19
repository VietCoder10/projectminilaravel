<script setup>
import { defineProps } from 'vue'

// Nhận student từ backend
const props = defineProps({
  student: {
    type: Object,
    required: true
  }
})
</script>

<template>
  <div class="w-full min-h-screen p-6 bg-gray-100 flex justify-center">
    <div class="bg-white p-6 rounded shadow-md w-full max-w-xl">
      <h1 class="text-3xl font-bold mb-6 text-center">Thông tin cá nhân</h1>

      <!-- Ảnh sinh viên -->
      <div class="flex justify-center mb-6">
        <img
          :src="`/images/${props.student.image_path}`"
          alt="Ảnh sinh viên"
          class="w-64 h-64 object-cover rounded border border-gray-300"
        />
      </div>

      <!-- Thông tin chi tiết -->
      <table class="w-full text-left text-lg border-collapse">
        <tbody>
          <tr class="border-b">
            <th class="py-2 font-medium w-1/3">Họ tên:</th>
            <td class="py-2">{{ props.student.namestd || '-' }}</td>
          </tr>
          <tr class="border-b">
            <th class="py-2 font-medium">Ngày sinh:</th>
            <td class="py-2">{{ props.student.datestd || '-' }}</td>
          </tr>
          <tr class="border-b">
            <th class="py-2 font-medium">Mã sinh viên:</th>
            <td class="py-2">{{ props.student.codestd || '-' }}</td>
          </tr>
          <tr class="border-b">
            <th class="py-2 font-medium">Lớp:</th>
            <td class="py-2">{{ props.student.classes?.classname || '-' }}</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>
