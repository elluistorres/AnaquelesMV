<div class="justify-content-center">
    <div class="col-6 text-center" style="position: relative;">
      <img src="{{ URL::asset('img/anaqueles.jpg') }}" alt="..." width="100%" height="auto">
      <svg width="100%" height="100%" viewBox="0 0 1080 1080" style="position: absolute; top: 0; left: 0;">
        <!-- Aquí va el contenido del SVG, incluyendo el polygon y el text -->  
        @foreach ($datosAnaquel as $anaquel)
            <a href="{{ route('data', ['anaquel' => $anaquel->anaquel]) }}" data-toggle="modal" 
                data-target="#miModal" 
                class="abrir-modal"> 
     <polygon
     id="{{ $anaquel->colorbase }}'"
     title="{{ $anaquel->anaquel }}"
     points="{{ $anaquel->points }}" /><text
     xml:space="preserve"
     style="font-size:9px;font-family:Arial;-inkscape-font-specification:Arial;fill:#ff0000"
     transform="{{ $anaquel->transform}}"><tspan
       sodipodi:role="line"
       x="{{ $anaquel->posx }}"
       y="{{ $anaquel->posy }}"
      >{{ $anaquel->anaquel }}</tspan></text></a>
      @endforeach
      </svg>
    </div>
  </div>