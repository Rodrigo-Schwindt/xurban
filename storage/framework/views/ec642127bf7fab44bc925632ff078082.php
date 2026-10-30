<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($contactData?->wssp): ?>
    <a href="https://wa.me/<?php echo e(preg_replace('/[^0-9]/', '', $contactData->wssp)); ?>"
       target="_blank" rel="noopener" title="Contactar por WhatsApp"
       class="fixed z-[90] right-[max(16px,env(safe-area-inset-right,0px))] bottom-[calc(24px+env(safe-area-inset-bottom,0px))] w-[64px] h-[64px] hover:scale-105 transition-transform">
        
        <img src="<?php echo e(asset('img/icons/whatsapp-flotante.svg')); ?>" alt="WhatsApp" width="96" height="96"
             class="absolute max-w-none left-[-16px] top-[-12px]">
    </a>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php /**PATH C:\Users\Nicolas osole\Desktop\xurban\resources\views/partials/public/whatsapp.blade.php ENDPATH**/ ?>