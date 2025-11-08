import { createApp } from 'vue'
import App from './App.vue'
import router from './router'
import Default from './Layout/Wrapper/index.vue'
import Blank from './Layout/Wrapper/blank.vue'
import Client from './Layout/Wrapper/client.vue'
import HomePage from './Layout/Wrapper/home_page.vue'
import Toaster from "@meforma/vue-toaster";
const app = createApp(App)

app.use(router)
app.use(Toaster, {
    position: "top-right",
  });
app.component("default-layout", Default);
app.component("auth-layout", Blank);
app.component("client-layout", Client);
app.component("home-layout", HomePage);

app.mount("#app")