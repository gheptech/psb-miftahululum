<x-app-layout>
  <section class="content">
      <div class="container-fluid">
          @if (Auth::user()->type == 'user')
              <livewire:pendaftaran.pendaftaran /> 
          @else
              <livewire:pendaftaran.pendaftaran-santri /> 
          @endif
      </div>
  </section>
</x-app-layout>