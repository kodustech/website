<?php
/*
 * Template Name: Kodus for Open Source
 * Template Post Type: page
 */
$oss_suggestions = [
    [
        'repo' => 'waterworkshq/orcy', 'pr' => 575,
        'review' => '4793084166', 'correction' => '4793101169',
    ],
    [
        'repo' => 'usherlabs/exchange-broker', 'pr' => 152,
        'title' => 'A changed export could pass its integrity check',
        'reviewer_avatar' => 'https://avatars.githubusercontent.com/in/413034?v=4',
        'contributor' => 'csmithington', 'contributor_avatar' => 'https://avatars.githubusercontent.com/u/269848135?v=4',
        'problem_before' => 'An existing export kept a valid-looking receipt, so changed bytes could ',
        'problem_highlight' => 'reach replay', 'problem_after' => '.',
        'suggestion' => 'Rehash the export and compare it with the receipt before accepting it.',
        'fix_before' => 'Exports are now rehashed. Mismatched bytes ',
        'fix_highlight' => 'fail closed', 'fix_after' => ', with a regression test for tampering.',
        'review' => '3840398395', 'correction' => '3934924365',
    ],
    [
        'repo' => 'Silo-Server/silo-server', 'pr' => 5886,
        'title' => 'A schema upgrade could delete a token',
        'reviewer_avatar' => 'https://avatars.githubusercontent.com/u/287058192?v=4',
        'contributor' => 'Quick104', 'contributor_avatar' => 'https://avatars.githubusercontent.com/u/31828688?v=4',
        'problem_before' => 'An empty schema let an upgrade mark a stored key as secret. The next admin write could ',
        'problem_highlight' => 'delete the token', 'problem_after' => '.',
        'suggestion' => 'Track schema presence separately and compare even when the schema is empty.',
        'fix_before' => 'Admin writes now compare empty schemas and ',
        'fix_highlight' => 'reject the conflict with 409', 'fix_after' => '. The regression test keeps the token.',
        'review' => '4813263277', 'correction' => '4813298531',
    ],
    [
        'repo' => 'waterworkshq/orcy', 'pr' => 587,
        'title' => 'The build passed, but the API could not start',
        'reviewer_avatar' => 'https://avatars.githubusercontent.com/in/413034?v=4',
        'contributor' => 'vikasagarwal101', 'contributor_avatar' => 'https://avatars.githubusercontent.com/u/143946949?v=4',
        'problem_before' => 'A reused build missed a transitive module. The API then ',
        'problem_highlight' => 'failed at startup', 'problem_after' => ' with ERR_MODULE_NOT_FOUND.',
        'suggestion' => 'Check transitive outputs before reusing the build.',
        'fix_before' => 'Readiness now checks emitted files. A missing module ',
        'fix_highlight' => 'triggers a rebuild', 'fix_after' => ', as the regression test confirms.',
        'review' => '4794034219', 'correction' => '4794072836',
    ],
    [
        'repo' => 'usherlabs/exchange-broker', 'pr' => 158,
        'title' => 'A row check could exhaust memory',
        'reviewer_avatar' => 'https://avatars.githubusercontent.com/in/413034?v=4',
        'contributor' => 'csmithington', 'contributor_avatar' => 'https://avatars.githubusercontent.com/u/269848135?v=4',
        'problem_before' => 'The check rejected over 1,000 rows only after an unlimited query had ',
        'problem_highlight' => 'loaded them into memory', 'problem_after' => '.',
        'suggestion' => 'Limit the query to 1,001 rows before materializing results.',
        'fix_before' => 'The query now uses MAX_STRATEGY_ROWS + 1, so materialization is ',
        'fix_highlight' => 'bounded at 1,001 rows', 'fix_after' => '.',
        'review' => '3892150038', 'correction' => '3892169259',
    ],
    [
        'repo' => 'threadalus/Auger-Tizen', 'pr' => 1093,
        'title' => 'The smoke test missed issue creation',
        'reviewer_avatar' => 'https://avatars.githubusercontent.com/in/5688056?v=4',
        'contributor' => 'threadalus', 'contributor_avatar' => 'https://avatars.githubusercontent.com/u/9603319?v=4',
        'problem_before' => 'A malformed request returned 400 before GitHub, so a revoked token could still ',
        'problem_highlight' => 'pass the test', 'problem_after' => '.',
        'suggestion' => 'Send a valid synthetic report, verify issue creation, then close the test issue.',
        'fix_before' => 'The smoke test now sends a valid report, verifies the new issue, and ',
        'fix_highlight' => 'closes it afterward', 'fix_after' => '.',
        'review' => '4808281774', 'correction' => '4808433055',
    ],
    [
        'repo' => 'Silo-Server/silo-server', 'pr' => 5867,
        'title' => 'A video could link to the wrong episode',
        'reviewer_avatar' => 'https://avatars.githubusercontent.com/u/287058192?v=4',
        'contributor' => 'Quick104', 'contributor_avatar' => 'https://avatars.githubusercontent.com/u/31828688?v=4',
        'problem_before' => 'An unlisted TVDB row hid a listed same-day TMDB row, so the file could get the ',
        'problem_highlight' => 'wrong episode number', 'problem_after' => '.',
        'suggestion' => 'Keep listed same-day candidates available when provider preference would discard them.',
        'fix_before' => 'The provider filter now keeps listed rows when preferred rows are unlisted. The test ',
        'fix_highlight' => 'selects the listed episode', 'fix_after' => '.',
        'review' => '4812764938', 'correction' => '4812776478',
    ],
    [
        'repo' => 'waterworkshq/orcy', 'pr' => 573,
        'title' => 'Bad session data could crash the CLI',
        'reviewer_avatar' => 'https://avatars.githubusercontent.com/in/413034?v=4',
        'contributor' => 'vikasagarwal101', 'contributor_avatar' => 'https://avatars.githubusercontent.com/u/143946949?v=4',
        'problem_before' => 'A non-array sessions value reached startup recovery and made the CLI ',
        'problem_highlight' => 'crash', 'problem_after' => '.',
        'suggestion' => 'Use an empty list when the sessions value is not an array.',
        'fix_before' => 'Both recovery paths now use an empty list and ',
        'fix_highlight' => 'start successfully', 'fix_after' => ' while keeping a valid quota.',
        'review' => '4792827162', 'correction' => '4792860551',
    ],
    [
        'repo' => 'threadalus/Auger-Tizen', 'pr' => 1092,
        'title' => 'An HDR10 regression could pass the tests',
        'reviewer_avatar' => 'https://avatars.githubusercontent.com/in/5688056?v=4',
        'contributor' => 'threadalus', 'contributor_avatar' => 'https://avatars.githubusercontent.com/u/9603319?v=4',
        'problem_before' => 'If HDR details disappeared, the assertions were skipped and the test still ',
        'problem_highlight' => 'passed', 'problem_after' => '.',
        'suggestion' => 'Require HDR details and hdr10: true in both enabled cases.',
        'fix_before' => 'The 1080p and 2160p cases now assert HDR10 details, so missing details ',
        'fix_highlight' => 'fail the test', 'fix_after' => '.',
        'review' => '4808295166', 'correction' => '4808408094',
    ],
    [
        'repo' => 'waterworkshq/orcy', 'pr' => 583,
        'title' => 'A closed modal could swallow Escape',
        'reviewer_avatar' => 'https://avatars.githubusercontent.com/in/413034?v=4',
        'contributor' => 'vikasagarwal101', 'contributor_avatar' => 'https://avatars.githubusercontent.com/u/143946949?v=4',
        'problem_before' => 'A closed modal stayed on top of the overlay stack and ',
        'problem_highlight' => 'consumed Escape', 'problem_after' => ' before its parent could receive it.',
        'suggestion' => 'Remove the keyboard listener and stack entry synchronously when the modal closes.',
        'fix_before' => 'Cleanup now runs during React.useLayoutEffect, so the closed modal ',
        'fix_highlight' => 'no longer intercepts Escape', 'fix_after' => '.',
        'review' => '4793646459', 'correction' => '4793660089',
    ],
];
get_header('kodus');
?>
<main class="oss-page">
  <section class="oss-hero">
    <div class="container">
      <h1 class="hero__title"><span class="highlight">Bugs</span> Kody caught <span class="oss-hero__last">in the wild</span></h1>
      <p class="hero__subtitle">Explore real bugs Kody found in open source pull requests and how developers fixed them.</p>
      <a class="btn btn--primary" href="https://app.kodus.io/sign-up">Add Kody to your repo</a>
    </div>
  </section>

  <section class="oss-gallery" aria-label="Kody suggestions in public pull requests">
    <div class="container">
      <?php foreach ($oss_suggestions as $index => $suggestion) : ?>
        <?php $pr_url = 'https://github.com/' . $suggestion['repo'] . '/pull/' . $suggestion['pr']; ?>
        <details class="oss-suggestion oss-suggestion--thread"<?php echo $index === 0 ? ' open' : ''; ?>>
          <?php if ($index === 0) : ?>
            <summary class="oss-thread__summary">
              <span class="oss-thread__source"><?php echo esc_html($suggestion['repo'] . ' · PR #' . $suggestion['pr']); ?></span>
              <span class="oss-thread__lead">
                <img src="https://avatars.githubusercontent.com/in/413034?v=4" alt="" width="44" height="44">
                <span><strong>Kody</strong><span class="oss-thread__title">Refreshing settings wipes out unsaved edits</span></span>
              </span>
            </summary>
            <div class="oss-thread__body">
              <div class="oss-thread__review">
                <p>Change the interval from 5 to 12. An equivalent background refresh puts it <mark class="oss-thread__loss">back to 5</mark>, even when the server values have not changed.</p>
                <p>Check whether the values changed before resetting the form.</p>
                <a href="<?php echo esc_url($pr_url . '#discussion_r' . $suggestion['review']); ?>" target="_blank" rel="noopener noreferrer" aria-label="Kody review on <?php echo esc_attr($suggestion['repo'] . ' PR ' . $suggestion['pr']); ?>">Review</a>
              </div>
              <div class="oss-thread__reply">
                <img src="https://avatars.githubusercontent.com/u/143946949?v=4" alt="" width="44" height="44">
                <div>
                  <strong>vikasagarwal101</strong>
                  <p>Fixed with structural comparison. The regression test confirms the interval <mark class="oss-thread__kept">stays at 12</mark> after an equivalent refresh.</p>
                  <a href="<?php echo esc_url($pr_url . '#discussion_r' . $suggestion['correction']); ?>" target="_blank" rel="noopener noreferrer" aria-label="Contributor fix on <?php echo esc_attr($suggestion['repo'] . ' PR ' . $suggestion['pr']); ?>">Fix</a>
                </div>
              </div>
              <small class="oss-thread__note">Summary of the public review and correction</small>
            </div>
          <?php else : ?>
            <summary class="oss-thread__summary">
              <span class="oss-thread__source"><?php echo esc_html($suggestion['repo'] . ' · PR #' . $suggestion['pr']); ?></span>
              <span class="oss-thread__lead">
                <img src="<?php echo esc_url($suggestion['reviewer_avatar']); ?>" alt="" width="44" height="44" loading="lazy">
                <span><strong>Kody</strong><span class="oss-thread__title"><?php echo esc_html($suggestion['title']); ?></span></span>
              </span>
            </summary>
            <div class="oss-thread__body">
              <div class="oss-thread__review">
                <p><?php echo esc_html($suggestion['problem_before']); ?><mark class="oss-thread__loss"><?php echo esc_html($suggestion['problem_highlight']); ?></mark><?php echo esc_html($suggestion['problem_after']); ?></p>
                <p><?php echo esc_html($suggestion['suggestion']); ?></p>
                <a href="<?php echo esc_url($pr_url . '#discussion_r' . $suggestion['review']); ?>" target="_blank" rel="noopener noreferrer" aria-label="Kody review on <?php echo esc_attr($suggestion['repo'] . ' PR ' . $suggestion['pr']); ?>">Review</a>
              </div>
              <div class="oss-thread__reply">
                <img src="<?php echo esc_url($suggestion['contributor_avatar']); ?>" alt="" width="44" height="44" loading="lazy">
                <div>
                  <strong><?php echo esc_html($suggestion['contributor']); ?></strong>
                  <p><?php echo esc_html($suggestion['fix_before']); ?><mark class="oss-thread__kept"><?php echo esc_html($suggestion['fix_highlight']); ?></mark><?php echo esc_html($suggestion['fix_after']); ?></p>
                  <a href="<?php echo esc_url($pr_url . '#discussion_r' . $suggestion['correction']); ?>" target="_blank" rel="noopener noreferrer" aria-label="Contributor fix on <?php echo esc_attr($suggestion['repo'] . ' PR ' . $suggestion['pr']); ?>">Fix</a>
                </div>
              </div>
              <small class="oss-thread__note">Summary of the public review and correction</small>
            </div>
          <?php endif; ?>
        </details>
      <?php endforeach; ?>
    </div>
  </section>
</main>
<?php get_footer('kodus'); ?>
