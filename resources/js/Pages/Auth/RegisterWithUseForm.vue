<script setup>
import { useForm } from '@inertiajs/vue3'
import { computed } from 'vue';

const form = useForm({
  name: '',
  email: '',
  password: '',
  password_confirmation: '',
})

const errors = computed(()=>form.errors);
const submit = (e) => {
  form.submit(e.target[0].value, 'register', {
      onError: ()=>form.reset('password','password_confirmation'),
      onSuccess: ()=> form.reset(),
  }) 
}
</script>

<template>
  <div class="min-h-screen flex flex-col items-center justify-center bg-gray-100">
    <h1 class="text-4xl font-bold mb-4">Register</h1>

    <form @submit.prevent="submit" class="w-full max-w-sm bg-white p-6 rounded shadow">

      <!-- Name -->
      <div class="mb-4">
        <label class="block mb-2" for="name">Name</label>
        <input
          v-model="form.name"
          class="border py-2 px-3 w-full"
          id="name"
          type="text"
          placeholder="Your Name"
        />
        <div v-if="form.errors.name" class="text-red-400 font-bold">
          {{ form.errors.name }}
        </div>
      </div>

      <!-- Email -->
      <div class="mb-4">
        <label class="block mb-2" for="email">Email</label>
        <input
          v-model="form.email"
          class="border py-2 px-3 w-full"
          id="email"
          type="email"
          placeholder="Your Email"
        />
        <div v-if="form.errors.email" class="text-red-400 font-bold">
          {{ form.errors.email }}
        </div>
      </div>

      <!-- Password -->
      <div class="mb-4">
        <label class="block mb-2" for="password">Password</label>
        <input
          v-model="form.password"
          class="border py-2 px-3 w-full"
          id="password"
          type="password"
          placeholder="******"
        />
        <div v-if="form.errors.password" class="text-red-400 font-bold">
          {{ form.errors.password }}
        </div>
      </div>

      <!-- Confirm Password -->
      <div class="mb-6">
        <label class="block mb-2" for="password_confirmation">Confirm Password</label>
        <input
          v-model="form.password_confirmation"
          class="border py-2 px-3 w-full"
          id="password_confirmation"
          type="password"
          placeholder="******"
        />
      </div>

      <div class="flex items-center justify-between">
        <button
          :disabled="form.processing"
          class="bg-blue-500 hover:bg-blue-700 text-white py-2 px-4 rounded"
        >
          Register
        </button>
      </div>

    </form>
  </div>
</template>
