<?php
if (!isset($pageTitle)) $pageTitle = "Fakrbot";
if (!isset($active)) $active = "";
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?= htmlspecialchars($pageTitle) ?></title>
  <link rel="stylesheet" href="/seniorweb/assets/css/style.css">
</head>
<body>

<header class="topbar">
  <div class="container topbar__inner">
  <a class="brand" href="/seniorweb/">
  <img src="/seniorweb/assets/image/logo.png" class="logo-img" alt="Fakrbot Logo">
  <div class="brand-text">
    <span class="brand-main">FAKRBOT</span>
    <span class="brand-sub">MIND TOGETHER</span>
  </div>
</a>
    <button class="navToggle" aria-label="Open menu" aria-expanded="false">
      <span></span><span></span><span></span>
    </button>

<nav class="nav">
  <a href="/seniorweb/index.php#top">Home</a>
  <a href="/seniorweb/index.php#objectives">Objectives</a>
  <a href="/seniorweb/index.php#team">Team</a>
  <a href="/seniorweb/index.php#abstract">Abstract</a>
  <a href="/seniorweb/index.php#technologies">Technologies</a>
  <a href="/seniorweb/index.php#system">Result</a>
  <a href="/seniorweb/index.php#demo-english">Demo</a>
</nav>

  </div>
</header>

<main class="container page">