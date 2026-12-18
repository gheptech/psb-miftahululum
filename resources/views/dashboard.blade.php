<x-app-layout>
    @php
        $tahunAjaran = \App\Models\TahunAjaran::where('status', true)->first();
    @endphp
    <x-slot name="title">Dashboard PSB TA : {{ $tahunAjaran->name }}</x-slot>
    <section class="content">
        <div class="container-fluid">
            @if (Auth::user()->type == 'user')
                <livewire:dashboard.dashboard-user /> 
            @elseif (Auth::user()->type == 'adminPsb')
                <livewire:dashboard.dashboard-admin-psb /> 
            @elseif (Auth::user()->type == 'adminSystem')
                <livewire:dashboard.dashboard-admin-system /> 
            @endif
        </div>
    </section>
</x-app-layout>