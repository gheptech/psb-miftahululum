<x-app-layout>
  <x-slot name="title">
    {{ __('Homepage') }}
  </x-slot>
  <x-slot name="infoPage">
    <span class="text-info text-xs text-bold text-uppercase">"data dibawah untuk membuat tampilan di halaman welcome"</span>
  </x-slot>

  <x-slot name="breadcrumb">
    {{ __('Homepage') }}
  </x-slot>

  <div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-6">
                <livewire:homepage.info-pendaftaran /> 
                <livewire:homepage.tempat-pendaftaran /> 
                <livewire:homepage.sidebar-video /> 
                <livewire:homepage.sidebar-image />
            </div>
            <div class="col-md-6">
                <livewire:homepage.video /> 
                <livewire:homepage.brosur />
            </div>
        </div>
    </div>
  </div>
</x-app-layout>
