<?php
/**
 * check-tools.php
 *
 * Cas de contrôle des outils qui tournent sans WordPress :
 *   - scripts/post-page-via-rest.php : détection du H1, astra_meta.status
 *   - scripts/pre-flight-check.php   : QUIRK-17 (boutons Spectra)
 *
 * Usage : php evals/check-tools.php
 * Code de sortie : 0 si tous les cas passent, 1 sinon.
 */

require_once __DIR__ . '/../scripts/post-page-via-rest.php';
require_once __DIR__ . '/../scripts/pre-flight-check.php';

$count = 0;
$failed = 0;
function check($label, $expected, $actual) {
  global $count, $failed;
  $count++;
  if ($expected === $actual) {
    echo "OK     $label\n";
    return;
  }
  $failed++;
  echo "ÉCHEC  $label\n       attendu : " . json_encode($expected, JSON_UNESCAPED_UNICODE) . "\n       obtenu  : " . json_encode($actual, JSON_UNESCAPED_UNICODE) . "\n";
}

// === Détection du H1 (quirk #13) : masquer le titre de la page seulement si le contenu en affiche un ===
$h1_cases = [
  'H1 dans le HTML' => ['<!-- wp:heading {"level":1} --><h1 class="wp-block-heading">Titre</h1><!-- /wp:heading -->', true],
  'H1 après un commentaire' => ['<!-- hero --><h1>Titre</h1>', true],
  'H1 cité dans un commentaire' => ['<!-- Exemple : <h1>Titre</h1> --><p>Texte</p>', false],
  'H1 dans un commentaire non fermé' => ['<p>Texte</p><!-- <h1>Titre</h1>', false],
  'headingTag h1 sans balise h1' => ['<!-- wp:uagb/advanced-heading {"headingTag":"h1"} --><h2>Titre</h2><!-- /wp:uagb/advanced-heading -->', false],
  'H1 dans un script' => ['<script>var t = "<h1>Titre</h1>";</script><p>Texte</p>', false],
  'aucun titre' => ['<p>Texte</p>', false],
];
foreach ($h1_cases as $label => [$content, $expected]) {
  check("auto, $label", $expected, wpf_skill_astra_layout_meta($content, 'auto') !== []);
}
check('hero force les métas sans H1', 'disabled', wpf_skill_astra_layout_meta('<p>Texte</p>', 'hero')['site-post-title'] ?? null);
check('none n\'envoie rien avec un H1', [], wpf_skill_astra_layout_meta('<h1>Titre</h1>', 'none'));

$sent = wpf_skill_astra_layout_meta('<h1>Titre</h1>');
check('statut ok', 'ok', wpf_skill_astra_meta_report($sent, $sent)['status']);
check('statut ignored', 'ignored', wpf_skill_astra_meta_report($sent, [])['status']);
check('statut not_sent', 'not_sent', wpf_skill_astra_meta_report([], [])['status']);

// === QUIRK-17 : boutons Spectra ===
function quirk17($content) {
  $report = pre_flight_main($content);
  $found = [];
  foreach (['p0', 'p1', 'p2'] as $level) {
    foreach ($report[$level] as $v) if ($v['code'] === 'QUIRK-17') $found[] = $level;
  }
  return $found;
}
function button($attrs, $link_class = 'wp-block-button__link', $label = '<div class="uagb-button__link">Essai</div>') {
  return "<!-- wp:uagb/buttons-child $attrs -->\n"
    . '<div class="wp-block-uagb-buttons-child uagb-buttons__outer-wrap uagb-block-cta wp-block-button"><div class="uagb-button__wrapper">'
    . "<a class=\"uagb-buttons-repeater $link_class\" href=\"#\">$label</a></div></div>\n<!-- /wp:uagb/buttons-child -->\n";
}
$good = '{"block_id":"cta","inheritFromTheme":false,"background":"#000","leftPadding":32,"rightPadding":32}';
$old_html = '<div class="wp-block-uagb-buttons-child uagb-block-cta"><a class="uagb-buttons-repeater wp-block-uagb-buttons-child__link" href="#"><span class="uagb-button-text">Essai</span></a></div>';

check('bouton conforme', [], quirk17(button($good)));
check('libellé avec accolades', [], quirk17(button('{"block_id":"cta","inheritFromTheme":false,"label":"{{CTA}}","leftPadding":32}')));
check('icône seule, sans libellé', [], quirk17(button('{"block_id":"cta","removeText":true}', 'wp-block-button__link', '')));
check('secondaire hérité du thème', [], quirk17(button('{"block_id":"cta","buttonType":"secondary","inheritFromTheme":true}', 'ast-outline-button')));
check('ancien HTML, bons attributs', ['p1'], quirk17("<!-- wp:uagb/buttons-child $good -->\n$old_html\n<!-- /wp:uagb/buttons-child -->"));
check('ancien HTML suivi d\'un bouton conforme', ['p1'], quirk17("<!-- wp:uagb/buttons-child $good -->\n$old_html\n<!-- /wp:uagb/buttons-child -->\n" . button($good)));
check('bouton sans HTML', ['p1'], quirk17('<!-- wp:uagb/buttons-child ' . $good . ' /-->'));
check('virgule en trop', ['p0'], quirk17(button('{"block_id":"cta","leftPadding":8,}')));
check('accolade manquante, bouton suivant contrôlé', ['p0', 'p2'], quirk17(button('{"block_id":"a","leftPadding":32') . button('{"block_id":"b","inheritFromTheme":false,"leftPadding":8}')));
check('attribut non lu', ['p1'], quirk17(button('{"block_id":"cta","hoverBackgroundColor":"#000"}')));
check('padding étroit', ['p2'], quirk17(button('{"block_id":"cta","inheritFromTheme":false,"leftPadding":8}')));

// Sans inheritFromTheme, un site réglé sur l'héritage du thème ignore couleurs, bordures et marges intérieures.
$inherit_cases = [
  'couleur du texte' => ['"color":"#fff"', ['p1']],
  'fond transparent' => ['"backgroundType":"transparent"', ['p1']],
  'dégradé au survol' => ['"hovergradientColor1":"#000"', ['p1']],
  'marge intérieure' => ['"topPadding":20', ['p1']],
  'marge intérieure sur mobile' => ['"leftMobilePadding":32', ['p1']],
  'bordure' => ['"btnBorderTopWidth":2', ['p1']],
  'valeur vide' => ['"color":"","btnBorderColor":""', []],
  'aucun réglage' => ['"label":"Essai"', []],
  // Spectra émet ces réglages même quand le bouton hérite du thème.
  'marge extérieure, ombre et icône' => ['"topMargin":20,"boxShadowColor":"#000","iconColor":"#fff"', []],
  'hérite du thème, choix écrit' => ['"color":"#fff","inheritFromTheme":true', []],
];
foreach ($inherit_cases as $label => [$attrs, $expected]) {
  check("inheritFromTheme, $label", $expected, quirk17(button('{"block_id":"cta",' . $attrs . '}')));
}

$broken = pre_flight_main("\n\n" . button('{"block_id":"cta","leftPadding":8,}'));
check('JSON illisible : envoi bloqué', 'BLOCKED', $broken['status']);
check('JSON illisible : bouton et ligne nommés', true, strpos($broken['p0'][0]['msg'] ?? '', "'cta' (ligne 3)") !== false);

// === Le dépôt ne recommande pas ce que le contrôle rejette ===
$button_count = 0;
foreach (glob(__DIR__ . '/../patterns/*.md') as $file) {
  $content = file_get_contents($file);
  $n = substr_count($content, '<!-- wp:uagb/buttons-child');
  if (!$n) continue;
  $button_count += $n;
  check('boutons de patterns/' . basename($file), [], quirk17($content));
}
check('des boutons ont été contrôlés dans patterns/', true, $button_count > 0);

$unread = [];
foreach (glob(__DIR__ . '/../references/*.md') as $file) {
  $content = file_get_contents($file);
  // Le quirk #17 cite ces noms pour les déconseiller.
  if (basename($file) !== 'spectra-attributes-quirks.md' && preg_match('/hoverBackgroundColor|paddingBtn/', $content)) $unread[] = basename($file);
  // Exemples de bouton, en commentaire de bloc ou en JSON après leur titre.
  preg_match_all('/<!-- wp:uagb\/buttons-child (\{.*?\}) -->|(?:\/\/ uagb\/buttons-child|\/\/ CTA (?:primaire|secondaire)[^\n]*)\n(\{.*?\n\})/s', $content, $m);
  foreach (array_filter(array_merge($m[1], $m[2])) as $example) {
    foreach (array_keys(SPECTRA_BUTTON_UNREAD_ATTRS) as $attr) {
      if (strpos($example, "\"$attr\"") !== false) $unread[] = basename($file) . " : $attr";
    }
    if (strpos($example, '"inheritFromTheme"') === false) $unread[] = basename($file) . ' : inheritFromTheme absent';
  }
}
check('exemples de bouton des références', [], $unread);

echo "\n" . ($count - $failed) . " cas sur $count passent.\n";
exit($failed ? 1 : 0);
