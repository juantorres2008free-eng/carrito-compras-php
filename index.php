<?php
session_start();

$productos = [
    1 => ["nombre" => "Camiseta", "precio" => 12.50, "emoji" => "👕"],
    2 => ["nombre" => "Zapatos", "precio" => 35.00, "emoji" => "👟"],
    3 => ["nombre" => "Mochila", "precio" => 22.75, "emoji" => "🎒"],
    4 => ["nombre" => "Audífonos", "precio" => 18.90, "emoji" => "🎧"]
];

$_SESSION["carrito"] = $_SESSION["carrito"] ?? [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_POST["agregar"])) {
        $id = (int)($_POST["producto_id"] ?? 0);
        if (isset($productos[$id])) {
            $_SESSION["carrito"][$id] = ($_SESSION["carrito"][$id] ?? 0) + 1;
        }
        header("Location: index.php");
        exit;
    }

    if (isset($_POST["actualizar"])) {
        foreach ($_POST["cantidades"] ?? [] as $id => $cantidad) {
            $id = (int)$id;
            $cantidad = max(0, (int)$cantidad);
            if (isset($productos[$id])) {
                if ($cantidad === 0) {
                    unset($_SESSION["carrito"][$id]);
                } else {
                    $_SESSION["carrito"][$id] = $cantidad;
                }
            }
        }
        header("Location: index.php");
        exit;
    }
}

if (isset($_GET["quitar"])) {
    unset($_SESSION["carrito"][(int)$_GET["quitar"]]);
    header("Location: index.php");
    exit;
}

$total = 0;
$unidades = array_sum($_SESSION["carrito"]);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito de compras - Juan Torres</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <div><b>🛒 MiTienda</b><small> Proyecto académico PHP</small></div>
    <span>Productos en carrito: <?= $unidades ?></span>
</header>

<main>
    <section class="hero">
        <small>SISTEMA DE COMPRAS</small>
        <h1>Carrito de compras</h1>
        <p>Selecciona productos, administra cantidades y revisa el total de tu compra.</p>
    </section>

    <div class="cols">
        <section>
            <h2>Catálogo de productos</h2>
            <div class="catalogo">
                <?php foreach ($productos as $id => $producto): ?>
                    <article class="producto">
                        <div class="emoji"><?= $producto["emoji"] ?></div>
                        <h3><?= htmlspecialchars($producto["nombre"]) ?></h3>
                        <p class="precio">$<?= number_format($producto["precio"], 2) ?></p>
                        <form method="post">
                            <input type="hidden" name="producto_id" value="<?= $id ?>">
                            <button type="submit" name="agregar">Agregar al carrito</button>
                        </form>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="panel">
            <h2>Tu carrito</h2>
            <?php if (empty($_SESSION["carrito"])): ?>
                <p class="empty">Tu carrito está vacío. Agrega algún producto.</p>
            <?php else: ?>
                <form method="post">
                    <?php foreach ($_SESSION["carrito"] as $id => $cantidad): ?>
                        <?php if (!isset($productos[$id])) continue; ?>
                        <?php $subtotal = $productos[$id]["precio"] * $cantidad; $total += $subtotal; ?>
                        <div class="fila">
                            <div>
                                <b><?= htmlspecialchars($productos[$id]["nombre"]) ?></b>
                                <small>$<?= number_format($productos[$id]["precio"], 2) ?> c/u</small>
                            </div>
                            <input type="number" min="0" name="cantidades[<?= $id ?>]" value="<?= $cantidad ?>">
                            <b>$<?= number_format($subtotal, 2) ?></b>
                            <a href="?quitar=<?= $id ?>">Quitar</a>
                        </div>
                    <?php endforeach; ?>
                    <button class="secondary" type="submit" name="actualizar">Actualizar cantidades</button>
                </form>
                <div class="total">
                    <span>Total de compra</span>
                    <b>$<?= number_format($total, 2) ?></b>
                </div>
            <?php endif; ?>
        </section>
    </div>

    <footer>Desarrollado por Juan Torres · Desarrollo de Software · Instituto Vida Nueva</footer>
</main>
</body>
</html>
