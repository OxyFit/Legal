<?php
/**
 * OxyFit Legal — standalone policy site front controller.
 * Canonical host: https://legal.oxyfit.org/ (local dev also serves /legal).
 * Policies in this project are drafts requiring legal review before final publication.
 */
declare(strict_types=1);

require_once __DIR__ . '/_alert_client.php';
oxyfitAlertClientInstall('legal');
$manifest = require __DIR__ . '/manifest.php';
$policies = $manifest['policies'] ?? [];
$company = $manifest['company'] ?? [];

$requestPath = rawurldecode((string)(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/'));
$envBase = $_SERVER['OXYFIT_LEGAL_BASE_PATH'] ?? getenv('OXYFIT_LEGAL_BASE_PATH');
$base = '';
if (is_string($envBase) && trim($envBase) !== '') {
    $base = '/' . trim($envBase, '/');
    if ($base === '/') $base = '';
} else {
    $scriptName = str_replace('\\', '/', (string)($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
    if (substr($scriptName, -10) === '/index.php') {
        $dir = substr($scriptName, 0, -10);
    } else {
        $dir = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');
    }
    $dir = ($dir === '.' || $dir === '/') ? '' : $dir;
    if (preg_match('#^(.*)/legal$#', $dir, $dirMatch)) {
        $base = $dirMatch[1] . '/legal';
    } else {
        $base = $dir;
    }
}
if (preg_match('#/index\.php$#i', $requestPath)) {
    header('Location: ' . ($base === '' ? '/' : $base), true, 301);
    exit;
}
if ($base !== '' && ($requestPath === $base || strpos($requestPath, $base . '/') === 0)) {
    $rest = substr($requestPath, strlen($base));
} else {
    $rest = $requestPath;
}
$rest = trim($rest, '/');
$segments = $rest === '' ? [] : array_values(array_filter(explode('/', $rest), static fn($s) => $s !== ''));

$domainFile = __DIR__ . '/_domains.php';
if (!function_exists('oxyfitDomainConfig')) {
    if (is_file($domainFile)) require_once $domainFile;
}
if (!function_exists('oxyfitDomainConfig')) {
    http_response_code(500);
    header('Content-Type: text/html; charset=UTF-8');
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><title>Configuration error</title></head><body style="font-family:system-ui,sans-serif;padding:2rem"><h1>Configuration error</h1><p>The central OxyFit domain configuration file is missing.</p></body></html>';
    exit;
}
$domain = oxyfitDomainConfig();
$requestHostRaw = strtolower(trim((string)($_SERVER['HTTP_HOST'] ?? '')));
$requestHost = preg_replace('/:\d+$/', '', $requestHostRaw);
if (!preg_match('/^[a-z0-9.-]+$/', (string)$requestHost)) $requestHost = '';
$requestScheme = (!empty($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS']) !== 'off') ? 'https' : 'http';
if (strtolower(trim((string)($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? ''))) === 'https') $requestScheme = 'https';
$legalHostValid = $requestHost !== '' && strpos($requestHostRaw, ' ') === false && strpos($requestHostRaw, '/') === false
    && strpos($requestHostRaw, ',') === false && strpos($requestHostRaw, "\n") === false && strpos($requestHostRaw, "\r") === false
    && preg_match('/^[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?(?:\.[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?)*$/', $requestHost) === 1;
$legalFail = static function (int $code): void {
    http_response_code($code);
    header('Content-Type: text/html; charset=UTF-8');
    $heading = $code === 421 ? '421 Misdirected Request' : '400 — Unrecognized host';
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><title>Unrecognized host</title></head><body style="font-family:system-ui,sans-serif;padding:2rem"><h1>' . $heading . '</h1><p>This domain is not configured for this OxyFit legal deployment.</p></body></html>';
    exit;
};
if (!$legalHostValid) $legalFail(400);
if (!in_array($requestHost, $domain['localHosts'], true)) {
    $class = function_exists('oxyfitDomainClassifyHost') ? oxyfitDomainClassifyHost($requestHost) : ['kind' => 'unknown'];
    $kind = (string)($class['kind'] ?? 'unknown');
    $method = strtoupper((string)($_SERVER['REQUEST_METHOD'] ?? 'GET'));
    $isRead = in_array($method, ['GET', 'HEAD'], true);
    $query = (string)($_SERVER['QUERY_STRING'] ?? '');
    $legalRedirect = static function (string $target) use ($query): void {
        if ($query !== '') $target .= (strpos($target, '?') === false ? '?' : '&') . $query;
        header('Location: ' . $target, true, 301);
        exit;
    };
    $pathOnly = $requestPath === '' ? '/' : $requestPath;
    $canonicalPath = $pathOnly;
    // Local dev serves this project under /legal; strip that prefix from canonical redirects.
    if ($base !== '' && ($canonicalPath === $base || strpos($canonicalPath, $base . '/') === 0)) {
        $canonicalPath = substr($canonicalPath, strlen($base));
        if ($canonicalPath === '') $canonicalPath = '/';
    }
    $legalTarget = rtrim($domain['legalUrl'], '/') . '/' . ltrim($canonicalPath, '/');
    if ($kind === 'public' || $kind === 'docs' || $kind === 'public_legacy' || $kind === 'docs_legacy') {
        $legalRedirect($legalTarget);
    }
    if ($kind !== 'legal') {
        $allowUnknown = in_array(strtolower(trim((string)(getenv('OXYFIT_ALLOW_UNKNOWN_HOSTS') ?: ''))), ['1', 'true', 'yes'], true);
        if (!$allowUnknown) $legalFail($kind === 'unknown' ? 400 : 421);
    } elseif ($requestScheme !== 'https' && $isRead) {
        $legalRedirect($legalTarget);
    }
}

$siteUrl = rtrim((string)($domain['publicUrl'] ?? 'https://www.oxyfit.org'), '/');
$contactUrl = 'https://www.oxyfit.org/contact';
$docsUrl = rtrim((string)($domain['docsUrl'] ?? 'https://docs.oxyfit.org'), '/');
$legalUrl = rtrim((string)($domain['legalUrl'] ?? 'https://legal.oxyfit.org'), '/');
$canonicalBase = $legalUrl;
$contactEmail = (string)($company['contactEmail'] ?? ($domain['enquiryEmail'] ?? 'enquiry@oxyfit.org'));
if (!filter_var($contactEmail, FILTER_VALIDATE_EMAIL)) $contactEmail = 'enquiry@oxyfit.org';
$appTitle = 'OxyFit';
$policyVersion = (string)($manifest['version'] ?? '2.1.0');
$effectiveDate = (string)($manifest['effectiveDate'] ?? '');
$lastUpdated = (string)($manifest['lastUpdated'] ?? $effectiveDate);
$reviewStatus = (string)($manifest['reviewStatus'] ?? 'Draft for legal review');

// Resolve route.
$slug = '';
$isHome = true;
$notFound = false;
if ($rest !== '' && (preg_match('/\.(md|json)$/i', $rest) || strcasecmp(basename($rest), 'manifest.php') === 0 || strpos($rest, 'content/') === 0)) {
    $notFound = true;
} elseif ($rest !== '' && preg_match('/\.(php|html?)$/i', $rest)) {
    $notFound = true;
}
if (!$notFound && $segments) {
    if (count($segments) === 1 && isset($policies[$segments[0]])) {
        $slug = $segments[0];
        $isHome = false;
    } else {
        $notFound = true;
    }
    if (!$isHome && !$notFound && substr($requestPath, -1) === '/') {
        $target = $base . '/' . $slug;
        $qs = (string)($_SERVER['QUERY_STRING'] ?? '');
        header('Location: ' . $target . ($qs !== '' ? '?' . $qs : ''), true, 301);
        exit;
    }
}

function oxyLegalE($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

function oxyLegalInline(string $text, string $base, string $siteUrl, string $docsUrl): string {
    $text = htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
    $text = preg_replace_callback('/`([^`]+)`/', static fn($m) => '<code>' . $m[1] . '</code>', $text);
    $text = preg_replace_callback('/\*\*([^*]+)\*\*/', static fn($m) => '<strong>' . $m[1] . '</strong>', $text);
    $resolve = static function (string $url) use ($base, $siteUrl, $docsUrl): string {
        $url = html_entity_decode($url, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $url = trim($url);
        if ($url === '' || strpos($url, '..') !== false) return '';
        if ($url[0] === '#') return $url;
        if (preg_match('#^(https?://|mailto:|tel:)#i', $url)) return $url;
        if (preg_match('#^javascript:#i', $url)) return '';
        if (strpos($url, '/') === 0) return $url;
        if (preg_match('/\.md$/i', $url)) $url = preg_replace('/\.md$/i', '', $url);
        if ($url === 'contact') return 'https://www.oxyfit.org/contact';
        if (isset($GLOBALS['policies'][$url])) return $base . '/' . $url;
        if (strpos($url, 'docs/') === 0) return $docsUrl . '/' . substr($url, 5);
        return $siteUrl . '/' . $url;
    };
    $text = preg_replace_callback('/\[([^\]]+)\]\(([^)\s]+)(?:\s+"[^"]*")?\)/', static function ($m) use ($resolve) {
        $u = $resolve($m[2]);
        if ($u === '') return $m[1];
        $label = preg_replace('/\*\*([^*]+)\*\*/', '<strong>$1</strong>', $m[1]);
        return '<a href="' . oxyLegalE($u) . '"' . (preg_match('#^https?://#i', $u) ? ' target="_blank" rel="noopener"' : '') . '>' . $label . '</a>';
    }, $text);
    $text = preg_replace('/\*\*([^*]+)\*\*/', '<strong>$1</strong>', $text);
    return $text;
}

function oxyLegalMarkdown(string $md, string $base, string $siteUrl, string $docsUrl): string {
    $lines = preg_split('/\r\n|\r|\n/', $md);
    $html = '';
    $para = [];
    $list = null;
    $headingIds = [];
    $flushPara = static function () use (&$para, &$html, $base, $siteUrl, $docsUrl) {
        if ($para) {
            $html .= '<p>' . oxyLegalInline(implode(' ', $para), $base, $siteUrl, $docsUrl) . "</p>\n";
            $para = [];
        }
    };
    $flushList = static function () use (&$list, &$html, $base, $siteUrl, $docsUrl) {
        if ($list) {
            $html .= '<' . $list['tag'] . ">\n";
            foreach ($list['items'] as $item) {
                $html .= '<li>' . oxyLegalInline($item, $base, $siteUrl, $docsUrl) . "</li>\n";
            }
            $html .= '</' . $list['tag'] . ">\n";
            $list = null;
        }
    };
    foreach ($lines as $line) {
        if (trim($line) === '') { $flushPara(); $flushList(); continue; }
        if (preg_match('/^(#{2,4})\s+(.+)$/', $line, $m)) {
            $flushPara(); $flushList();
            $level = strlen($m[1]);
            $raw = trim($m[2]);
            $id = strtolower(trim(preg_replace('/[^a-z0-9]+/i', '-', preg_replace('/\*\*|`/', '', $raw)), '-'));
            if ($id !== '') {
                $n = $headingIds[$id] ?? 0;
                $headingIds[$id] = $n + 1;
                if ($n > 0) $id .= '-' . $n;
                $html .= '<h' . $level . ' id="' . oxyLegalE($id) . '">' . oxyLegalInline($raw, $base, $siteUrl, $docsUrl) . '</h' . $level . ">\n";
            } else {
                $html .= '<h' . $level . '>' . oxyLegalInline($raw, $base, $siteUrl, $docsUrl) . '</h' . $level . ">\n";
            }
            continue;
        }
        if (trim($line) === '---') { $flushPara(); $flushList(); $html .= "<hr>\n"; continue; }
        if (preg_match('/^\s*[-*]\s+(.+)$/', $line, $m)) {
            $flushPara();
            if (!$list || $list['tag'] !== 'ul') { $flushList(); $list = ['tag' => 'ul', 'items' => []]; }
            $list['items'][] = $m[1];
            continue;
        }
        if (preg_match('/^\s*\d+\.\s+(.+)$/', $line, $m)) {
            $flushPara();
            if (!$list || $list['tag'] !== 'ol') { $flushList(); $list = ['tag' => 'ol', 'items' => []]; }
            $list['items'][] = $m[1];
            continue;
        }
        $para[] = trim($line);
    }
    $flushPara(); $flushList();
    return $html;
}

$policy = null;
$articleHtml = '';
if ($notFound) {
    http_response_code(404);
} elseif (!$isHome) {
    $policy = $policies[$slug];
    $file = __DIR__ . '/content/' . basename((string)($policy['file'] ?? ($slug . '.md')));
    if (!is_file($file)) {
        $notFound = true;
        http_response_code(404);
    } else {
        $md = (string)file_get_contents($file);
        $articleHtml = oxyLegalMarkdown($md, $base, $siteUrl, $docsUrl);
    }
}

$legalToc = [];
if (!$notFound && !$isHome && $articleHtml !== '') {
    if (preg_match_all('/<h([23])(?:\s+id="([^"]+)")?>([\s\S]*?)<\/h\1>/i', $articleHtml, $hm, PREG_SET_ORDER)) {
        foreach ($hm as $h) {
            $hid = trim((string)($h[2] ?? ''));
            $label = trim(strip_tags($h[3] ?? ''));
            if ($hid !== '' && $label !== '') $legalToc[] = ['id' => $hid, 'label' => $label, 'level' => (int)$h[1]];
        }
    }
}
$pageTitle = $notFound ? 'Page not found' : ($policy ? ($policy['title'] . ' — OxyFit Legal') : 'OxyFit Legal');
$description = $policy['summary'] ?? 'OxyFit legal policies, product ownership details and responsible disclosure information.';
$canonical = $canonicalBase . ($policy ? '/' . $slug : '');
$revisions = is_array($manifest['revisions'] ?? null) ? $manifest['revisions'] : [];
?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= oxyLegalE($pageTitle) ?></title>
  <meta name="description" content="<?= oxyLegalE($description) ?>">
  <meta property="og:site_name" content="OxyFit Legal">
  <meta property="og:title" content="<?= oxyLegalE($pageTitle) ?>">
  <meta property="og:description" content="<?= oxyLegalE($description) ?>">
  <meta property="og:url" content="<?= oxyLegalE($canonical) ?>">
  <meta property="og:type" content="<?= $policy ? 'article' : 'website' ?>">
  <meta name="theme-color" content="#DA092D">
  <link rel="canonical" href="<?= oxyLegalE($canonical) ?>">
  <link rel="icon" type="image/png" href="<?= oxyLegalE($base) ?>/assets/img/oxyfit-icon.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,300..600,0..1,0">
  <link rel="stylesheet" href="<?= oxyLegalE($base) ?>/assets/legal.css">
  <script>document.documentElement.classList.add('js');</script>
</head>
<body>
  <a class="skip-link" href="#legal-main">Skip to content</a>
  <header class="site-header legal-header no-print">
    <div class="container header-row legal-header-row">
      <button type="button" class="legal-menu-btn" data-legal-menu aria-controls="legal-sidebar" aria-expanded="false" aria-label="Open legal navigation"><span class="material-symbols-outlined">menu</span></button>
      <a class="brand legal-brand" href="<?= oxyLegalE($base) ?>/">
        <img src="<?= oxyLegalE($base) ?>/assets/img/oxyfit-logo.png" alt="OxyFit" class="brand-logo legal-logo">
        <span class="legal-brand-text">Legal</span>
      </a>
      <nav class="main-nav legal-main-nav" aria-label="Main">
        <ul class="nav-list" role="list">
          <li class="nav-item"><a class="nav-trigger" href="<?= oxyLegalE($contactUrl) ?>">Contact</a></li>
          <li class="nav-item"><a class="nav-trigger" href="<?= oxyLegalE($siteUrl) ?>/about">About</a></li>
          <li class="nav-item"><a class="nav-trigger" href="<?= oxyLegalE($siteUrl) ?>/bugs">Bug Tracker</a></li>
        </ul>
      </nav>
      <div class="header-actions legal-header-actions">
        <span class="legal-version-badge" title="Current policy set version">Policy v<?= oxyLegalE($policyVersion) ?></span>
        <a class="btn btn-demo btn-sm legal-demo-btn" href="<?= oxyLegalE($contactUrl) ?>">Contact Us</a>
      </div>
    </div>
  </header>

  <div class="legal-shell legal-container">
    <div class="legal-scrim" data-legal-scrim></div>
    <aside class="legal-sidebar no-print" id="legal-sidebar" aria-label="Legal policies">
      <p class="legal-sidebar-title">Policies</p>
      <nav>
        <ul role="list">
<?php foreach ($policies as $pSlug => $p): ?>
          <li><a href="<?= oxyLegalE($base) ?>/<?= oxyLegalE($pSlug) ?>"<?= $slug === $pSlug ? ' class="is-active" aria-current="page"' : '' ?>><span class="material-symbols-outlined"><?= oxyLegalE($p['icon'] ?? 'description') ?></span><span><?= oxyLegalE($p['nav'] ?? $p['title']) ?></span></a></li>
<?php endforeach; ?>
        </ul>
      </nav>
      <div class="legal-sidebar-foot">
        <a href="mailto:<?= oxyLegalE($contactEmail) ?>"><span class="material-symbols-outlined">mail</span><?= oxyLegalE($contactEmail) ?></a>
        <a href="<?= oxyLegalE($docsUrl) ?>"><span class="material-symbols-outlined">menu_book</span>Documentation</a>
        <a href="<?= oxyLegalE($contactUrl) ?>"><span class="material-symbols-outlined">support_agent</span>Contact &amp; support</a>
      </div>
    </aside>

    <main class="legal-main" id="legal-main">
<?php if ($notFound): ?>
      <div class="legal-notfound">
        <span class="material-symbols-outlined">search_off</span>
        <h1>Page not found</h1>
        <p>We couldn't find that legal page. Choose a policy from the navigation or start from the <a href="<?= oxyLegalE($base) ?>/">legal home</a>.</p>
        <a class="legal-btn" href="<?= oxyLegalE($base) ?>/">Back to legal home</a>
      </div>
<?php elseif ($isHome): ?>
      <div class="legal-hero">
        <span class="legal-eyebrow"><span class="material-symbols-outlined">balance</span> OxyFit Legal</span>
        <h1>Policies, terms and legal information</h1>
        <p>This site brings together OxyFit's product policies, subscription terms and security information for subscribing businesses, members and website visitors.</p>
        <div class="legal-meta-row">
          <span class="legal-chip">Version <?= oxyLegalE($policyVersion) ?></span>
          <span class="legal-chip">Last updated <?= oxyLegalE($lastUpdated) ?></span>
          <span class="legal-chip">Effective <?= oxyLegalE($effectiveDate) ?></span>
        </div>
      </div>

      <div class="legal-review-banner" role="note">
        <span class="material-symbols-outlined">gavel</span>
        <div>
          <strong>Publication status: <?= oxyLegalE($reviewStatus) ?></strong>
          <p>These OxyFit-specific policies are prepared for legal review and must be reviewed and approved by qualified counsel before final publication. They describe current product design and do not claim certifications or compliance that have not been independently verified.</p>
        </div>
      </div>

      <div class="legal-policy-grid">
<?php foreach ($policies as $pSlug => $p): ?>
        <article class="legal-policy-card">
          <span class="legal-card-ico"><span class="material-symbols-outlined"><?= oxyLegalE($p['icon'] ?? 'description') ?></span></span>
          <h2><a href="<?= oxyLegalE($base) ?>/<?= oxyLegalE($pSlug) ?>"><?= oxyLegalE($p['title']) ?></a></h2>
          <p><?= oxyLegalE($p['summary'] ?? '') ?></p>
          <a class="legal-text-link" href="<?= oxyLegalE($base) ?>/<?= oxyLegalE($pSlug) ?>">Read policy <span class="material-symbols-outlined">arrow_forward</span></a>
        </article>
<?php endforeach; ?>
      </div>

      <section class="legal-revisions" id="revisions" aria-labelledby="revisions-title">
        <h2 id="revisions-title">Policy revision history</h2>
        <div class="legal-table-wrap" role="region" aria-label="Revision history" tabindex="0">
          <table>
            <thead><tr><th scope="col">Version</th><th scope="col">Date</th><th scope="col">Status</th><th scope="col">Summary</th></tr></thead>
            <tbody>
<?php foreach ($revisions as $rev): if (!is_array($rev)) continue; ?>
              <tr><td><strong>v<?= oxyLegalE($rev['version'] ?? '') ?></strong></td><td><?= oxyLegalE($rev['date'] ?? '') ?></td><td><?= oxyLegalE($rev['status'] ?? '') ?></td><td><?= oxyLegalE($rev['summary'] ?? '') ?></td></tr>
<?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </section>

<?php elseif ($policy): ?>
      <nav class="legal-breadcrumbs no-print" aria-label="Breadcrumb">
        <a href="<?= oxyLegalE($base) ?>/">Legal</a><span class="material-symbols-outlined">chevron_right</span><span aria-current="page"><?= oxyLegalE($policy['title']) ?></span>
      </nav>
      <article class="legal-article">
        <header class="legal-article-head">
          <span class="legal-eyebrow"><span class="material-symbols-outlined"><?= oxyLegalE($policy['icon'] ?? 'description') ?></span> OxyFit policy</span>
          <h1><?= oxyLegalE($policy['title']) ?></h1>
          <p><?= oxyLegalE($policy['summary'] ?? '') ?></p>
          <dl class="legal-doc-meta">
            <div><dt>Version</dt><dd><?= oxyLegalE($policyVersion) ?></dd></div>
            <div><dt>Effective date</dt><dd><?= oxyLegalE($effectiveDate) ?></dd></div>
            <div><dt>Last updated</dt><dd><?= oxyLegalE($lastUpdated) ?></dd></div>
            <div><dt>Status</dt><dd><?= oxyLegalE($reviewStatus) ?></dd></div>
          </dl>
          <div class="legal-article-actions no-print">
            <button type="button" class="legal-btn legal-btn-ghost" data-legal-print><span class="material-symbols-outlined">print</span> Print or save as PDF</button>
            <a class="legal-text-link" href="<?= oxyLegalE($contactUrl) ?>">Contact OxyFit</a>
          </div>
        </header>
        <div class="legal-review-banner legal-review-banner-compact" role="note">
          <span class="material-symbols-outlined">info</span>
          <div><strong>Requires legal review before publication.</strong><p>This policy is an OxyFit-specific draft describing current product practices. It should be reviewed and approved by qualified counsel before it is relied on as a final published policy.</p></div>
        </div>
        <div class="legal-article-layout<?= $legalToc ? ' has-toc' : '' ?>">
          <div class="legal-prose"><?= $articleHtml ?></div>
<?php if ($legalToc): ?>
          <aside class="legal-toc no-print" aria-label="On this page">
            <p class="legal-toc-title">On this page</p>
            <ul role="list">
<?php foreach ($legalToc as $tocItem): ?>
              <li class="legal-toc-level-<?= (int)$tocItem['level'] ?>"><a href="#<?= oxyLegalE($tocItem['id']) ?>"><?= oxyLegalE($tocItem['label']) ?></a></li>
<?php endforeach; ?>
            </ul>
          </aside>
<?php endif; ?>
        </div>
        <footer class="legal-article-foot">
          <p>Questions about this policy? Visit <a href="<?= oxyLegalE($contactUrl) ?>">Contact &amp; Legal Enquiries</a>.</p>
          <div class="legal-pager no-print">
<?php
$slugs = array_keys($policies);
$idx = array_search($slug, $slugs, true);
$prev = ($idx !== false && $idx > 0) ? $slugs[$idx - 1] : null;
$next = ($idx !== false && isset($slugs[$idx + 1])) ? $slugs[$idx + 1] : null;
?>
<?php if ($prev && isset($policies[$prev])): ?><a class="legal-pager-link" href="<?= oxyLegalE($base) ?>/<?= oxyLegalE($prev) ?>"><small><span class="material-symbols-outlined">arrow_back</span> Previous</small><strong><?= oxyLegalE($policies[$prev]['title']) ?></strong></a><?php else: ?><span></span><?php endif; ?>
<?php if ($next && isset($policies[$next])): ?><a class="legal-pager-link legal-pager-next" href="<?= oxyLegalE($base) ?>/<?= oxyLegalE($next) ?>"><small>Next <span class="material-symbols-outlined">arrow_forward</span></small><strong><?= oxyLegalE($policies[$next]['title']) ?></strong></a><?php endif; ?>
          </div>
        </footer>
      </article>
<?php endif; ?>
    </main>
  </div>

  <footer class="site-footer legal-footer no-print">
    <div class="container footer-grid">
      <div class="footer-brand">
        <img src="<?= oxyLegalE($base) ?>/assets/img/oxyfit-logo.png" alt="OxyFit" class="footer-logo">
        <p>Membership management software for gyms, studios and sports academies.</p>
        <a href="mailto:<?= oxyLegalE($contactEmail) ?>" class="footer-contact"><span class="material-symbols-outlined">mail</span><?= oxyLegalE($contactEmail) ?></a>
      </div>
      <div class="footer-col">
        <h4>Product</h4>
        <ul role="list">
          <li><a href="<?= oxyLegalE($siteUrl) ?>">Home</a></li>
          <li><a href="<?= oxyLegalE($siteUrl) ?>/product">Product overview</a></li>
          <li><a href="<?= oxyLegalE($siteUrl) ?>/features">Features</a></li>
          <li><a href="<?= oxyLegalE($siteUrl) ?>/services">Services</a></li>
          <li><a href="<?= oxyLegalE($siteUrl) ?>/pricing">Pricing</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4>Explore</h4>
        <ul role="list">
          <li><a href="<?= oxyLegalE($siteUrl) ?>/about">About</a></li>
          <li><a href="<?= oxyLegalE($siteUrl) ?>/faq">FAQ</a></li>
          <li><a href="<?= oxyLegalE($contactUrl) ?>">Contact</a></li>
          <li><a href="<?= oxyLegalE($siteUrl) ?>/bugs">Bug Tracker</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4>Resources</h4>
        <ul role="list">
          <li><a href="<?= oxyLegalE($docsUrl) ?>">Documentation</a></li>
          <li><a href="<?= oxyLegalE($docsUrl) ?>/release-compatibility">Compatibility matrix</a></li>
          <li><a href="<?= oxyLegalE($siteUrl) ?>/branding">Brand kit</a></li>
          <li><a href="<?= oxyLegalE($base) ?>/#revisions">Policy revision history</a></li>
          <li><a href="<?= oxyLegalE($siteUrl) ?>/pricing#calculator">Branch calculator</a></li>
          <li><a href="<?= oxyLegalE($siteUrl) ?>/pricing#faq">Pricing FAQ</a></li>
          <li><a href="<?= oxyLegalE((string)($domain['demoUrl'] ?? 'https://demo.oxyfit.app')) ?>" target="_blank" rel="noopener">Live Demo</a></li>
        </ul>
      </div>
    </div>
    <div class="container footer-bottom">
      <div class="footer-legal">
        <p>© 2026 CONZEX. All rights reserved. Use of this site signifies your acceptance of CONZEX's terms and privacy practices. CONZEX is a brand of CONZEX GLOBAL PRIVATE LIMITED. All other trademarks remain the property of their respective owners.</p>
        <p class="footer-cin">CIN: U62090PN2024PTC233073</p>
      </div>
      <nav class="footer-legal-links" aria-label="Legal">
        <a href="<?= oxyLegalE($legalUrl) ?>/terms">Terms</a>
        <a href="<?= oxyLegalE($legalUrl) ?>/privacy">Privacy</a>
        <a href="<?= oxyLegalE($legalUrl) ?>/cookies">Cookies</a>
      </nav>
    </div>
  </footer>
  <script src="<?= oxyLegalE($base) ?>/assets/legal.js" defer></script>
</body>
</html>
