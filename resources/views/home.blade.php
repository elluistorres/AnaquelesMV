@extends('layouts.app')

@section('content')
<div class="container">
  <div class="row justify-content-center">
    <div class="col-6 text-center" style="position: relative;">
      <img src="{{ URL::asset('img/anaqueles.jpg') }}" alt="..." width="100%" height="auto">
      <svg width="100%" height="100%" viewBox="0 0 1080 1080" style="position: absolute; top: 0; left: 0;">
        <!-- Aquí va el contenido del SVG, incluyendo el polygon y el text -->
        <polygon points="328,857,361,857,362,809,328,809" style="fill:#FF0000;opacity:0.5;" />
        <polygon id="prueba2" title="prueba2" points="329,805,361,805,361,759,330,759" />
      </svg>
    </div>
  </div>
</div>
@endsection
