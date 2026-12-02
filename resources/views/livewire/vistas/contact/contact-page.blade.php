<div class="xu-page">
    <x-breadcrumb :items="[['label' => 'Contacto']]" />

    @php
        $c = $contact;
        $wssp = $c?->wssp ? preg_replace('/[^0-9]/', '', $c->wssp) : null;
    @endphp

    <section class="max-w-[1224px] mx-auto px-4 xl:px-0 pt-[59px] grid grid-cols-1 min-[76.25rem]:grid-cols-[392px_1fr] gap-10 min-[76.25rem]:gap-[24px]">
        <div>
            <p class="min-[76.25rem]:-ml-[2px] text-[16px] leading-[1.5] text-black max-w-[394px]">
                Para mayor información, no dude en contactarse mediante el siguiente formulario, o a través de nuestras vías de comunicación.
            </p>
            <ul class="mt-[46px] max-w-[326px] flex flex-col gap-[18px] text-[16px] leading-[1.5] text-black">
                @if($c?->direction_adm)
                    <li class="flex gap-[11px] items-center">
                        <img src="{{ asset('img/icons/pin-dark.svg') }}" alt="" width="24" height="24" class="shrink-0">
                        @if($c->maps_adm)
                            <a href="{{ $c->maps_adm }}" target="_blank" rel="noopener" class="hover:text-xu-blue">{{ $c->direction_adm }}</a>
                        @else
                            <span>{{ $c->direction_adm }}</span>
                        @endif
                    </li>
                @endif
                @if($c?->phone_amd)
                    <li class="flex gap-[11px] items-center">
                        <img src="{{ asset('img/icons/phone-dark.svg') }}" alt="" width="24" height="24" class="shrink-0">
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $c->phone_amd) }}" class="hover:text-xu-blue">{{ $c->phone_amd }}</a>
                    </li>
                @endif
                @if($c?->mail_adm)
                    <li class="flex gap-[11px] items-center">
                        <img src="{{ asset('img/icons/mail-dark.svg') }}" alt="" width="24" height="24" class="shrink-0">
                        <a href="mailto:{{ $c->mail_adm }}" class="hover:text-xu-blue break-all">{{ $c->mail_adm }}</a>
                    </li>
                @endif
                @if($wssp)
                    <li class="flex gap-[13px] items-center pl-[2px]">
                        <img src="{{ asset('img/icons/whatsapp-dark.svg') }}" alt="" width="20" height="20" class="shrink-0">
                        <a href="https://wa.me/{{ $wssp }}" target="_blank" rel="noopener" class="hover:text-xu-blue">{{ $c->wssp }}</a>
                    </li>
                @endif
                @if($c?->horario)
                    <li class="flex gap-[13px] items-center pl-[2px]">
                        <img src="{{ asset('img/icons/clock-dark.svg') }}" alt="" width="20" height="20" class="shrink-0">
                        <span>{{ $c->horario }}</span>
                    </li>
                @endif
            </ul>
        </div>

        <livewire:vistas.contact.formulario-contacto origen="Contacto" />
    </section>

    {{-- Mapa: el iframe de Google Maps se carga desde el admin (Contacto → mapa embebido) --}}
    <section class="max-w-[1224px] mx-auto px-4 xl:px-0 pt-[80px] pb-[76px]">
        @if($c?->frame_adm)
            <div class="h-[451px] rounded-[4px] overflow-hidden bg-slate-100 [&_iframe]:size-full [&_iframe]:border-0 [&_iframe]:grayscale">
                {!! \App\Support\Embed::iframe($c->frame_adm) !!}
            </div>
        @endif
    </section>
</div>
