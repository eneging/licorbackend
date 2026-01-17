<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Constancia Libro de Reclamaciones</title>
</head>
<body style="font-family: Arial, sans-serif; background:#f4f4f4; padding:20px;">
    <div style="max-width:600px; margin:auto; background:#ffffff; padding:20px; border-radius:10px;">
        <h2 style="color:#b45309;">📘 Libro de Reclamaciones – Bar Puerto Rico</h2>

        <p>Estimado/a <strong>{{ $reclamacion->nombres }}</strong>,</p>

        <p>
            Hemos recibido correctamente su
            <strong>{{ strtoupper($reclamacion->tipo) }}</strong>
            conforme a lo establecido por el
            <strong>Libro de Reclamaciones (Ley N° 29571)</strong>.
        </p>

        <hr>

        <p><strong>Código de Reclamo:</strong> {{ $reclamacion->codigo }}</p>
        <p><strong>Producto / Servicio:</strong> {{ $reclamacion->producto_servicio }}</p>
        <p><strong>Descripción:</strong><br>{{ $reclamacion->descripcion }}</p>
        <p><strong>Pedido del consumidor:</strong><br>{{ $reclamacion->pedido }}</p>

        <hr>

        <p>
            Nuestro establecimiento tiene un plazo máximo de
            <strong>30 días calendario</strong> para dar respuesta.
        </p>

        <p style="font-size:12px; color:#555;">
            Razón Social: BAR PUERTO RICO<br>
            RUC: 20481234567<br>
            Dirección: Ica – Perú
        </p>

        <p style="margin-top:20px;">
            🍻 Gracias por ayudarnos a mejorar nuestro servicio.
        </p>
    </div>
</body>
</html>
