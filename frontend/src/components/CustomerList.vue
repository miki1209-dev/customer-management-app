<template>
  <h2>顧客一覧</h2>
  <p v-if="errorMessage">{{ errorMessage }}</p>
  <ul>
    <li v-for="customer in customers" :key="customer.id">
      {{ customer.name }}
    </li>
  </ul>
</template>

<script setup>
  import axios from "axios";
  import { onMounted, ref } from "vue";

  const customers = ref([]);
  const errorMessage = ref("");

  onMounted(async () => {
    try {
      const response = await axios.get(
        `${import.meta.env.VITE_API_BASE_URL}/customers`,
        {
          withCredentials: true,
        }
      );
      if (response.data.status === "success") {
        customers.value = response.data.data;
      } else {
        errorMessage.value = "データの取得に失敗しました";
      }
    } catch (error) {
      errorMessage.value = "予期せぬエラーが発生しました";
      console.error("予期せぬエラーが発生しました", error);
    }
  });
</script>
