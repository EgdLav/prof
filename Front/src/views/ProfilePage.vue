<template>
  <div id="profile-page" class="page">
    <div class="profile-header">
      <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=500&q=80" alt="Аватар пользователя" class="profile-avatar">
      <h2 class="profile-username">{{ data.nickname }}</h2>
      <div class="profile-stats">
        <div class="stat">
          <div class="stat-value">24</div>
          <div class="stat-label">Публикации</div>
        </div>
        <div class="stat">
          <div class="stat-value">1.2K</div>
          <div class="stat-label">Лайки</div>
        </div>
        <div class="stat">
          <div class="stat-value">356</div>
          <div class="stat-label">Подписчики</div>
        </div>
      </div>
    </div>

    <div class="posts-grid">
      <div v-for="post in data.posts" class="post-card">
        <img v-if="post.img"
             :src="post.img"
             alt="Изображение публикации" class="post-image">
        <div class="post-content">
          <h3 class="post-title">{{post.title}}</h3>
          <p class="post-text">{{post.description}}</p>
          <div class="post-meta">
            <span class="post-date"><i class="far fa-calendar"></i>{{post.created_at}}</span>
            <span class="post-likes"><i class="fas fa-heart"></i>{{post.count_likes}}</span>
          </div>
          <div class="post-actions">
            <button class="like-btn" :class="post.liked_it ? 'liked' : ''" @click="like(post.id, post.liked_it)">
              <i class="fa-heart" :class="post.liked_it ? 'fas' : 'far' "></i> {{post.liked_it ? 'Убрать лайк' : 'Лайк'}}
            </button>
            <a href="#" class="author-btn">
              <a @click.prevent="router.push(`/user/${post.post_maker_id}`)">Автор</a>
            </a>
          </div>
          <button class="btn btn-outline" @click="router.push(`/edit/${post.id}`)"><i class="fas fa-edit"></i> Редактировать</button>
          <button class="btn btn-danger" @click="deletePost(post.id)"><i class="fas fa-trash"></i> Удалить</button>
        </div>
      </div>

    </div>

    <!-- Пагинация -->
    <ul class="pagination">
      <li><a v-for="i in pages" :class="i === page ? 'active' : ''" @click.prevent="changePage(i)">{{i}}</a></li>
    </ul>
  </div>
</template>

<script setup>
import $fetch from "@/fetch/fetch.js";
import {useRoute, useRouter} from "vue-router";
import {computed, ref} from 'vue';

const route = useRoute();
const router = useRouter();
const data = ref(null)
const page = ref(1);

const user = route.params.id;

async function getPosts() {
  const response = await $fetch(`/user/${user}`,'get', {page: page.value});
  data.value = response
  console.log(response)
}
function changePage(p) {
  page.value = p
  getPosts()
}
async function like(id, liked_it) {
  if (liked_it) {
    const response = await $fetch(`/posts/${id}/like`, 'delete');
  } else {
    const response = await $fetch(`/posts/${id}/like`, 'post');
  }
  getPosts()
}
async function deletePost(id) {
  await $fetch(`/posts/${id}`, 'delete');
  await getPosts();
}
const pages = computed(function() {
  const min = Math.max(2, page.value - 1);
  const max = Math.max(4, page.value + 1);
  const pages = [1]
  for(let i = min; i <= max; i++) pages.push(i);
  return pages;
})

getPosts()
</script>

<style scoped>

</style>