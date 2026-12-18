<x-app-layout>
  <x-slot name="title">
    {{ __('Informasi Dashboard') }}
  </x-slot>

  <x-slot name="infoPage">
    <span class="text-info text-xs text-bold text-uppercase">"data dibawah untuk membuat informasi dihalaman dashboard user"</span>
  </x-slot>

  <x-slot name="breadcrumb">
  {{ __('Informasi Dashboard') }}
  </x-slot>

  <div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-6">
                <livewire:informasi.informasi-dashboard /> 
            </div>
            <div class="col-md-6">
                <livewire:informasi.informasi-dashboard-tambahan />
            </div>
        </div>
    </div>
  </div>
</x-app-layout>
