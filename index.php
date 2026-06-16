<?php
$nombre = "Eduardo Rivas";
$titulo = "Desarrollador Full Stack";
$descripcion = "Apasionado por construir aplicaciones web modernas y eficientes. Me especializo en PHP, JavaScript y arquitecturas limpias. Disfruto resolver problemas complejos con soluciones elegantes y mantener código que otros puedan entender y extender.";

$habilidades = [
    "Backend" => ["PHP", "Python", "MySQL", "PostgreSQL", "REST APIs"],
    "Frontend" => ["HTML5", "CSS3", "JavaScript", "Vue.js"],
    "DevOps"  => ["Linux", "Docker", "Git", "Nginx"],
];

$redes = [
    ["nombre" => "GitHub",   "url" => "https://github.com/",    "icono" => "GH"],
    ["nombre" => "LinkedIn", "url" => "https://linkedin.com/",  "icono" => "in"],
    ["nombre" => "Twitter",  "url" => "https://twitter.com/",   "icono" => "tw"],
    ["nombre" => "Email",    "url" => "mailto:3duardorivasme@gmail.com", "icono" => "@"],
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($nombre) ?> — Perfil</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg:        #0f1117;
            --surface:   #1a1d27;
            --border:    #2a2d3e;
            --accent:    #7c6af7;
            --accent2:   #56cfb2;
            --text:      #e2e4f0;
            --muted:     #8b90a8;
            --radius:    12px;
        }

        body {
            background: var(--bg);
            color: var(--text);
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            font-size: 16px;
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
        }

        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            max-width: 680px;
            width: 100%;
            overflow: hidden;
        }

        /* ── Header ── */
        .header {
            background: linear-gradient(135deg, #1e1b4b 0%, #1a1d27 60%, #0f2a25 100%);
            padding: 2.5rem 2rem 2rem;
            display: flex;
            align-items: center;
            gap: 1.5rem;
            border-bottom: 1px solid var(--border);
        }

        .avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            font-weight: 700;
            color: #fff;
            flex-shrink: 0;
            letter-spacing: -1px;
        }

        .header-info h1 {
            font-size: 1.6rem;
            font-weight: 700;
            letter-spacing: -0.3px;
        }

        .header-info .titulo {
            color: var(--accent2);
            font-size: 0.9rem;
            font-weight: 500;
            margin-top: 0.2rem;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        /* ── Secciones ── */
        .section {
            padding: 1.75rem 2rem;
            border-bottom: 1px solid var(--border);
        }
        .section:last-child { border-bottom: none; }

        .section-label {
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: 0.85rem;
        }

        .descripcion {
            color: var(--muted);
            font-size: 0.95rem;
        }

        /* ── Habilidades ── */
        .skill-grupo + .skill-grupo { margin-top: 1rem; }

        .skill-grupo-nombre {
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--accent);
            margin-bottom: 0.5rem;
        }

        .tags {
            display: flex;
            flex-wrap: wrap;
            gap: 0.4rem;
        }

        .tag {
            background: rgba(124, 106, 247, 0.1);
            border: 1px solid rgba(124, 106, 247, 0.25);
            color: var(--text);
            font-size: 0.8rem;
            padding: 0.25rem 0.7rem;
            border-radius: 6px;
        }

        /* ── Redes ── */
        .redes {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
        }

        .red-link {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(255,255,255,0.04);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 0.5rem 1rem;
            text-decoration: none;
            color: var(--text);
            font-size: 0.88rem;
            font-weight: 500;
            transition: border-color 0.15s, background 0.15s;
        }

        .red-link:hover {
            border-color: var(--accent);
            background: rgba(124, 106, 247, 0.1);
        }

        .red-icono {
            width: 26px;
            height: 26px;
            border-radius: 5px;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.65rem;
            font-weight: 800;
            color: #fff;
            flex-shrink: 0;
        }

        /* ── Footer ── */
        .footer {
            padding: 1rem 2rem;
            text-align: center;
            font-size: 0.75rem;
            color: var(--muted);
            border-top: 1px solid var(--border);
        }

        @media (max-width: 480px) {
            .header { flex-direction: column; text-align: center; }
            .section { padding: 1.4rem 1.25rem; }
        }
    </style>
</head>
<body>

<div class="card">

    <div class="header">
        <div class="avatar">
            <?= strtoupper(substr($nombre, 0, 1) . substr(strrchr($nombre, ' '), 1, 1)) ?>
        </div>
        <div class="header-info">
            <h1><?= htmlspecialchars($nombre) ?></h1>
            <div class="titulo"><?= htmlspecialchars($titulo) ?></div>
        </div>
    </div>

    <div class="section">
        <div class="section-label">Sobre mí</div>
        <p class="descripcion"><?= htmlspecialchars($descripcion) ?></p>
    </div>

    <div class="section">
        <div class="section-label">Habilidades</div>
        <?php foreach ($habilidades as $grupo => $items): ?>
        <div class="skill-grupo">
            <div class="skill-grupo-nombre"><?= htmlspecialchars($grupo) ?></div>
            <div class="tags">
                <?php foreach ($items as $skill): ?>
                <span class="tag"><?= htmlspecialchars($skill) ?></span>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="section">
        <div class="section-label">Redes &amp; contacto</div>
        <div class="redes">
            <?php foreach ($redes as $red): ?>
            <a href="<?= htmlspecialchars($red['url']) ?>" class="red-link" target="_blank" rel="noopener">
                <div class="red-icono"><?= htmlspecialchars($red['icono']) ?></div>
                <?= htmlspecialchars($red['nombre']) ?>
            </a>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="footer">
        Hecho con PHP · <?= date('Y') ?>
    </div>

</div>

</body>
</html>
