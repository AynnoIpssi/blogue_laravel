<x-app-layout>
    <section class="post-channel">
        <section class="filter-part"><x-filter-bar /></section>
        @foreach ($posts as $post)
            <x-post-card :post="$post" />
        @endforeach
    </section>
</x-app-layout>