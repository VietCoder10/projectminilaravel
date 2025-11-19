<script setup>
import { useForm } from '@inertiajs/vue3'

const form = useForm({
  name: '',
  email: '',
  password: '',
  password_confirmation: ''
})

const handleStart = () => console.log('Submitting...')
const handleError = () => console.log('Validation error')
const handleSuccess = () => {
  console.log('Register success!')
  form.reset() // reset form sau khi submit
}
</script>

<template>
  <form @submit.prevent="form.post('/login', { onSuccess: handleSuccess })" class="flex flex-col gap-4 max-w-md mx-auto mt-10">
    <label>Email:</label>
    <input v-model="form.email" class="border px-3 py-2" type="email" />
    <div v-if="form.errors.email" class="text-red-500">{{ form.errors.email }}</div>

    <label>Password:</label>
    <input v-model="form.password" class="border px-3 py-2" type="password" />
    <div v-if="form.errors.password" class="text-red-500">{{ form.errors.password }}</div>

    <button type="submit" class="bg-amber-400 px-4 py-2 rounded shadow" :disabled="form.processing">
      Login
    </button>
  </form>
</template>
