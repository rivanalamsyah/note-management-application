@props(['content'])

<div class="prose dark:prose-invert max-w-none">
    {!! Str::markdown($content) !!}
</div>
