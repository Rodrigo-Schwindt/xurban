<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Nueva solicitud de cotizacion</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.5; color: #222; background: #f6f6f6; margin: 0; padding: 0; }
        .container { max-width: 680px; margin: 0 auto; padding: 24px; }
        .header { background: #cc0000; color: #fff; padding: 20px 24px; border-radius: 8px 8px 0 0; }
        .content { background: #fff; padding: 24px; border: 1px solid #eee; border-top: 0; border-radius: 0 0 8px 8px; }
        .section { margin-bottom: 22px; }
        .section h2 { font-size: 16px; margin: 0 0 12px; color: #111; }
        .row { margin-bottom: 8px; }
        .label { display: inline-block; min-width: 150px; font-weight: bold; color: #555; }
        .detail { padding: 14px; background: #f8f8f8; border-left: 4px solid #cc0000; white-space: pre-line; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1 style="margin:0; font-size:22px;">Nueva solicitud de cotizacion</h1>
        </div>

        <div class="content">
            <div class="section">
                <h2>Datos de contacto</h2>
                <div class="row"><span class="label">Nombre:</span> {{ $cotizacion->nombre }}</div>
                <div class="row"><span class="label">Email:</span> {{ $cotizacion->email }}</div>
                <div class="row"><span class="label">Celular:</span> {{ $cotizacion->celular }}</div>
            </div>

            <div class="section">
                <h2>Trabajo a cotizar</h2>
                <div class="row"><span class="label">Cantidad:</span> {{ number_format($cotizacion->cantidad, 0, ',', '.') }}</div>
                @if($cotizacion->empresa)
                <div class="row"><span class="label">Empresa:</span> {{ $cotizacion->empresa }}</div>
                @endif
                @if($cotizacion->diametro_mm)
                <div class="row"><span class="label">Diametro:</span> {{ number_format((float) $cotizacion->diametro_mm, 2, ',', '.') }} mm</div>
                <div class="row"><span class="label">Largo:</span> {{ number_format((float) $cotizacion->largo_mm, 2, ',', '.') }} mm</div>
                <div class="row"><span class="label">Material:</span> {{ $cotizacion->calidad_material }}</div>
                <div class="row"><span class="label">Terminacion:</span> {{ $cotizacion->terminacion_superficial }}</div>
                @endif
                <div class="row"><span class="label">Producto:</span> {{ $cotizacion->producto_label }}</div>
                @if($cotizacion->categoria_label)
                <div class="row"><span class="label">Categoria:</span> {{ $cotizacion->categoria_label }}</div>
                @endif
            </div>

            <div class="section">
                <h2>Detalle</h2>
                <div class="detail">{{ $cotizacion->detalle ?: 'Sin detalle adicional.' }}</div>
            </div>
        </div>
    </div>
</body>
</html>
