<div class="pointer-events-none absolute inset-0 z-20 hidden min-[1600px]:block" aria-label="Iklan sponsor sisi kiri dan kanan">
    <div class="sticky top-20 mx-auto grid h-fit max-w-[1600px] grid-cols-[160px_minmax(0,1fr)_160px] gap-6 px-4">
        <div class="pointer-events-auto max-h-[calc(100vh-6rem)] overflow-y-auto">
            <x-sponsor-slot placement="left_rail" />
        </div>

        <div aria-hidden="true"></div>

        <div class="pointer-events-auto max-h-[calc(100vh-6rem)] overflow-y-auto">
            <x-sponsor-slot placement="right_rail" />
        </div>
    </div>
</div>
