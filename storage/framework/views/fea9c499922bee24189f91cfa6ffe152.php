

<?php $__env->startSection('content'); ?>
<div class="animate-fadeIn space-y-6">

    <h2 class="text-xl font-semibold text-slate-800">Contacto &amp; Configuración</h2>

    <form id="contact-form" enctype="multipart/form-data" class="space-y-6">
        <?php echo csrf_field(); ?>

        
        <div class="grid grid-cols-1 md:grid-cols-1 gap-6">

            
            <div class="bg-white border border-slate-100 rounded-xl shadow-sm p-5 space-y-3">
                <span class="sec-label">Banner — Contacto</span>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($contact && $contact->image_banner): ?>
                    <img id="preview-contact-banner" src="<?php echo e(Storage::url($contact->image_banner)); ?>" alt="Banner Contacto"
                         class="w-full max-h-40 object-cover rounded-lg border border-slate-200">
                <?php else: ?>
                    <div id="placeholder-contact-banner" class="upload-zone">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <p>Sin imagen</p>
                    </div>
                    <img id="preview-contact-banner" class="hidden w-full max-h-40 object-cover rounded-lg border border-slate-200" alt="Banner Contacto">
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <div class="flex gap-2 flex-wrap items-center">
                    <label for="file-contact-banner" class="btn btn-primary btn-sm cursor-pointer">
                        <?php echo e($contact && $contact->image_banner ? 'Cambiar' : 'Subir banner'); ?>

                    </label>
                    <input id="file-contact-banner" type="file" name="image_banner" accept="image/*" class="hidden"
                           onchange="
                               const f=this.files[0]; if(!f) return;
                               const r=new FileReader();
                               r.onload=e=>{
                                   const p=document.getElementById('preview-contact-banner');
                                   const ph=document.getElementById('placeholder-contact-banner');
                                   p.src=e.target.result; p.classList.remove('hidden');
                                   if(ph) ph.classList.add('hidden');
                               };
                               r.readAsDataURL(f);
                           ">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($contact && $contact->image_banner): ?>
                    <button type="button" class="btn btn-danger btn-sm"
                            onclick="if(confirm('¿Eliminar banner?')){this.form.appendChild(Object.assign(document.createElement('input'),{type:'hidden',name:'remove_image_banner',value:'1'}));this.form.submit();}">
                        Eliminar
                    </button>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <p class="upload-hint"><b>Tamaño ideal:</b> 1360×400 px &nbsp;·&nbsp; <b>Formatos:</b> JPG, PNG, WebP &nbsp;·&nbsp; <b>Peso máx:</b> 3 MB</p>
            </div>

            
            
        </div>

        
        

        
        <div class="bg-white border border-slate-100 rounded-xl shadow-sm p-5 space-y-4">
            <span class="sec-label">Información de contacto</span>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="f-label" for="direction_adm">Dirección</label>
                    <input type="text" id="direction_adm" name="direction_adm" value="<?php echo e($contact->direction_adm ?? ''); ?>" class="f-input">
                </div>
                <div>
                    <label class="f-label" for="wssp">WhatsApp flotante</label>
                    <input type="text" id="wssp" name="wssp" value="<?php echo e($contact->wssp ?? ''); ?>" class="f-input" placeholder="5491112345678">
                </div>
                <div>
                    <label class="f-label" for="phone_amd">Teléfono</label>
                    <input type="text" id="phone_amd" name="phone_amd" value="<?php echo e($contact->phone_amd ?? ''); ?>" class="f-input">
                </div>
                <div>
                    <label class="f-label" for="mail_adm">Email</label>
                    <input type="email" id="mail_adm" name="mail_adm" value="<?php echo e($contact->mail_adm ?? ''); ?>" class="f-input">
                </div>
                <div>
                    <label class="f-label" for="horario">Horario de atención</label>
                    <input type="text" id="horario" name="horario" value="<?php echo e($contact->horario ?? ''); ?>" class="f-input" placeholder="Lunes a Viernes: 8hs a 18hs">
                </div>
                <div class="md:col-span-2">
                    <label class="f-label" for="maps_adm">Link de Google Maps (dirección)</label>
                    <input type="url" id="maps_adm" name="maps_adm" value="<?php echo e($contact->maps_adm ?? ''); ?>" class="f-input" placeholder="https://maps.app.goo.gl/...">
                </div>
            </div>
        </div>

        
        <div class="bg-white border border-slate-100 rounded-xl shadow-sm p-5 space-y-4">
            <span class="sec-label">Redes sociales</span>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['facebook' => 'Facebook', 'insta' => 'Instagram', 'linkedin' => 'LinkedIn', 'youtube' => 'YouTube']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <div>
                    <label class="f-label" for="rs_<?php echo e($key); ?>"><?php echo e($label); ?></label>
                    <input type="url" id="rs_<?php echo e($key); ?>" name="<?php echo e($key); ?>" value="<?php echo e($contact->$key ?? ''); ?>" class="f-input" placeholder="https://…">
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
        </div>
        <div class="bg-white border border-slate-100 rounded-xl shadow-sm p-5 space-y-4">
            <span class="sec-label">Logos del sitio</span>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <?php
                    $iconTitles = [1 => 'Logo Principal (Nav)', 2 => 'Logo con Banner', 3 => 'Logo Footer'];
                ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = [1,2,3]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <?php $icon = "icono_$i"; ?>
                <div class="flex flex-col items-center gap-3 p-4 border border-slate-200 rounded-xl bg-slate-50/50">
                    <p class="text-sm font-medium text-slate-600 text-center"><?php echo e($iconTitles[$i]); ?></p>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($contact?->$icon): ?>
                        <img id="preview_icono_<?php echo e($i); ?>" src="<?php echo e(Storage::url($contact->$icon)); ?>" alt="<?php echo e($iconTitles[$i]); ?>"
                             class="max-w-[160px] max-h-[100px] object-contain">
                    <?php else: ?>
                        <div id="preview_icono_<?php echo e($i); ?>_placeholder" class="w-36 h-24 border-2 border-dashed border-slate-200 rounded-xl flex items-center justify-center bg-white">
                            <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                        <img id="preview_icono_<?php echo e($i); ?>" class="hidden max-w-[160px] max-h-[100px] object-contain" alt="<?php echo e($iconTitles[$i]); ?>">
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <input type="file" id="icono_<?php echo e($i); ?>_temp" name="icono_<?php echo e($i); ?>_temp" class="hidden" accept="image/*">
                    <div class="flex gap-2">
                        <button type="button" onclick="document.getElementById('icono_<?php echo e($i); ?>_temp').click()" class="btn btn-primary btn-xs">
                            + Subir
                        </button>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($contact?->$icon): ?>
                        <button type="button" onclick="removeIcono(<?php echo e($i); ?>)" class="btn btn-danger btn-xs">Eliminar</button>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                    <p class="upload-hint text-center">
                        <b>Fondo transparente*</b><br>
                        <b>Formatos:</b> PNG, SVG, WebP<br>
                        <b>Tamaño:</b> 400×200 px &nbsp;·&nbsp; <b>Máx:</b> 2 MB
                    </p>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
        </div>

        
        <div class="bg-white border border-slate-100 rounded-xl shadow-sm p-5 space-y-3">
            <span class="sec-label">Embed del mapa (iframe)</span>
            <textarea name="frame_adm" id="frame_adm" rows="5"
                      class="f-textarea font-mono text-xs" placeholder="<iframe src=&quot;...&quot;></iframe>"><?php echo e($contact->frame_adm ?? ''); ?></textarea>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($contact?->frame_adm): ?>
            <div class="border border-slate-200 rounded-xl overflow-hidden bg-slate-50 mt-2">
                <?php echo $contact->frame_adm; ?>

            </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="btn btn-primary px-8">Guardar Cambios</button>
        </div>
    </form>
</div>

<script>
function showToast(message, type = "success") {
    const toast = document.createElement("div");
    toast.className = `fixed top-5 right-5 z-50 px-4 py-3 rounded-xl shadow-lg text-white text-sm font-medium ${type === "success" ? "bg-green-600" : "bg-red-500"}`;
    toast.innerText = message;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 2500);
}

document.querySelectorAll('input[type=file][name^="icono_"]').forEach(input => {
    input.addEventListener('change', e => {
        if (!e.target.files.length) return;
        const num = input.id.match(/icono_(\d+)_temp/)?.[1];
        if (!num) return;
        const preview = document.getElementById('preview_icono_' + num);
        const placeholder = document.getElementById('preview_icono_' + num + '_placeholder');
        preview.src = URL.createObjectURL(e.target.files[0]);
        preview.classList.remove('hidden');
        if (placeholder) placeholder.classList.add('hidden');
    });
});

document.getElementById("contact-form").addEventListener("submit", function(e) {
    e.preventDefault();
    fetch("<?php echo e(route('admin.contacto.save')); ?>", {
        method: "POST",
        headers: { "X-CSRF-TOKEN": "<?php echo e(csrf_token()); ?>" },
        body: new FormData(this)
    })
    .then(async res => {
        const out = await res.text();
        if (!res.ok) { showToast("Error al guardar", "error"); return; }
        showToast("Cambios guardados correctamente");
        setTimeout(() => location.reload(), 1000);
    })
    .catch(() => showToast("Error de conexión", "error"));
});

function removeIcono(i) {
    if (!confirm("¿Eliminar este logo?")) return;
    const body = new FormData();
    body.append("remove_icono_" + i, "1");
    fetch("<?php echo e(route('admin.contacto.save')); ?>", { method: "POST", headers: { "X-CSRF-TOKEN": "<?php echo e(csrf_token()); ?>" }, body })
    .then(() => { showToast("Logo eliminado"); location.reload(); });
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Nicolas osole\Desktop\xurban\resources\views/livewire/contact/contact-manager.blade.php ENDPATH**/ ?>