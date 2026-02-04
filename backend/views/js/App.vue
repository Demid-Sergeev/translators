<template>
  <div class='container'>
    <a-typography-title>Vue Library App</a-typography-title>
    <router-view></router-view>
  </div>
</template>

<script>
import TranslatorsList from './TranslatorsList.vue';
import TranslatorItem from './TranslatorItem.vue';

export default {
  components: {
    TranslatorsList,
    TranslatorItem
  }
}
</script>

<style scoped>
.container {
  padding: 2%;
}
</style>