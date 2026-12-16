<?php
/*
 * Template Name: Kodus for Open Source
 * Template Post Type: page
 */
$oss_projects = [
    [
        'repo' => 'Silo-Server/silo-server',
        'avatar' => 'oss-avatar-silo-server.webp',
        'bugs' => [
            ['pr' => 5886, 'title' => 'An empty schema could delete a saved token', 'review' => '4813263277', 'correction' => '4813298531'],
            ['pr' => 5867, 'title' => 'A video could link to the wrong episode', 'review' => '4812764938', 'correction' => '4812776478'],
        ],
    ],
    [
        'repo' => 'usherlabs/exchange-broker',
        'avatar' => 'oss-avatar-usherlabs.webp',
        'bugs' => [
            ['pr' => 152, 'title' => 'A tampered export could pass the integrity check', 'review' => '3840398395', 'correction' => '3934924365'],
            ['pr' => 158, 'title' => 'An unbounded query could consume excessive memory', 'review' => '3892150038', 'correction' => '3892169259'],
        ],
    ],
    [
        'repo' => 'waterworkshq/orcy',
        'avatar' => 'oss-avatar-waterworkshq.webp',
        'bugs' => [
            ['pr' => 587, 'title' => 'A passing build could leave the API unable to start', 'review' => '4794034219', 'correction' => '4794072836'],
            ['pr' => 575, 'title' => 'A refresh could discard unsaved settings', 'review' => '4793084166', 'correction' => '4793101169'],
            ['pr' => 573, 'title' => 'A malformed session could crash CLI startup', 'review' => '4792827162', 'correction' => '4792860551'],
            ['pr' => 583, 'title' => 'A closed modal could still capture Escape', 'review' => '4793646459', 'correction' => '4793660089'],
        ],
    ],
    [
        'repo' => 'threadalus/Auger-Tizen',
        'avatar' => 'oss-avatar-threadalus.webp',
        'bugs' => [
            ['pr' => 1093, 'title' => 'A smoke test could miss broken issue creation', 'review' => '4808281774', 'correction' => '4808433055'],
            ['pr' => 1092, 'title' => 'An HDR10 regression could pass the tests', 'review' => '4808295166', 'correction' => '4808408094'],
        ],
    ],
];
get_header('kodus');
?>
<main class="oss-page">
  <section class="oss-hero">
    <div class="container">
      <h1 class="hero__title">AI code review for <span class="highlight">open source</span></h1>
      <p class="hero__subtitle">Real bugs Kody found in public pull requests, with the fixes beside them.</p>
      <a class="btn btn--primary" href="https://app.kodus.io/sign-up">Add Kody to your repo</a>
    </div>
  </section>

  <section class="oss-projects-section" aria-label="Public open source reviews">
    <div class="container oss-projects">
      <?php foreach ($oss_projects as $project) : ?>
        <?php $repo_url = 'https://github.com/' . $project['repo']; ?>
        <article class="oss-project">
          <h2 class="oss-project__head">
            <a href="<?php echo esc_url($repo_url); ?>" target="_blank" rel="noopener noreferrer">
              <img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/img/' . $project['avatar']); ?>" alt="" width="48" height="48">
              <span><?php echo esc_html($project['repo']); ?></span>
            </a>
          </h2>
          <ul class="oss-project__bugs">
            <?php foreach ($project['bugs'] as $bug) : ?>
              <?php $pr_url = $repo_url . '/pull/' . $bug['pr']; ?>
              <li class="oss-bug">
                <p class="oss-bug__pr">PR #<?php echo esc_html((string) $bug['pr']); ?></p>
                <h3><?php echo esc_html($bug['title']); ?></h3>
                <div class="oss-bug__links">
                  <a href="<?php echo esc_url($pr_url . '#discussion_r' . $bug['review']); ?>" target="_blank" rel="noopener noreferrer" aria-label="Kody review on <?php echo esc_attr($project['repo'] . ' PR ' . $bug['pr']); ?>">Kody's review</a>
                  <a href="<?php echo esc_url($pr_url . '#discussion_r' . $bug['correction']); ?>" target="_blank" rel="noopener noreferrer" aria-label="Correction on <?php echo esc_attr($project['repo'] . ' PR ' . $bug['pr']); ?>">Correction</a>
                </div>
              </li>
            <?php endforeach; ?>
          </ul>
        </article>
      <?php endforeach; ?>
    </div>
  </section>
</main>
<?php get_footer('kodus'); ?>
