<?php
$localeFiles = [];
foreach (glob(__DIR__ . '/locales/*.json') as $file) {
    $localeFiles[basename($file, '.json')] = $file;
}

$lang = $_GET['lang'] ?? null;
if (!in_array($lang, array_keys($localeFiles), true)) {
    $lang = 'en';
    $highestQuality = 0;
    foreach (explode(',', $_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? '') as $range) {
        if (!preg_match('/^\s*([a-z]{2})(?:-[a-z0-9]{1,8})*\s*(?:;\s*q=(0(?:\.[0-9]{0,3})?|1(?:\.0{0,3})?))?\s*$/i', $range, $match)) {
            continue;
        }
        $candidate = strtolower($match[1]);
        if (!isset($localeFiles[$candidate])) {
            continue;
        }
        $quality = isset($match[2]) ? (float) $match[2] : 1;
        if ($quality > $highestQuality) {
            $lang = $candidate;
            $highestQuality = $quality;
        }
    }
}

header('Content-Language: ' . $lang);
header('Vary: Accept-Language');
$messages = json_decode(file_get_contents($localeFiles[$lang]), true, 512, JSON_THROW_ON_ERROR);
$t = static fn(string $key): string => htmlspecialchars($messages[$key], ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>"<?= $lang === 'ar' ? ' dir="rtl"' : '' ?>>
  <head>
    <meta charset="utf-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1, shrink-to-fit=no"
    />
    <meta
      name="description"
      content="<?= $t('description') ?>"
    />
    <title><?= $t('title') ?></title>
    <link href="./css/easygrin-theme.css" rel="stylesheet" />
    <link href="./style.css?v=2" rel="stylesheet" />
  </head>
  <body class="bg-light">
    <header class="sticky-top bg-secondary text-white">
      <nav class="container d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
        <a href="https://easygrin.org/" class="d-inline-flex align-items-center gap-2 fs-4 fw-bold text-primary text-decoration-none">
          <img src="./easygrin.png" class="brand-logo" alt="" />
          <?= $lang === 'zh' ? '轻松古灵' : 'Easygrin' ?>
        </a>
        <div class="nav gap-3">
          <a class="nav-link p-0" href="https://wallet.easygrin.org/"><?= $lang === 'zh' ? '钱包' : 'Wallet' ?></a>
          <a class="nav-link p-0" href="https://pool.easygrin.org/"><?= $lang === 'zh' ? '矿池' : 'Pool' ?></a>
          <a class="nav-link p-0" href="https://solo.easygrin.org/">Solo</a>
        </div>
      </nav>
    </header>
    <main class="container py-5">
      <form class="form-address border bg-white mx-auto p-4 text-center">
        <h1 class="h4 mb-4"><?= $t('title') ?></h1>
        <label for="address" class="visually-hidden"><?= $t('address') ?></label>
        <input
          type="text"
          id="address"
          class="form-control mx-auto"
          placeholder="<?= $t('placeholder') ?>"
          required
          autocomplete="off"
          aria-controls="address-history"
          autofocus
        />
        <div id="address-history" class="list-group mb-3 text-start" dir="ltr" hidden></div>
        <button
          id="check"
          class="btn btn-primary w-100"
          type="submit"
          style="display: block"
        >
          <?= $t('check') ?>
        </button>
        <div
          id="spinner"
          class="spinner-border text-primary"
          role="status"
          style="display: none"
        >
          <span class="visually-hidden"><?= $t('loading') ?></span>
        </div>
        <div
          id="fail"
          class="alert alert-danger alert-dismissible"
          style="display: none"
          role="alert"
        >
          <?= $t('fail') ?>
          <button
            type="button"
            class="btn-close"
            onclick="$('#fail').hide()"
            aria-label="<?= $t('close') ?>"
          >
          </button>
        </div>
        <div
          id="success"
          class="alert alert-success alert-dismissible"
          style="display: none"
          role="alert"
        >
          <?= $t('success') ?>
          <button
            type="button"
            class="btn-close"
            onclick="$('#success').hide()"
            aria-label="<?= $t('close') ?>"
          >
          </button>
        </div>
      </form>
    </main>
    <script src="./js/jquery-3.6.0.min.js"></script>
    <script src="./js/checker.js"></script>
    <script src="./js/address-history.js"></script>
    <script>
      $(document).ready(function () {
        $("#address").closest("form").on("submit", function (event) {
          event.preventDefault();
          if ($("#address").prop("disabled")) return;

          const address = $("#address").val().trim();
          rememberAddress(address);
          $("#fail, #success").hide();
          $("#address").prop("disabled", true);
          $("#check").hide();
          $("#spinner").show();

          check(
            address,
            function () {
              $("#success").show();
            },
            function () {
              $("#fail").show();
            },
            function () {
              $("#spinner").hide();
              $("#check").show();
              $("#address").prop("disabled", false);
            }
          );
        });
      });
    </script>
  </body>
</html>
