@props([
    'title',
    'description',
])

<div class="flex w-full flex-col text-neutral-950 text-center">
    <flux:heading size="xl" class="text-neutral-950">{{ $title }}</flux:heading>
    <flux:subheading class="text-neutral-700">{{ $description }}</flux:subheading>
</div>
