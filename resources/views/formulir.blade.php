<x-app-layout>
  <x-slot name="title">
    {{ __('Formulir') }}
  </x-slot>
  <x-slot name="infoPage">
    <span class="text-info text-xs text-bold text-uppercase">"data dibawah untuk membuat tampilan di formulir pendaftaran"</span>
  </x-slot>

  <x-slot name="breadcrumb">
    {{ __('Formulir') }}
  </x-slot>

  <div class="content">
    <div class="container-fluid">
      <livewire:formulir.catatan /> 
        <div class="row">
            <div class="col-md-6">
                <livewire:formulir.header /> 
            </div>
            <div class="col-md-6">
                <livewire:formulir.tanda-tangan /> 
            </div>
        </div>
    </div>
  </div>
</x-app-layout>
