<article {{ $attributes->merge(['class' => 'p-4 bg-white shadow rounded']) }}>
    <x-page-heading>{{$title}}</x-page-heading>
    {{ $slot }}
</article>