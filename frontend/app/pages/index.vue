<template>
  <div>
    <h1>Health Professionals</h1>
    <ul>
      <li v-for="healthProfessional in healthProfessionals">{{healthProfessional.name}}</li>
    </ul>
  </div>
</template>

<script setup lang="ts">
const healthProfessionals = ref<any>();

onMounted(async () => {
  healthProfessionals.value = await getData()
})

async function getData(): Promise<any> {
  const url = "https://laravel.dev.test/api/health-professionals";
  try {
    const response = await fetch(url);
    if (!response.ok) {
      throw new Error(`Response status: ${response.status}`);
    }

    return await response.json();
  } catch (error: any) {
    console.error(error.message);
  }
}
</script>

<style scoped></style>
