<script setup>
defineProps({
    book: { type: Object, required: true },
});
</script>

<template>
    <RouterLink :to="`/books/${book.id}`" class="group bg-white rounded-xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col">
        <img :src="book.cover_url" :alt="book.title" class="h-60 w-full object-cover bg-slate-100"/>
        <div class="p-4 flex-1 flex flex-col justify-between">
            <div>
                <h3 class="font-semibold text-slate-900 group-hover:text-indigo-600 line-clamp-1">
                    {{ book.title }}
                </h3>
                <p class="text-sm text-slate-500 mt-1">by {{ book.author?.name }}</p>
            </div>
            <p class="mt-3 text-sm font-bold text-indigo-600">{{ book.formatted_price }}</p>
        </div>
    </RouterLink>
</template>