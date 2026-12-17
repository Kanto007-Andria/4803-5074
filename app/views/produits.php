<?php
function h($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function imagePath($p) {
    $p = str_replace('\\', '/', (string)$p);
    return '/'.ltrim(str_replace('assets/', '', $p), '/');
}
?>
<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>HexaShop - Produits</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,600;1,9..144,400;1,9..144,600&amp;family=DM+Sans:wght@400;500;700&amp;display=swap" rel="stylesheet">
<style>
body{margin:0}
a{color:inherit;text-decoration:none}
a:hover{color:#B4472B}
</style>
</head>
<body>
<div style="background:#F5EFE6;color:#1F1B16;font-family:'DM Sans',system-ui,sans-serif;line-height:1.5">

<div style="background:#1F1B16;color:#F5EFE6;text-align:center;font-size:13px;letter-spacing:.08em;text-transform:uppercase;padding:12px 24px">Livraison offerte dès 100 $ · Nouvelle collection de printemps</div>

<header style="max-width:1280px;margin:0 auto;padding:22px 40px;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:16px 32px">
<a href="/" style="font-family:'Fraunces',Georgia,serif;font-style:italic;font-weight:600;font-size:30px;letter-spacing:-.01em">Hexashop</a>
<nav style="display:flex;flex-wrap:wrap;gap:8px 32px;font-size:15px;font-weight:500">
<a href="/" style="padding:10px 0">Accueil</a><a href="#" style="padding:10px 0">Femmes</a><a href="#" style="padding:10px 0">Hommes</a><a href="#" style="padding:10px 0">Enfants</a><a href="/produits" style="padding:10px 0;color:#B4472B;border-bottom:2px solid #B4472B">Produits</a><a href="#contact" style="padding:10px 0">Contact</a>
</nav>
<a href="#" style="border:1.5px solid #1F1B16;border-radius:999px;padding:11px 22px;font-size:14px;font-weight:700">Panier (0)</a>
</header>

<section style="max-width:1280px;margin:0 auto;padding:40px 40px 24px">
<div style="font-size:13px;letter-spacing:.1em;text-transform:uppercase;color:#6B6358;margin-bottom:28px"><a href="/">Accueil</a> &nbsp;/&nbsp; <span style="color:#1F1B16;font-weight:700">Produits</span></div>
<div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:end;gap:20px 48px">
<h1 style="margin:0;font-family:'Fraunces',Georgia,serif;font-weight:400;font-size:92px;line-height:1;letter-spacing:-.03em">Tous nos <em style="color:#B4472B">produits.</em></h1>
<p style="margin:0;max-width:340px;color:#4A433A;font-size:17px">Découvrez l'ensemble de nos pièces pour femmes, hommes et enfants.</p>
</div>
<div style="display:flex;flex-wrap:wrap;gap:10px 32px;margin-top:48px;padding:14px 0;border-top:1.5px solid #1F1B16;border-bottom:1px solid #CFC5B5;font-size:15px;font-weight:500">
<a href="/produits" style="padding:8px 0;<?= $activeCategory === null ? 'font-weight:700;border-bottom:2px solid #B4472B;color:#B4472B' : '' ?>">Tout</a><?php foreach ($categories as $cat): ?><a href="/categorie/<?= (int)$cat['id'] ?>" style="padding:8px 0;<?= (int)$activeCategory === (int)$cat['id'] ? 'font-weight:700;border-bottom:2px solid #B4472B;color:#B4472B' : '' ?>"><?= h($cat['nom']) ?></a><?php endforeach; ?>
</div>
</section>

<section style="max-width:1280px;margin:0 auto;padding:32px 40px 64px">
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(300px,100%),1fr));gap:48px 28px">
<?php foreach ($produits as $index => $p): ?>
<a href="/produit/<?= (int)$p['id'] ?>" style="display:flex;flex-direction:column;gap:12px<?= $index % 3 === 1 ? ';margin-top:56px' : '' ?>"><img src="/assets/images/<?= h(basename($p['photo'])) ?>" alt="<?= h($p['nom']) ?>" style="width:100%;aspect-ratio:370/390;object-fit:cover;border-radius:6px"><span style="display:flex;justify-content:space-between;gap:12px;align-items:baseline"><span style="font-family:'Fraunces',Georgia,serif;font-size:24px"><?= h($p['nom']) ?></span><span style="font-weight:700">$<?= number_format((float)$p['prix'], 2) ?></span></span></a>
<?php endforeach; ?>

</div>
<nav aria-label="Pagination" style="display:flex;justify-content:center;gap:12px;margin-top:80px;font-weight:700">
<a href="#" style="width:48px;height:48px;border-radius:50%;background:#1F1B16;color:#F5EFE6;display:flex;align-items:center;justify-content:center">1</a>
<a href="#" style="width:48px;height:48px;border-radius:50%;border:1.5px solid #1F1B16;display:flex;align-items:center;justify-content:center">2</a>
<a href="#" style="width:48px;height:48px;border-radius:50%;border:1.5px solid #1F1B16;display:flex;align-items:center;justify-content:center">3</a>
<a href="#" style="width:48px;height:48px;border-radius:50%;border:1.5px solid #1F1B16;display:flex;align-items:center;justify-content:center">4</a>
<a href="#" aria-label="Page suivante" style="width:48px;height:48px;border-radius:50%;border:1.5px solid #1F1B16;display:flex;align-items:center;justify-content:center">→</a>
</nav>
</section>
<section style="max-width:1280px;margin:0 auto;padding:72px 40px">
<div style="background:#4F5B3A;color:#F5EFE6;border-radius:28px;padding:56px;display:grid;grid-template-columns:repeat(auto-fit,minmax(min(380px,100%),1fr));gap:48px;align-items:center">
<div style="display:flex;flex-direction:column;gap:22px">
<span style="font-size:13px;letter-spacing:.14em;text-transform:uppercase;font-weight:700;color:#E9C9A8">Maroquinerie</span>
<h2 style="margin:0;font-family:'Fraunces',Georgia,serif;font-weight:400;font-size:52px;line-height:1.08;letter-spacing:-.02em">Sacs en cuir, <em>nouvelle collection.</em></h2>
<p style="margin:0;max-width:420px;font-size:17px">Plus de 304 produits, des modèles différents pour chaque occasion, du quotidien à la soirée.</p>
<a href="#" style="align-self:flex-start;background:#F5EFE6;color:#1F1B16;border-radius:999px;padding:15px 30px;font-weight:700">Découvrir</a>
</div>
<div style="display:flex;gap:20px">
<img src="/assets/images/explore-image-01.jpg" alt="Sac matelassé noir et accessoires" style="flex:1;min-width:0;aspect-ratio:3/4;object-fit:cover;border-radius:999px 999px 0 0">
<img src="/assets/images/explore-image-02.jpg" alt="Femme en combinaison bleue avec un sac" style="flex:1;min-width:0;aspect-ratio:3/4;object-fit:cover;border-radius:999px 999px 0 0;margin-top:48px">
</div>
</div>
</section>

<section style="max-width:1280px;margin:0 auto;padding:40px 40px 112px;text-align:center;display:flex;flex-direction:column;align-items:center;gap:24px">
<h2 style="margin:0;font-family:'Fraunces',Georgia,serif;font-weight:400;font-size:60px;line-height:1.05;letter-spacing:-.025em;max-width:760px">Abonnez-vous et recevez <em style="color:#B4472B">30 % de réduction.</em></h2>
<p style="margin:0;color:#4A433A;max-width:460px">Une lettre de temps en temps : nouveautés, ventes privées et coulisses de la boutique.</p>
<form style="display:flex;flex-wrap:wrap;gap:12px;justify-content:center;width:100%;max-width:560px">
<label for="mail-a" style="position:absolute;left:-9999px">Adresse e-mail</label>
<input id="mail-a" type="email" placeholder="votre@email.com" style="flex:1 1 280px;min-width:0;height:56px;box-sizing:border-box;border:1.5px solid #1F1B16;border-radius:999px;background:transparent;padding:0 24px;font:inherit;font-size:16px;color:#1F1B16">
<button type="button" style="height:56px;background:#1F1B16;color:#F5EFE6;border:0;border-radius:999px;padding:0 32px;font:inherit;font-weight:700;font-size:16px;cursor:pointer">Je m'abonne</button>
</form>
</section>


<footer id="contact" style="background:#1F1B16;color:#E8E0D2">
<div style="max-width:1280px;margin:0 auto;padding:80px 40px 40px;display:grid;grid-template-columns:repeat(auto-fit,minmax(min(220px,100%),1fr));gap:40px">
<div style="display:flex;flex-direction:column;gap:14px"><span style="font-family:'Fraunces',Georgia,serif;font-style:italic;font-weight:600;font-size:32px;color:#F5EFE6">Hexashop</span><p style="margin:0;font-size:14px;max-width:260px">16501 Collins Ave, Sunny Isles Beach, FL 33160, United States</p><p style="margin:0;font-size:14px">hexashop@company.com<br>010-020-0340</p></div>
<div style="display:flex;flex-direction:column;gap:10px;font-size:14px"><b style="color:#F5EFE6;font-size:15px">Boutique</b><a href="#" style="padding:4px 0">Femmes</a><a href="#" style="padding:4px 0">Hommes</a><a href="#" style="padding:4px 0">Enfants</a></div>
<div style="display:flex;flex-direction:column;gap:10px;font-size:14px"><b style="color:#F5EFE6;font-size:15px">Liens utiles</b><a href="/" style="padding:4px 0">Accueil</a><a href="#" style="padding:4px 0">À propos</a><a href="#" style="padding:4px 0">Aide</a><a href="#" style="padding:4px 0">Contact</a></div>
<div style="display:flex;flex-direction:column;gap:10px;font-size:14px"><b style="color:#F5EFE6;font-size:15px">Horaires</b><span>Tous les jours<br>07:30 - 21:30</span><span>North Miami Beach</span></div>
</div>
<div style="max-width:1280px;margin:0 auto;padding:0 40px 40px;font-size:13px;color:#B9B0A0">Copyright © 2022 HexaShop Co., Ltd. Tous droits réservés. Design d'origine : TemplateMo.</div>
</footer>

</div>
</body>
</html>
