@push('head')
    <link
        href="/favicon.svg"
        id="icon"
        rel="icon"
    >
    @vite(['resources/scss/orchid.scss'])
    @vite(['resources/js/orchid.js'])
@endpush

<p class="h2 n-m font-thin v-center">
    <span class="m-l d-none d-sm-block">
        <img src="/logo.svg" alt="Leadgets">
    </span>
</p>
