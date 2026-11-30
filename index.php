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
    <link href="./css/bootstrap.min.css" rel="stylesheet" />
    <link href="./style.css" rel="stylesheet" />
  </head>
  <body class="text-center">
    <form class="form-address">
      <img class="mb-4" src="./grinpp.png" alt="Grin++" width="120" />
      <label for="address" class="sr-only"><?= $t('address') ?></label>
      <input
        type="text"
        id="address"
        class="form-control mx-auto"
        placeholder="<?= $t('placeholder') ?>"
        required
        autofocus
      />
      <button
        id="check"
        class="btn btn-light btn-block mx-auto"
        type="button"
        style="display: block"
      >
        <?= $t('check') ?>
      </button>
      <div
        id="spinner"
        class="spinner-border text-light"
        role="status"
        style="display: none"
      >
        <span class="sr-only"><?= $t('loading') ?></span>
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
          class="close"
          onclick="$('#fail').hide()"
          aria-label="<?= $t('close') ?>"
        >
          <span aria-hidden="true">&times;</span>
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
          class="close"
          onclick="$('#success').hide()"
          aria-label="<?= $t('close') ?>"
        >
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
    </form>
    <script src="./js/jquery-3.6.0.min.js"></script>
    <script src="./js/bootstrap.bundle.min.js"></script>
    <script src="./js/checker.js"></script>
    <script>
      $(document).ready(function () {
        $("#check").click(function () {
          $("#fail, #success").hide();
          $("#address").prop("disabled", true);
          $("#check").hide();
          $("#spinner").show();

          check(
            $("#address").val().trim(),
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
