<?php
/*
 * Template Name: Kodus for Open Source
 * Template Post Type: page
 */
get_header('kodus');
?>
<main class="oss-page">
  <section class="hero oss-intro">
    <div class="container hero__container">
      <img class="oss-intro__art" src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/img/kody-review.webp'); ?>" alt="" width="2658" height="2070">
      <h1 class="hero__title">AI code review for <span class="highlight">open source</span></h1>
      <p class="hero__subtitle">Kody found these bugs in public pull requests. Contributors posted fixes in the same threads.</p>
      <a class="btn btn--primary oss-intro__cta" href="https://app.kodus.io/sign-up">Add Kody to your repo</a>
    </div>
  </section>

  <section class="oss-reviews" aria-label="Public pull request reviews">
    <div class="container">
      <article class="oss-review">
        <p class="oss-review__repo">Silo-Server/silo-server <span>PR #5886</span></p>
        <h2>A plugin upgrade could delete a saved credential.</h2>
        <div class="oss-review__links"><a aria-label="Kody review on Silo Server PR 5886" href="https://github.com/Silo-Server/silo-server/pull/5886#discussion_r4813263277" target="_blank" rel="noopener noreferrer">Review</a><a aria-label="Contributor correction on Silo Server PR 5886" href="https://github.com/Silo-Server/silo-server/pull/5886#discussion_r4813298531" target="_blank" rel="noopener noreferrer">Correction</a></div>
      </article>
      <article class="oss-review">
        <p class="oss-review__repo">usherlabs/exchange-broker <span>PR #152</span></p>
        <h2>A tampered export could pass the integrity check.</h2>
        <div class="oss-review__links"><a aria-label="Kody review on exchange-broker PR 152" href="https://github.com/usherlabs/exchange-broker/pull/152#discussion_r3840398395" target="_blank" rel="noopener noreferrer">Review</a><a aria-label="Contributor correction on exchange-broker PR 152" href="https://github.com/usherlabs/exchange-broker/pull/152#discussion_r3934924365" target="_blank" rel="noopener noreferrer">Correction</a></div>
      </article>
      <article class="oss-review">
        <p class="oss-review__repo">waterworkshq/orcy <span>PR #587</span></p>
        <h2>The API could fail at startup after a passing build.</h2>
        <div class="oss-review__links"><a aria-label="Kody review on Orcy PR 587" href="https://github.com/waterworkshq/orcy/pull/587#discussion_r4794034219" target="_blank" rel="noopener noreferrer">Review</a><a aria-label="Contributor correction on Orcy PR 587" href="https://github.com/waterworkshq/orcy/pull/587#discussion_r4794072836" target="_blank" rel="noopener noreferrer">Correction</a></div>
      </article>
      <article class="oss-review">
        <p class="oss-review__repo">Artic0din/Auger-Tizen <span>PR #1093</span></p>
        <h2>Broken GitHub issue creation could pass a deployment smoke test.</h2>
        <div class="oss-review__links"><a aria-label="Kody review on Auger-Tizen PR 1093" href="https://github.com/Artic0din/Auger-Tizen/pull/1093#discussion_r4808281774" target="_blank" rel="noopener noreferrer">Review</a><a aria-label="Contributor correction on Auger-Tizen PR 1093" href="https://github.com/Artic0din/Auger-Tizen/pull/1093#discussion_r4808433055" target="_blank" rel="noopener noreferrer">Correction</a></div>
      </article>
    </div>
  </section>
</main>
<?php get_footer('kodus'); ?>
