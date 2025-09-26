@push('head')
    <link
        href="/favicon.svg"
        id="icon"
        rel="icon"
    >
    @vite(['resources/scss/admin.scss'])
    @vite(['resources/js/admin.js'])
@endpush

<p class="h2 n-m font-thin v-center">
    <span class="m-l d-none d-sm-block">
        <img src="/logo.svg" alt="Leadgets">
    </span>
</p>
