<?php
include_once(__DIR__ . "/ProductoDAO.php");

class Carrito
{
    const MAX_UNIDADES = 20;
    const MAX_EXTRAS = 3;

    // Devuelve una clave única por usuario logueado (o 'invitado' si no hay sesión)
    private static function propietario()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        return isset($_SESSION['usuario']['id'])
            ? 'user_' . (int) $_SESSION['usuario']['id']
            : 'invitado';
    }

    // Referencia directa al carrito exclusivo del usuario actual
    private static function &datos()
    {
        $prop = self::propietario();
        if (!isset($_SESSION['carritos']) || !is_array($_SESSION['carritos'])) {
            $_SESSION['carritos'] = [];
        }
        if (!isset($_SESSION['carritos'][$prop]) || !is_array($_SESSION['carritos'][$prop])) {
            $_SESSION['carritos'][$prop] = [];
        }
        return $_SESSION['carritos'][$prop];
    }

    public static function agregar($idProducto, $cantidad = 1, $extras = [])
    {
        $idProducto = (int) $idProducto;
        $cantidad = max(1, (int) $cantidad);

        // Normalizamos los extras válidos (> 0 y máximo 3 por ingrediente)
        $extrasLimpios = [];
        foreach ($extras as $idExtra => $cantExtra) {
            $idExtra = (int) $idExtra;
            $cantExtra = (int) $cantExtra;
            if ($idExtra > 0 && $cantExtra > 0) {
                $extrasLimpios[$idExtra] = min(self::MAX_EXTRAS, $cantExtra);
            }
        }
        ksort($extrasLimpios);

        // Clave de línea: producto + combinación exacta de extras
        $claveLinea = $idProducto . ':' . json_encode($extrasLimpios);

        $carrito = &self::datos();
        if (isset($carrito[$claveLinea])) {
            $carrito[$claveLinea]['cantidad'] = min(
                self::MAX_UNIDADES,
                $carrito[$claveLinea]['cantidad'] + $cantidad
            );
        } else {
            $carrito[$claveLinea] = [
                'producto_id' => $idProducto,
                'cantidad'    => min(self::MAX_UNIDADES, $cantidad),
                'extras'      => $extrasLimpios,
            ];
        }
    }

    public static function quitar($claveLinea)
    {
        $carrito = &self::datos();
        unset($carrito[(string) $claveLinea]);
    }

    public static function vaciar()
    {
        $prop = self::propietario();
        $_SESSION['carritos'][$prop] = [];
    }

    public static function contar()
    {
        $total = 0;
        foreach (self::datos() as $item) {
            $total += (int) ($item['cantidad'] ?? 0);
        }
        return $total;
    }

    public static function lineas()
    {
        $carrito = &self::datos();
        $lineas = [];

        foreach ($carrito as $claveLinea => $item) {
            $idProducto = (int) ($item['producto_id'] ?? 0);
            $cantidad   = (int) ($item['cantidad'] ?? 1);
            $extrasIds  = $item['extras'] ?? [];

            $producto = ProductoDAO::getById($idProducto);
            if ($producto === null) {
                unset($carrito[$claveLinea]);
                continue;
            }

            // Calculamos el coste de los extras activos de ese producto
            $extrasDisponibles = ProductoDAO::getExtrasActivos($idProducto);
            $mapaExtras = [];
            foreach ($extrasDisponibles as $ext) {
                $mapaExtras[(int) $ext->id] = $ext;
            }

            $extrasDetalle = [];
            $costeExtrasUnidad = 0.0;

            foreach ($extrasIds as $idExt => $cantExt) {
                if (isset($mapaExtras[$idExt])) {
                    $extObj = $mapaExtras[$idExt];
                    $precioExt = (float) $extObj->precio_extra;
                    $costeExtrasUnidad += $precioExt * $cantExt;
                    $extrasDetalle[] = [
                        'nombre'   => $extObj->nombre,
                        'cantidad' => $cantExt,
                        'precio'   => $precioExt,
                    ];
                }
            }

            $precioUnitario = (float) $producto->getPrecio() + $costeExtrasUnidad;

            $lineas[] = [
                'clave'           => $claveLinea,
                'producto'        => $producto,
                'cantidad'        => $cantidad,
                'extras'          => $extrasDetalle,
                'precio_unitario' => $precioUnitario,
                'subtotal'        => $precioUnitario * $cantidad,
            ];
        }

        return $lineas;
    }

    public static function total($lineas)
    {
        return array_sum(array_column($lineas, 'subtotal'));
    }
}