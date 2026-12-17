<section class="conteneur" style="padding-top:40px;padding-bottom:24px">
<div style="font-size:13px;letter-spacing:.1em;text-transform:uppercase;color:#6B6358;margin-bottom:28px"><a href="/">Accueil</a> &nbsp;/&nbsp; <span style="color:#1F1B16;font-weight:700">Produits</span></div>
<div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:end;gap:20px 48px"><h1 style="margin:0;font-family:'Fraunces',Georgia,serif;font-weight:400;font-size:clamp(48px,7vw,92px);line-height:1"><?= isset($categorie) ? htmlspecialchars($categorie['nom']) : 'Tous nos <em style="color:#B4472B">produits.</em>' ?></h1><p style="margin:0;max-width:340px;color:#4A433A;font-size:17px">Découvrez l'ensemble de nos pièces pour femmes, hommes et enfants.</p></div>
<div style="display:flex;flex-wrap:wrap;gap:10px 32px;margin-top:48px;padding:14px 0;border-top:1.5px solid #1F1B16;border-bottom:1px solid #CFC5B5;font-size:15px;font-weight:500">
<a href="/produits" style="<?= $active===null?'color:#B4472B;font-weight:700;border-bottom:2px solid #B4472B':'' ?>">Tout</a>
<?php foreach($categories as $cat): ?><a href="/categorie/<?= (int)$cat['id'] ?>" style="<?= $active===(int)$cat['id']?'color:#B4472B;font-weight:700;border-bottom:2px solid #B4472B':'' ?>"><?= htmlspecialchars($cat['nom']) ?></a><?php endforeach; ?>
</div></section>
<section class="conteneur" style="padding-top:32px;padding-bottom:64px">
<?php if (empty($produits)): ?><p>Aucun produit pour le moment.</p><?php else: ?><div class="grille-produits">
<?php foreach($produits as $p): ?><a href="/produit/<?= (int)$p['id'] ?>"><img src="/<?= htmlspecialchars($p['photo']) ?>" alt="<?= htmlspecialchars($p['nom']) ?>"><span style="display:flex;justify-content:space-between;gap:12px;align-items:baseline"><span style="font-family:'Fraunces',Georgia,serif;font-size:24px"><?= htmlspecialchars($p['nom']) ?></span><b>$<?= number_format((float)$p['prix'],2,'.','') ?></b></span></a><?php endforeach; ?>
</div><?php endif; ?></section>
