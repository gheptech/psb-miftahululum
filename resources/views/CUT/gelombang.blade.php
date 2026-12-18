<x-app-layout>
  <x-slot name="title">
    {{ __('Jadwal Pendaftaran') }}
  </x-slot>
  <x-slot name="infoPage">
    <span class="text-info text-xs text-bold text-uppercase">"data dibawah untuk membuat tampilan di halaman welcome"</span>
  </x-slot>

  <x-slot name="breadcrumb">
    {{ __('Jadwal Pendaftaran') }}
  </x-slot>

  <div class="content">
    <div class="container-fluid">
      <livewire:homepage.jadwal-pendaftaran /> 
    </div>
  </div>
</x-app-layout>
