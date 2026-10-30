@if($contactData?->wssp)
    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $contactData->wssp) }}"
       target="_blank" rel="noopener" title="Contactar por WhatsApp"
       class="fixed z-[90] right-[max(16px,env(safe-area-inset-right,0px))] bottom-[calc(24px+env(safe-area-inset-bottom,0px))] w-[64px] h-[64px] hover:scale-105 transition-transform">
        {{-- El SVG del Figma incluye la sombra, por eso sobresale del área de 64px --}}
        <img src="{{ asset('img/icons/whatsapp-flotante.svg') }}" alt="WhatsApp" width="96" height="96"
             class="absolute max-w-none left-[-16px] top-[-12px]">
    </a>
@endif
