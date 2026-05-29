import Vue from 'vue';
import axios from 'axios';
import App from './App.vue';

window.axios = axios;

const app = new Vue({
  el: '#app',
  components: { App },
  render: h => h(App)
});