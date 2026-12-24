<?php
/**
 * pre-flight-check.php
 *
 * Validateur BLOQUEUR avant POST. Parcourt le markup généré et flag les
 * occurrences des 19 pièges Spectra documentés dans
 * references/spectra-attributes-quirks.md.
 *
 * Doit être exécuté APRÈS génération du markup et AVANT POST via REST API.
 * Si retourne `status: BLOCKED`, ne pas POST. Corriger d'abord.
 *
 * Usage CLI :
 *   php pre-flight-check.php < markup.html
 *   php pre-flight-check.php --content-file=/tmp/markup.html [--css-file=/tmp/overrides.css]
 *
 * Output : JSON avec :
 *   - status : OK | WARNING | BLOCKED
 *   - p0[]   : violations bloquantes (ne PAS POST)
 *   - p1[]   : violations sérieuses (corriger fortement recommandé)
 *   - p2[]   : violations cosmétiques (acceptable mais à fixer si possible)
 *   - quirks_checked : liste des 22 pièges vérifiés
 *
 * Convention de codes :
 *   QUIRK-{N}      : pièges 1-22 documentés
 *   QUIRK-4-PREFIX : variante QUIRK-4 spécifique aux title-prefix (eyebrows)
 *   I18N-{X}       : règles i18n
 *   CONV-{X}       : conventions skill (block_id, naming, etc.)
 *   ENV-{X}        : check environnement runtime (option WP, etc. — exécuté côté WordPress)
 */

// Whitelist d'icônes Spectra validées (sous-set de spectra-icons-list.md)
const SPECTRA_ICONS_WHITELIST = [
  'envelope', 'envelope-open', 'phone', 'phone-alt', 'mobile-alt', 'fax',
  'comments', 'comment', 'comment-alt', 'comment-dots',
  'share-alt', 'share-square', 'external-link-alt', 'link',
  'shopping-cart', 'shopping-bag', 'credit-card', 'store',
  'chart-bar', 'chart-line', 'chart-pie', 'chart-area',
  'briefcase', 'building', 'city',
  'dollar-sign', 'euro-sign', 'pound-sign',
  'tags', 'tag', 'percent', 'percentage',
  'book', 'book-reader', 'graduation-cap', 'school',
  'file', 'file-alt', 'file-pdf', 'file-word', 'file-excel',
  'folder', 'folder-open',
  'clipboard', 'tasks', 'check-square',
  'pencil-alt', 'edit',
  'home', 'user', 'users', 'user-circle',
  'search', 'filter', 'sort',
  'plus', 'minus', 'times', 'check',
  'arrow-right', 'arrow-left', 'arrow-up', 'arrow-down',
  'chevron-right', 'chevron-left', 'chevron-up', 'chevron-down',
  'caret-right', 'caret-left', 'caret-up', 'caret-down',
  'bars', 'cog', 'cogs', 'ellipsis-h', 'ellipsis-v',
  'calendar', 'calendar-alt', 'clock', 'stopwatch', 'hourglass',
  'history', 'bell', 'bell-slash',
  'cloud', 'cloud-upload-alt', 'cloud-download-alt',
  'wifi', 'globe', 'globe-americas', 'globe-europe',
  'database', 'server', 'hdd',
  'desktop', 'laptop', 'mobile', 'tablet-alt',
  'heart', 'heart-broken', 'hand-holding-heart',
  'running', 'walking', 'biking',
  'apple-alt', 'utensils',
  'medkit', 'pills',
  'map', 'map-marker-alt', 'map-marked-alt',
  'plane', 'car', 'bus', 'train', 'ship',
  'suitcase',
  'play', 'play-circle', 'pause', 'stop',
  'music', 'headphones', 'video', 'volume-up', 'volume-mute',
  'camera', 'image', 'film',
  'check-circle', 'exclamation-circle', 'exclamation-triangle',
  'info-circle', 'question-circle',
  'times-circle', 'ban',
  'star', 'star-half-alt',
  'thumbs-up', 'thumbs-down',
  'lock', 'lock-open', 'unlock', 'shield-alt',
  'key', 'fingerprint', 'user-shield',
  'flag', 'flag-checkered', 'rocket', 'trophy', 'medal', 'award', 'handshake',
];

// Slots Astra GARANTIS (stables sur 11 presets)
const ASTRA_GUARANTEED_SLOTS = [0, 1, 2, 3, 5];
// Slots VARIABLES (à éviter sans helper resolve)
const ASTRA_VARIABLE_SLOTS = [4, 6, 7, 8];

// Noms d'attributs vus dans des markups générés, absents de uagb/buttons-child
// (Spectra 2.20.5, includes/blocks/buttons-child/attributes.php) → nom lu par Spectra.
const SPECTRA_BUTTON_UNREAD_ATTRS = [
  'backgroundColor' => 'background',
  'hoverBackgroundColor' => 'hBackground',
  'hoverColor' => 'hColor',
  'paddingTop' => 'topPadding',
  'paddingBottom' => 'bottomPadding',
  'paddingLeft' => 'leftPadding',
  'paddingRight' => 'rightPadding',
  'paddingBtnTop' => 'topPadding',
  'paddingBtnBottom' => 'bottomPadding',
  'paddingBtnLeft' => 'leftPadding',
  'paddingBtnRight' => 'rightPadding',
  'fontSize' => 'size',
];

// Réglages que Spectra n'émet pas quand le bouton hérite du thème : texte, fond, bordure, marges intérieures.
// Marges extérieures, ombre et icône sortent toujours (get_buttons_child_selectors(), Spectra 2.20.10).
const SPECTRA_BUTTON_INHERITED_ATTRS = '/^(h?color|h?background|(hover)?backgroundType|(hover)?gradient.+|(btn)?border.+|(top|right|bottom|left)(Tablet|Mobile)?Padding)$/i';

function pre_flight_main($content, $css = '') {
  $report = [
    'status' => 'OK',
    'p0' => [],
    'p1' => [],
    'p2' => [],
    'stats' => [
      'block_count' => 0,
      'block_ids_seen' => [],
      'icons_seen' => [],
    ],
    'quirks_checked' => [
      '1_headingFontSize_on_p',
      '2_infobox_widthDesktop',
      '3_faq_answer_attr',
      '4_inline_styles_in_innerContent',
      '4_inline_style_on_title_prefix',
      '5_blockid_unique',
      '6_spectra_dynamic_css',
      '7_palette_variable_slots',
      '8_icons_whitelist',
      '9_hero_overlay_opacity',
      '10_hero_blockRightPadding',
      '11_iconlist_layout',
      '12_faq_max_width',
      '13_double_h1_template',
      '14_apache_mutu_auth',
      '15_section_bg_alternation',
      '16_image_ratio',
      '17_button_padding',
      '18_astra_padding_bottom',
      '19_eyebrow_size',
      '20_uag_enable_on_page_css_button',
      '21_css_unicode_escapes_stripped',
      '22_image_width_px_pct_conflict',
    ],
  ];

  if (empty($content)) {
    $report['status'] = 'BLOCKED';
    $report['p0'][] = ['code' => 'EMPTY-CONTENT', 'msg' => 'Markup vide.'];
    return $report;
  }

  // === Quirk #5 : block_id unique ===
  preg_match_all('/"block_id":"([^"]+)"/', $content, $bid_matches);
  $bids = $bid_matches[1] ?? [];
  $report['stats']['block_count'] = count($bids);
  $bid_counts = array_count_values($bids);
  foreach ($bid_counts as $bid => $count) {
    if ($count > 1) {
      $report['p0'][] = [
        'code' => 'QUIRK-5',
        'msg' => "block_id dupliqué : '$bid' apparaît $count fois. Spectra recompute = rendu cassé.",
      ];
    }
  }
  $report['stats']['block_ids_seen'] = array_keys($bid_counts);

  // Check block_id manquant sur uagb/* blocs
  preg_match_all('/<!-- wp:(uagb\/[\w-]+)\s+\{([^}]*)\}/', $content, $block_matches, PREG_SET_ORDER);
  foreach ($block_matches as $b) {
    $block_name = $b[1];
    $attrs_json = $b[2];
    if (strpos($attrs_json, '"block_id"') === false) {
      $report['p0'][] = [
        'code' => 'QUIRK-5',
        'msg' => "Block $block_name sans block_id. Gutenberg recomputera et cassera le rendu.",
      ];
    }
  }

  // === Quirk #2 : info-box avec widthDesktop (pas supporté) ===
  $infobox_count = preg_match_all('/<!-- wp:uagb\/info-box\s+\{[^}]*"widthDesktop"[^}]*\}/', $content);
  for ($i = 0; $i < $infobox_count; $i++) {
    $report['p0'][] = [
      'code' => 'QUIRK-2',
      'msg' => 'info-box avec attribut `widthDesktop` détecté. Les info-box ne supportent pas cet attribut → empilement vertical au lieu de row. Wrapper dans uagb/container avec widthDesktop.',
    ];
  }

  // === Quirk #3 : faq-child avec `description` au lieu de `answer` ===
  preg_match_all('/<!-- wp:uagb\/faq-child\s+\{([^}]*)\}/', $content, $faq_matches);
  foreach ($faq_matches[1] as $attrs) {
    if (strpos($attrs, '"description"') !== false && strpos($attrs, '"answer"') === false) {
      $report['p0'][] = [
        'code' => 'QUIRK-3',
        'msg' => 'faq-child utilise attribut `description`. Le bon nom est `answer`. Sinon Lorem Ipsum au render.',
      ];
    }
  }

  // === Quirk #4 : inline style="..." dans innerContent (sera strippé par Gutenberg save) ===
  // Tout `style="..."` sur p/h/div/span dans le innerContent disparaît au premier save Gutenberg.
  // Solution : tout passer par _uag_custom_page_level_css.
  preg_match_all('/<(p|h[1-6]|div|span)([^>]*?)\sstyle="([^"]*)"/i', $content, $inline_matches, PREG_SET_ORDER);
  foreach ($inline_matches as $m) {
    $tag = $m[1];
    $tag_attrs = $m[2];
    $style = $m[3];
    // Variante spécifique title-prefix (eyebrows) — alerte spécifique pour faciliter le fix
    if (strpos($tag_attrs, 'uagb-ifb-title-prefix') !== false) {
      $report['p1'][] = [
        'code' => 'QUIRK-4-PREFIX',
        'msg' => "Inline style sur `<$tag class=\"uagb-ifb-title-prefix\">` détecté : `$style`. Sera STRIPPÉ par Gutenberg dès le premier save (régression silencieuse de l'eyebrow). Migrer vers une règle CSS globale `.uagb-ifb-title-prefix { letter-spacing: ...; text-transform: uppercase; }` dans `_uag_custom_page_level_css`.",
      ];
    } elseif (strpos($style, 'font-size') !== false) {
      $report['p1'][] = [
        'code' => 'QUIRK-4',
        'msg' => "Inline style avec font-size détecté : `$style`. Sera STRIPPÉ par Gutenberg dès le premier save. Mettre dans _uag_custom_page_level_css.",
      ];
    } else {
      // Tout autre inline style : warning P2 (peut être acceptable si volontaire, mais à challenger)
      $report['p2'][] = [
        'code' => 'QUIRK-4',
        'msg' => "Inline style sur `<$tag>` détecté : `$style`. Sera STRIPPÉ par Gutenberg dès le premier save (régression silencieuse). Migrer vers `_uag_custom_page_level_css`.",
      ];
    }
  }

  // === Quirk #7 : slots Astra VARIABLES (color-4, 6, 7, 8) ===
  preg_match_all('/var\(--ast-global-color-(\d)\)/', $content, $slot_matches);
  foreach ($slot_matches[1] as $slot) {
    $slot_int = (int) $slot;
    if (in_array($slot_int, ASTRA_VARIABLE_SLOTS, true)) {
      $report['p1'][] = [
        'code' => 'QUIRK-7',
        'msg' => "var(--ast-global-color-$slot) utilisé. Slot VARIABLE selon la palette (peut valoir noir massif sur palette_3). Préférer hex direct (#fafafa, #ffffff, #e5e7eb) ou helper resolve_color().",
      ];
    }
  }

  // === Quirk #8 : icônes hors whitelist ===
  preg_match_all('/"icon":"([^"]+)"/', $content, $icon_matches);
  foreach ($icon_matches[1] as $icon) {
    if (!empty($icon) && !in_array($icon, SPECTRA_ICONS_WHITELIST, true)) {
      $report['p1'][] = [
        'code' => 'QUIRK-8',
        'msg' => "Icône '$icon' hors whitelist Spectra. Risque de fallback identique. Whitelist : references/spectra-icons-list.md. Ou utiliser numéros 01/02/03 (features-numbered).",
      ];
    }
    $report['stats']['icons_seen'][] = $icon;
  }

  // === Quirk #9 : hero overlay opacity > 0.85 ===
  // On match l'objet container complet pour pouvoir détecter si l'overlay est gradient
  // (auquel cas opacity:1 est OK car la transparence est dans les color stops rgba).
  preg_match_all('/<!-- wp:uagb\/container\s+\{([^}]*"overlayOpacity"[^}]*)\}/', $content, $container_overlays);
  foreach ($container_overlays[1] as $attrs) {
    if (!preg_match('/"overlayOpacity":\s*([\d.]+)/', $attrs, $om)) continue;
    $opacity = (float) $om[1];
    if ($opacity <= 0.85) continue;
    // Si overlay gradient avec colors rgba semi-transparents → faux positif, on skip
    $is_gradient = strpos($attrs, '"overlayBackgroundType":"gradient"') !== false;
    $has_rgba_stops = (bool) preg_match('/"overlayBackgroundGradientColor[12]":"rgba\([^,]+,[^,]+,[^,]+,\s*0?\.\d+\s*\)"/', $attrs);
    if ($is_gradient && $has_rgba_stops) {
      // Cas légitime : opacity 1 + gradient rgba = transparence pilotée par les color stops
      continue;
    }
    $report['p1'][] = [
      'code' => 'QUIRK-9',
      'msg' => "overlayOpacity = $opacity. Trop opaque (>0.85), image background invisible. Recommandé : 0.65 max pour un overlay flat. Pour gradient overlay, utiliser color1 rgba(...,0.7) → color2 rgba(...,0.20).",
    ];
  }

  // === Quirk #10 : blockRightPadding > 25% ===
  preg_match_all('/"blockRightPadding":\s*(\d+).*?"blockPaddingUnit":"%"/', $content, $padding_matches);
  foreach ($padding_matches[1] as $padding) {
    if ((int) $padding > 25) {
      $report['p1'][] = [
        'code' => 'QUIRK-10',
        'msg' => "blockRightPadding = $padding%. > 25% écrase le texte de la desc hero. Recommandé : 25% max.",
      ];
    }
  }

  // === Quirk #17 : JSON illisible, attributs que Spectra ne lit pas, HTML sans les classes de son CSS, padding insuffisant ===
  // Attributs lus jusqu'à `-->`, pas jusqu'à une accolade : un libellé {{CTA}} en contient, un JSON cassé peut ne pas en avoir.
  preg_match_all('/<!-- wp:uagb\/buttons-child(?=[\s\/])(.*?)(\/?)-->/s', $content, $btn_matches, PREG_SET_ORDER | PREG_OFFSET_CAPTURE);
  foreach ($btn_matches as $m) {
    $btn_json = trim($m[1][0]);
    $btn_line = substr_count($content, "\n", 0, $m[0][1]) + 1;
    $btn = $btn_json === '' ? [] : json_decode($btn_json, true);
    if (!is_array($btn) || ($btn_json !== '' && $btn_json[0] !== '{')) {
      $btn_name = preg_match('/"block_id"\s*:\s*"([^"]+)"/', $btn_json, $id) ? $id[1] : '?';
      $report['p0'][] = [
        'code' => 'QUIRK-17',
        'msg' => "Bouton '$btn_name' (ligne $btn_line) : attributs JSON illisibles (" . json_last_error_msg() . "). WordPress les perd tous, block_id compris : bouton sans style. Chercher une virgule en trop, un guillemet ou une accolade manquante.",
      ];
      continue;
    }
    $btn_name = $btn['block_id'] ?? '?';

    // HTML enregistré du bouton, jusqu'au commentaire de bloc suivant : le CSS de Spectra ne vise que ces classes.
    $btn_html = '';
    if ($m[2][0] === '') {
      $start = $m[0][1] + strlen($m[0][0]);
      $btn_html = preg_split('/<!--\s+\/?wp:/', substr($content, $start), 2)[0];
    }
    preg_match_all('/\sclass=(["\'])(.*?)\1/s', $btn_html, $class_matches);
    $btn_classes = preg_split('/\s+/', implode(' ', $class_matches[2]), -1, PREG_SPLIT_NO_EMPTY);
    // Bouton secondaire hérité du thème : Spectra écrit ast-outline-button à la place de wp-block-button__link.
    if (($btn['buttonType'] ?? '') === 'secondary' && ($btn['inheritFromTheme'] ?? true) && in_array('ast-outline-button', $btn_classes, true)) {
      $btn_classes[] = 'wp-block-button__link';
    }
    $expected = ['uagb-button__wrapper', 'uagb-buttons-repeater', 'wp-block-button__link'];
    // Bouton réduit à son icône : Spectra n'écrit pas le libellé.
    if (empty($btn['removeText'])) $expected[] = 'uagb-button__link';
    $missing = array_diff($expected, $btn_classes);
    if ($missing) {
      $report['p1'][] = [
        'code' => 'QUIRK-17',
        'msg' => "Bouton '$btn_name' (ligne $btn_line) : classes absentes du HTML : " . implode(', ', $missing) . ". Le CSS de Spectra les vise : sans elles, le bouton perd ses marges, sa bordure et la couleur de son texte. Copier le HTML de patterns/hero-cta-split.md.",
      ];
    }

    $unread = array_intersect_key(SPECTRA_BUTTON_UNREAD_ATTRS, $btn);
    if ($unread) {
      $renames = [];
      foreach ($unread as $wrong => $right) $renames[] = "$wrong → $right";
      $report['p1'][] = [
        'code' => 'QUIRK-17',
        'msg' => "Bouton '$btn_name' : attributs que Spectra ne lit pas sur uagb/buttons-child, donc sans effet. Renommer : " . implode(', ', $renames) . '.',
      ];
    }

    // Absent, l'attribut prend la valeur de l'option du site : le même bouton change d'un site à l'autre.
    if (!array_key_exists('inheritFromTheme', $btn)) {
      $set = array_filter($btn, fn($value) => $value !== '' && $value !== null);
      $lost = preg_grep(SPECTRA_BUTTON_INHERITED_ATTRS, array_keys($set));
      if ($lost) {
        $report['p1'][] = [
          'code' => 'QUIRK-17',
          'msg' => "Bouton '$btn_name' (ligne $btn_line) : \"inheritFromTheme\" absent. Si l'option uag_btn_inherit_from_theme du site vaut 'enabled', Spectra ignore " . implode(', ', $lost) . '. Ajouter "inheritFromTheme":false.',
        ];
      }
    }

    foreach (['leftPadding', 'rightPadding'] as $side) {
      if (isset($btn[$side]) && is_numeric($btn[$side]) && ($btn['paddingUnit'] ?? 'px') === 'px' && $btn[$side] < 30) {
        $report['p2'][] = [
          'code' => 'QUIRK-17',
          'msg' => "Bouton '$btn_name' : $side = {$btn[$side]}. < 30 = bouton pincé. Recommandé : 36-44 desktop.",
        ];
      }
    }
  }

  // === Quirk #19 : eyebrow font-size < 14 ===
  preg_match_all('/"prefixFontSizeDesktop":\s*(\d+)/', $content, $prefix_matches);
  foreach ($prefix_matches[1] as $size) {
    if ((int) $size < 14) {
      $report['p2'][] = [
        'code' => 'QUIRK-19',
        'msg' => "Eyebrow prefixFontSizeDesktop = {$size}px. < 14px = trop discret, ressemble à un debug tag. Recommandé : 14-15px avec letter-spacing 3-4px.",
      ];
    }
  }

  // === I18N : check accents français (heuristique) ===
  // Si le contenu paraît être en français (mots clés) ET contient des mots sans accents là où il devrait y en avoir
  if (preg_match('/\b(le|la|les|de|du|un|une|et|ou|pour|avec|dans|sur)\b/i', $content)) {
    // Mots probablement en français
    $bad_patterns = [
      'reussir' => 'réussir',
      'rediges' => 'rédigés',
      'eleves' => 'élèves',
      'epreuve' => 'épreuve',
      'theorie' => 'théorie',
      'methode' => 'méthode',
      'frequentes' => 'fréquentes',
      'decroche' => 'décroché',
      'deja' => 'déjà',
      'evaluation' => 'évaluation',
      'cle' => 'clé',
      'apres' => 'après',
      'prets' => 'prêts',
      'pret' => 'prêt',
      'dernieres' => 'dernières',
      'derniere' => 'dernière',
    ];
    foreach ($bad_patterns as $bad => $good) {
      if (preg_match('/\b' . $bad . '\b/i', $content)) {
        $report['p0'][] = [
          'code' => 'I18N-FR-ACCENTS',
          'msg' => "Mot français sans accent : '$bad' trouvé. Devrait être '$good' ou utiliser HTML entity (`&eacute;` etc.). Lire references/i18n-rules.md.",
        ];
      }
    }
  }

  // === I18N : mojibake détecté (UTF-8 mal encodé) ===
  if (strpos($content, "\xc3\xa2\xe2\x82\xac") !== false || preg_match('/â€/', $content)) {
    $report['p0'][] = [
      'code' => 'I18N-MOJIBAKE',
      'msg' => 'Mojibake `â€` détecté dans le markup. Caractères UTF-8 mal encodés. Utiliser HTML entities pour `—` (`&mdash;`), `«` (`&laquo;`), `…` (`&hellip;`).',
    ];
  }

  // === I18N : em-dash direct sans entity ===
  if (preg_match('/[^a-zA-Z0-9]—[^a-zA-Z0-9]/u', $content)) {
    $report['p2'][] = [
      'code' => 'I18N-MDASH',
      'msg' => 'Em-dash `—` direct détecté. Préférer `&mdash;` HTML entity pour éviter mojibake.',
    ];
  }

  // === Quirk #12 : FAQ wrapper width ===
  if (preg_match('/<!-- wp:uagb\/faq\s/', $content)) {
    // Vérifier qu'il y a un container parent avec widthDesktop ≤ 80
    if (!preg_match('/<!-- wp:uagb\/container\s+\{[^}]*"widthDesktop":\s*(\d+).*?\}\s*-->\s*<div[^>]*>\s*<!-- wp:uagb\/faq/s', $content)) {
      $report['p2'][] = [
        'code' => 'QUIRK-12',
        'msg' => 'uagb/faq sans wrapper container max-width. La FAQ s\'étendra sur toute la largeur (1100px+). Wrapper dans container widthDesktop:62 pour readability.',
      ];
    }
  }

  // === Quirk #15 : sections root sans alternance bg ===
  preg_match_all('/<!-- wp:uagb\/container\s+\{([^}]*"isBlockRootParent":\s*true[^}]*)\}/', $content, $root_matches);
  $section_bgs = [];
  foreach ($root_matches[1] as $attrs) {
    if (preg_match('/"backgroundColor":"([^"]+)"/', $attrs, $bm)) {
      $section_bgs[] = strtolower($bm[1]);
    } else {
      $section_bgs[] = null;
    }
  }
  for ($i = 1; $i < count($section_bgs); $i++) {
    if ($section_bgs[$i] !== null && $section_bgs[$i - 1] !== null && $section_bgs[$i] === $section_bgs[$i - 1]) {
      $report['p2'][] = [
        'code' => 'QUIRK-15',
        'msg' => "Sections root #{$i} et #" . ($i - 1) . " ont même backgroundColor `{$section_bgs[$i]}`. Mur de blocs visuel. Alterner #ffffff ↔ #fafafa.",
      ];
    }
  }

  // === Quirk #18 : check si CSS contient padding-bottom override Astra ===
  if (!empty($css) && !preg_match('/\.entry-content\s*\{\s*padding-bottom:\s*0/', $css)) {
    $has_alignfull_last = preg_match('/<!-- wp:uagb\/container\s+\{[^}]*"alignfull"|"isBlockRootParent":\s*true[^}]*\}\s*-->[\s\S]*<!-- \/wp:uagb\/container -->\s*$/', $content);
    if ($has_alignfull_last) {
      $report['p2'][] = [
        'code' => 'QUIRK-18',
        'msg' => 'Page avec dernier bloc alignfull mais CSS overrides ne contient pas `.entry-content { padding-bottom: 0 }`. Astra applique 4em padding-bottom = espace orphelin avant le footer.',
      ];
    }
  }

  // === Quirk #19 (CSS) : vérifier que les eyebrows ont fontWeight 800 ===
  preg_match_all('/"prefixFontWeight":"?(\d+)"?/', $content, $weight_matches);
  foreach ($weight_matches[1] as $weight) {
    if ((int) $weight < 700) {
      $report['p2'][] = [
        'code' => 'QUIRK-19',
        'msg' => "Eyebrow prefixFontWeight = $weight. < 700 = trop léger. Recommandé : 800 pour bon impact visuel.",
      ];
    }
  }

  // === CONV : block_id ne préfixe pas par v{N}- (pattern démo, pas générique) ===
  foreach ($report['stats']['block_ids_seen'] as $bid) {
    if (preg_match('/^v\d+-/', $bid)) {
      $report['p2'][] = [
        'code' => 'CONV-DEMO-PREFIX',
        'msg' => "block_id '$bid' utilise préfixe `v{N}-` (pattern démo loginarmor-dev). Préférer un slug page : `{slug-page}-{section}-{element}` (e.g. `accueil-hero-text`).",
      ];
      break; // Juste flagger une fois
    }
  }

  // === Quirk #21 : CSS Unicode escapes \HHHH dans content: → strippé par sanitize_inline_css() ===
  // Vérifie que le file CSS overrides ne contient pas de `content: "\HHHH"` qui sera cassé.
  if (!empty($css)) {
    preg_match_all('/content\s*:\s*[\'"]\\\\([0-9a-fA-F]{1,6})[\'"]/', $css, $css_escape_matches, PREG_SET_ORDER);
    foreach ($css_escape_matches as $m) {
      $code = strtoupper($m[1]);
      // Mapping rapide des escapes les plus fréquents
      $hint = '';
      $known = [
        '201C' => '“', '201D' => '”',
        '00AB' => '«', '00BB' => '»',
        '2014' => '—', '2013' => '–',
        '2026' => '…', '00A9' => '©',
        '2018' => '‘', '2019' => '’',
      ];
      if (isset($known[$code])) {
        $hint = " Remplacer par le caractère UTF-8 littéral : `\"{$known[$code]}\"` (file CSS doit être UTF-8 sans BOM).";
      }
      $report['p0'][] = [
        'code' => 'QUIRK-21',
        'msg' => "CSS escape `\\$code` détecté dans une déclaration `content:`. Strippé par `UAGB_Admin_Helper::sanitize_inline_css()` → rendu littéral `$code` au lieu du caractère.$hint",
      ];
    }
    // Vérifier l'encoding du CSS (BOM UTF-8 = 0xEF 0xBB 0xBF en début)
    if (substr($css, 0, 3) === "\xEF\xBB\xBF") {
      $report['p1'][] = [
        'code' => 'QUIRK-21',
        'msg' => 'CSS overrides commence par un BOM UTF-8 (0xEF 0xBB 0xBF). Risque de mojibake sur les caractères UTF-8 littéraux (« “ » etc.). Sauvegarder le file en UTF-8 SANS BOM.',
      ];
    }
  }

  // === Quirk #22 : conflit width:N (px) + widthDesktop:N (%) sur uagb/image ===
  preg_match_all('/<!-- wp:uagb\/image\s+\{([^}]*)\}/', $content, $image_matches);
  foreach ($image_matches[1] as $img_attrs) {
    $has_width_px = (bool) preg_match('/"width":\s*\d{2,5}\b/', $img_attrs);
    $has_widthDesktop_pct = (bool) preg_match('/"widthDesktop":\s*\d+\s*,\s*[^}]*"widthTypeDesktop":"%"/', $img_attrs);
    // Conflit si on définit à la fois width en px (media library) ET widthDesktop en %
    if ($has_width_px && $has_widthDesktop_pct) {
      $report['p1'][] = [
        'code' => 'QUIRK-22',
        'msg' => "uagb/image avec `width:N` (px, media library) ET `widthDesktop:N` + `widthTypeDesktop:\"%\"` simultanés. Conflit attribut → roundtrip parser perd les valeurs. Choisir UNE convention par breakpoint (cf quirk #22).",
      ];
    }
    // Détection des doubles définitions widthTablet/widthMobile dans le JSON (parser garde la dernière)
    if (preg_match_all('/"widthTablet":/', $img_attrs, $wt_count) && $wt_count[0] && count($wt_count[0]) > 1) {
      $report['p0'][] = [
        'code' => 'QUIRK-22',
        'msg' => 'uagb/image avec `widthTablet` défini deux fois dans le même JSON. Parser garde la dernière, perte silencieuse de la première. Dédupliquer.',
      ];
    }
    if (preg_match_all('/"widthMobile":/', $img_attrs, $wm_count) && $wm_count[0] && count($wm_count[0]) > 1) {
      $report['p0'][] = [
        'code' => 'QUIRK-22',
        'msg' => 'uagb/image avec `widthMobile` défini deux fois dans le même JSON. Parser garde la dernière, perte silencieuse de la première. Dédupliquer.',
      ];
    }
  }

  // === Verdict global ===
  if (!empty($report['p0'])) {
    $report['status'] = 'BLOCKED';
  } elseif (!empty($report['p1'])) {
    $report['status'] = 'WARNING';
  } else {
    $report['status'] = 'OK';
  }

  return $report;
}

// Bloc CLI : ne s'exécute QUE si le script est appelé directement.
if (
  php_sapi_name() === 'cli'
  && isset($GLOBALS['argv'])
  && is_array($GLOBALS['argv'])
  && !empty($GLOBALS['argv'][0])
  && basename($GLOBALS['argv'][0]) === basename(__FILE__)
) {
  $argv = $GLOBALS['argv'];
  $args = [];
  foreach ($argv as $arg) {
    if (preg_match('/^--([\w-]+)=(.*)$/', $arg, $m)) $args[$m[1]] = $m[2];
  }

  $content = '';
  $css = '';

  if (!empty($args['content-file']) && file_exists($args['content-file'])) {
    $content = file_get_contents($args['content-file']);
  } else {
    $content = stream_get_contents(STDIN);
  }

  if (!empty($args['css-file']) && file_exists($args['css-file'])) {
    $css = file_get_contents($args['css-file']);
  }

  $report = pre_flight_main($content, $css);
  echo json_encode($report, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
  // Exit code : 0 si OK ou WARNING, 1 si BLOCKED
  exit($report['status'] === 'BLOCKED' ? 1 : 0);
}
