<x-layouts.app :title="$title" :description="$description">
    <div class="mx-auto max-w-[1200px] px-4 py-10 sm:px-6 md:py-16">
        <x-empty-state
            :title="$heading"
            :description="$description"
            action-label="Lihat Lowongan Aktif"
            :action-url="route('jobs.index')"
        />
    </div>
</x-layouts.app>
