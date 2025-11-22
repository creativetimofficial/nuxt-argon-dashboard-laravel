<!--
=========================================================
* Nuxt Argon Dashboard 2 PRO - v2.0.0
=========================================================
* Product Page: https://creative-tim.com/product/nuxt-argon-dashboard-laravel
* Copyright 2022 Creative Tim (https://www.creative-tim.com)
Coded by www.creative-tim.com
=========================================================
* The above copyright notice and this permission notice shall be included in all copies or substantial portions of the Software.
-->
<script setup>
try {
  await navigateTo("/dashboards/default");
} catch (error) {
  // Ignora erros de navegação (ex: quando já está na página de destino)
  console.warn("Navigation error:", error);
}
</script>
