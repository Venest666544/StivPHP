<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NVIDIA — La siguiente generación de las GPUs</title>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;600;700;800&family=Barlow:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="./assets/css/estilos.css">
</head>
<body>
<nav>
    <a href="index.php" class="nav-logo">NVI<span>DIA</span></a>
    <ul class="nav-links">
        <li><a href="#productos">GPUs</a></li>
        <li><a href="#productos">Estación de Trabajo</a></li>
        <li><a href="#productos">IA</a></li>
        <li><a href="#productos">Software</a></li>
    </ul>
    <div class="nav-auth">
        <?php if(isset($_SESSION['usuario'])): ?>
            <span style="color:#888; font-size:.85rem;">Hola, <?php echo htmlspecialchars($_SESSION['usuario']); ?></span>
            <a href="exito.php" class="btn-outline">Panel</a>
            <a href="cerrarsesion.php" class="btn-green">Cerrar Sesión</a>
        <?php else: ?>
            <a href="ingreso.php" class="btn-outline">Iniciar Sesión</a>
            <a href="registro.php" class="btn-green">Registrarse</a>
        <?php endif; ?>
    </div>
</nav>

<!-- ══ HERO ══ -->
<section class="hero">
    <div class="hero-content">
        <div class="hero-badge">Nueva Generación — Arquitectura Blackwell</div>
        <h1>Domina<br>el <em>futuro</em><br>con IA</h1>
        <p>Procesamiento en tiempo real, renderizado ultrarrápido y capacidades de inteligencia artificial sin precedentes. La GPU que redefine los límites.</p>
        <div class="hero-cta">  
            <a href="#productos" class="btn-green">Ver Productos</a>
            <a href="#productos" class="btn-outline">Más Info</a>
        </div>
    </div>
    <div class="hero-stat">
        <div class="num">2×</div>
        <div class="label">Más rápido que<br>la generación anterior</div>
    </div>
</section>

<!-- PRODUCTOS -->
<section class="section" id="productos">
    <div class="section-header">
        <h2>GPUs <span>GeForce</span></h2>
        <a href="#">Ver todos los productos →</a>
    </div>
    <div class="product-grid">

        <div class="product-card featured">
            <span class="card-tag">⚡ Más Vendido</span>
            <span class="card-icon">🚀</span>
            <h3>RTX 5090</h3>
            <p>La GPU definitiva para creadores y gamers. Blackwell Architecture con 32GB GDDR7 y rendimiento de IA sin igual en su clase.</p>
            <div class="card-specs">
                <div class="spec"><div class="spec-val">32 GB</div><div class="spec-key">VRAM GDDR7</div></div>
                <div class="spec"><div class="spec-val">21K</div><div class="spec-key">CUDA Cores</div></div>
                <div class="spec"><div class="spec-val">575W</div><div class="spec-key">TDP</div></div>
                <div class="spec"><div class="spec-val">4K+</div><div class="spec-key">Ray Tracing</div></div>
            </div>
            <div class="card-price">
                <div><div class="price">$1,999</div><div class="price-label">USD · Precio sugerido</div></div>
                <a href="ingreso.php" class="btn-card">Comprar Ahora</a>
            </div>
        </div>

        <div class="product-card">
            <span class="card-tag">Alta gama</span>
            <span class="card-icon">🎮</span>
            <h3>RTX 5080</h3>
            <p>Potencia extrema para 4K gaming y creación de contenido profesional.</p>
            <div class="card-specs">
                <div class="spec"><div class="spec-val">16 GB</div><div class="spec-key">VRAM GDDR7</div></div>
                <div class="spec"><div class="spec-val">10K</div><div class="spec-key">CUDA Cores</div></div>
            </div>
            <div class="card-price">
                <div><div class="price">$999</div><div class="price-label">USD</div></div>
                <a href="ingreso.php" class="btn-card">Ver más</a>
            </div>
        </div>

        <div class="product-card">
            <span class="card-tag">Recomendado</span>
            <span class="card-icon">⚙️</span>
            <h3>RTX 5070 Ti</h3>
            <p>La mejor relación precio-rendimiento para gaming 1440p y 4K fluido.</p>
            <div class="card-specs">
                <div class="spec"><div class="spec-val">16 GB</div><div class="spec-key">VRAM GDDR7</div></div>
                <div class="spec"><div class="spec-val">8960</div><div class="spec-key">CUDA Cores</div></div>
            </div>
            <div class="card-price">
                <div><div class="price">$749</div><div class="price-label">USD</div></div>
                <a href="ingreso.php" class="btn-card">Ver más</a>
            </div>
        </div>

        <div class="product-card">
            <span class="card-tag">Popular</span>
            <span class="card-icon">🖥️</span>
            <h3>RTX 5070</h3>
            <p>Gaming 1440p sin compromisos. DLSS 4 con Multi Frame Generation integrado.</p>
            <div class="card-specs">
                <div class="spec"><div class="spec-val">12 GB</div><div class="spec-key">VRAM GDDR7</div></div>
                <div class="spec"><div class="spec-val">6144</div><div class="spec-key">CUDA Cores</div></div>
            </div>
            <div class="card-price">
                <div><div class="price">$549</div><div class="price-label">USD</div></div>
                <a href="ingreso.php" class="btn-card">Ver más</a>
            </div>
        </div>

        <div class="product-card">
            <span class="card-tag">Gama Media</span>
            <span class="card-icon">💡</span>
            <h3>RTX 5060 Ti</h3>
            <p>Diseñada para 1080p y 1440p. Ideal para el gamer que busca calidad sin gastar de más.</p>
            <div class="card-specs">
                <div class="spec"><div class="spec-val">8 GB</div><div class="spec-key">VRAM GDDR7</div></div>
                <div class="spec"><div class="spec-val">4608</div><div class="spec-key">CUDA Cores</div></div>
            </div>
            <div class="card-price">
                <div><div class="price">$299</div><div class="price-label">USD</div></div>
                <a href="ingreso.php" class="btn-card">Ver más</a>
            </div>
        </div>

    </div>
</section>

<!-- ══ BANNER CTA ══ -->
<div class="banner">
    <div class="banner-text">
        <h2>¿Listo para el <span>siguiente nivel</span>?</h2>
        <p>Crea una cuenta y accede a ofertas exclusivas, soporte técnico y más.</p>
    </div>
    <div class="banner-actions">
        <a href="registro.php" class="btn-green">Crear Cuenta</a>
        <a href="ingreso.php" class="btn-outline">Iniciar Sesión</a>
    </div>
</div>

<!-- ══ FOOTER ══ -->
<footer>
    <div class="footer-logo">NVIDIA</div>
    <p>© 2026 NVIDIA Corporation. Proyecto académico — Todos los derechos reservados.</p>
    <p class="footer-tech">Proyecto hecho de PHP y  MySQL.</p>
</footer>

</body>
</html>