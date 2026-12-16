<?php
/*
 * Template Name: Kodus for Open Source
 * Template Post Type: page
 */
$oss_suggestions = [
    [
        'repo' => 'waterworkshq/orcy', 'pr' => 575,
        'title' => 'Unsaved edits lost on refresh',
        'recommendation' => 'Compare incoming settings by value for each Habitat ID before replacing the draft.',
        'fix' => 'Structural comparison preserved a draft interval of 12 instead of resetting it to 5. A regression test covers the case.',
        'review' => '4793084166', 'correction' => '4793101169',
    ],
    [
        'repo' => 'usherlabs/exchange-broker', 'pr' => 152,
        'title' => 'Tampered export passed integrity check',
        'recommendation' => 'Rehash an existing export and compare it with its receipt before allowing replay.',
        'fix' => 'Existing exports are rehashed; mismatched bytes now fail closed. A regression test covers tampering.',
        'review' => '3840398395', 'correction' => '3934924365',
    ],
    [
        'repo' => 'Silo-Server/silo-server', 'pr' => 5886,
        'title' => 'Schema upgrade could delete token',
        'recommendation' => 'Track whether the original schema exists, including an empty schema, before accepting an admin write.',
        'fix' => 'Admin writes compare empty schemas and reject a conflicting upgrade with 409. A regression test covers token preservation.',
        'review' => '4813263277', 'correction' => '4813298531',
    ],
    [
        'repo' => 'waterworkshq/orcy', 'pr' => 587,
        'title' => 'Passing build, missing API module',
        'recommendation' => 'Check transitive outputs before reusing an API build.',
        'fix' => 'Readiness now checks emitted JavaScript and declarations for production TypeScript sources, triggering a rebuild when a module is missing.',
        'review' => '4794034219', 'correction' => '4794072836',
    ],
    [
        'repo' => 'usherlabs/exchange-broker', 'pr' => 158,
        'title' => 'Query could exhaust memory',
        'recommendation' => 'Limit the archive query to 1,001 rows before materializing results.',
        'fix' => 'The query now uses MAX_STRATEGY_ROWS + 1, bounding memory while still detecting excess rows.',
        'review' => '3892150038', 'correction' => '3892169259',
    ],
    [
        'repo' => 'threadalus/Auger-Tizen', 'pr' => 1093,
        'title' => 'Smoke test missed issue creation',
        'recommendation' => 'Send a valid synthetic report, confirm GitHub issue creation, then close the test issue.',
        'fix' => 'The smoke test now includes a valid report and verifies that it creates a GitHub issue.',
        'review' => '4808281774', 'correction' => '4808433055',
    ],
    [
        'repo' => 'Silo-Server/silo-server', 'pr' => 5867,
        'title' => 'Video linked to wrong episode',
        'recommendation' => 'Keep listed same-day episodes available when provider preference would discard them.',
        'fix' => 'The provider filter now retains listed rows when the preferred rows are all unlisted. A regression test covers both providers.',
        'review' => '4812764938', 'correction' => '4812776478',
    ],
    [
        'repo' => 'waterworkshq/orcy', 'pr' => 573,
        'title' => 'Malformed session crashed CLI',
        'recommendation' => 'Treat a non-array sessions payload as an empty list before startup reconciliation.',
        'fix' => 'Both recovery paths now use an empty list and retain a valid quota. A CLI regression test covers startup.',
        'review' => '4792827162', 'correction' => '4792860551',
    ],
    [
        'repo' => 'threadalus/Auger-Tizen', 'pr' => 1092,
        'title' => 'HDR10 regression passed tests',
        'recommendation' => 'Require HDR details and hdr10: true in both HDR-enabled test cases.',
        'fix' => 'Both 1080p and 2160p cases now assert HDR details and HDR10 before checking unsupported formats.',
        'review' => '4808295166', 'correction' => '4808408094',
    ],
    [
        'repo' => 'waterworkshq/orcy', 'pr' => 583,
        'title' => 'Closed modal captured Escape',
        'recommendation' => 'Remove the overlay keyboard listener and stack entry synchronously when it closes.',
        'fix' => 'The keyboard listener, stack registration, and focus cleanup now run in React.useLayoutEffect.',
        'review' => '4793646459', 'correction' => '4793660089',
    ],
];
get_header('kodus');
?>
<main class="oss-page">
  <section class="oss-hero">
    <div class="container">
      <h1 class="hero__title">AI code review for <span class="highlight">open source</span></h1>
      <a class="btn btn--primary" href="https://app.kodus.io/sign-up">Add Kody to your repo</a>
    </div>
  </section>

  <section class="oss-gallery" aria-label="Kody suggestions in public pull requests">
    <div class="container">
      <?php foreach ($oss_suggestions as $index => $suggestion) : ?>
        <?php $pr_url = 'https://github.com/' . $suggestion['repo'] . '/pull/' . $suggestion['pr']; ?>
        <details class="oss-suggestion"<?php echo $index === 0 ? ' open' : ''; ?>>
          <summary>
            <span class="oss-suggestion__title"><?php echo esc_html($suggestion['title']); ?></span>
            <span class="oss-suggestion__source"><?php echo esc_html($suggestion['repo'] . ' · PR #' . $suggestion['pr']); ?></span>
          </summary>
          <div class="oss-suggestion__body">
            <div class="oss-suggestion__point">
              <h2>Kody recommended</h2>
              <p><?php echo esc_html($suggestion['recommendation']); ?></p>
              <a href="<?php echo esc_url($pr_url . '#discussion_r' . $suggestion['review']); ?>" target="_blank" rel="noopener noreferrer">Read Kody's review</a>
            </div>
            <div class="oss-suggestion__point">
              <h2>Contributor correction</h2>
              <p><?php echo esc_html($suggestion['fix']); ?></p>
              <a href="<?php echo esc_url($pr_url . '#discussion_r' . $suggestion['correction']); ?>" target="_blank" rel="noopener noreferrer">Read the correction</a>
            </div>
          </div>
        </details>
      <?php endforeach; ?>
    </div>
  </section>
</main>
<?php get_footer('kodus'); ?>
