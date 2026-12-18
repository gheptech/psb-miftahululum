<x-app-layout>
  <x-slot name="title">
    {{ __('Data User') }}
  </x-slot>

  <x-slot name="breadcrumb">
    {{ __('Data User') }}
  </x-slot>

  <section class="content">
    <div class="container-fluid">
      <livewire:user.user /> 
    </div>
  </section>
</x-app-layout>