<?php
/*
 * Template Name: Kodus for Open Source
 * Template Post Type: page
 */
get_header('kodus');
?>
<main class="oss-page">
  <section class="oss-hero">
    <div class="container oss-hero__grid">
      <div class="oss-hero__copy">
        <p class="oss-kicker"><span class="oss-live" aria-hidden="true"></span> Kodus for open source</p>
        <h1>Bugs Kody found in <span class="highlight">public PRs.</span></h1>
        <p class="oss-lede">Kodus is an open source AI code review platform. Kody reviews pull requests in public repositories. These threads show a bug it found, followed by the change a contributor made. Read the comments and judge the review yourself.</p>
        <div class="oss-actions">
          <a class="btn btn--primary" href="https://app.kodus.io/sign-up">Add Kody to your repo <span aria-hidden="true">&rarr;</span></a>
          <a class="btn btn--outline-light" href="#review-threads">See the review threads</a>
        </div>
        <p class="oss-hero__note">Already run your own infrastructure? <a href="<?php echo esc_url(home_url('/self-hosted-ai-code-review/')); ?>">Explore self-hosting</a>.</p>
      </div>
      <div class="oss-terminal" aria-label="Example of a public Kody review and contributor fix">
        <div class="oss-terminal__bar"><span class="oss-terminal__dots" aria-hidden="true"><i></i><i></i><i></i></span><span>public-review.log</span><span>01 / 04</span></div>
        <div class="oss-terminal__body">
          <span class="oss-terminal__path">Silo-Server / silo-server &nbsp;·&nbsp; PR #5886</span>
          <p class="oss-terminal__line"><span class="oss-terminal__prompt">kody &gt;</span> An empty schema can bypass the conflict check and delete a stored credential.</p>
          <div class="oss-terminal__divider"></div>
          <p class="oss-terminal__line"><span class="oss-terminal__prompt oss-terminal__prompt--fix">fix &gt;</span> The admin write now checks even an empty schema. A regression test covers the token deletion.</p>
          <a href="https://github.com/Silo-Server/silo-server/pull/5886#discussion_r4813263277" target="_blank" rel="noopener noreferrer">Read the public thread <span aria-hidden="true">&rarr;</span></a>
        </div>
      </div>
    </div>
  </section>

  <section class="oss-section oss-section--proof" id="review-threads">
    <div class="container">
      <div class="oss-section__heading"><p class="oss-kicker">The receipts</p><h2>Found in review. Fixed in the PR.</h2><p>Each example links to Kody's comment and the contributor's response. The summaries below are shorter than the original threads.</p></div>
      <div class="oss-cases">
        <article class="oss-case">
          <div class="oss-case__index">01 <span>credential safety</span></div>
          <div class="oss-case__content"><p class="oss-case__repo">Silo-Server / silo-server &nbsp;·&nbsp; PR #5886</p><h3>Saving plugin settings could delete a token</h3><div class="oss-case__story"><div><span class="oss-case__label">Kody found</span><p>An empty original schema let a plugin upgrade skip conflict detection before an admin write deleted a stored credential.</p></div><div><span class="oss-case__label oss-case__label--fix">Contributor changed</span><p>The write now checks schema presence even when it is empty. A regression test reproduces the token deletion on the earlier commit.</p></div></div><div class="oss-case__links"><a href="https://github.com/Silo-Server/silo-server/pull/5886#discussion_r4813263277" target="_blank" rel="noopener noreferrer">Kody's finding &rarr;</a><a href="https://github.com/Silo-Server/silo-server/pull/5886#discussion_r4813298531" target="_blank" rel="noopener noreferrer">Contributor's correction &rarr;</a></div></div>
        </article>
        <article class="oss-case">
          <div class="oss-case__index">02 <span>integrity check</span></div>
          <div class="oss-case__content"><p class="oss-case__repo">usherlabs / exchange-broker &nbsp;·&nbsp; PR #152</p><h3>A changed export passed the integrity check</h3><div class="oss-case__story"><div><span class="oss-case__label">Kody found</span><p>The check accepted a receipt with a valid-looking hash without hashing the existing export file. Altered bytes could reach replay.</p></div><div><span class="oss-case__label oss-case__label--fix">Contributor changed</span><p>The code now hashes the export again and compares it with the receipt. A regression test covers mismatched bytes.</p></div></div><div class="oss-case__links"><a href="https://github.com/usherlabs/exchange-broker/pull/152#discussion_r3840398395" target="_blank" rel="noopener noreferrer">Kody's finding &rarr;</a><a href="https://github.com/usherlabs/exchange-broker/pull/152#discussion_r3934924365" target="_blank" rel="noopener noreferrer">Contributor's correction &rarr;</a></div></div>
        </article>
        <article class="oss-case">
          <div class="oss-case__index">03 <span>build reuse</span></div>
          <div class="oss-case__content"><p class="oss-case__repo">waterworkshq / orcy &nbsp;·&nbsp; PR #587</p><h3>The build passed; the API could fail at startup</h3><div class="oss-case__story"><div><span class="oss-case__label">Kody found</span><p>The reuse check could miss an imported service output and leave the API with a missing module at startup.</p></div><div><span class="oss-case__label oss-case__label--fix">Contributor changed</span><p>Readiness now checks emitted output for production sources. A test reproduced the missing module before the fix.</p></div></div><div class="oss-case__links"><a href="https://github.com/waterworkshq/orcy/pull/587#discussion_r4794034219" target="_blank" rel="noopener noreferrer">Kody's finding &rarr;</a><a href="https://github.com/waterworkshq/orcy/pull/587#discussion_r4794072836" target="_blank" rel="noopener noreferrer">Contributor's correction &rarr;</a></div></div>
        </article>
        <article class="oss-case">
          <div class="oss-case__index">04 <span>unsaved edits</span></div>
          <div class="oss-case__content"><p class="oss-case__repo">waterworkshq / orcy &nbsp;·&nbsp; PR #575</p><h3>A data refresh could erase an unfinished edit</h3><div class="oss-case__story"><div><span class="oss-case__label">Kody found</span><p>A fresh settings object from a refetch could reset a user's unsaved prioritization changes.</p></div><div><span class="oss-case__label oss-case__label--fix">Contributor changed</span><p>Structural comparison now preserves the draft when the data is equivalent. A regression test covers the reset.</p></div></div><div class="oss-case__links"><a href="https://github.com/waterworkshq/orcy/pull/575#discussion_r4793084166" target="_blank" rel="noopener noreferrer">Kody's finding &rarr;</a><a href="https://github.com/waterworkshq/orcy/pull/575#discussion_r4793101169" target="_blank" rel="noopener noreferrer">Contributor's correction &rarr;</a></div></div>
        </article>
      </div>
      <p class="oss-proof-note">Public review threads, checked in December 2026. A contributor's response documents the change; these examples do not imply an endorsement by the projects.</p>
    </div>
  </section>

  <section class="oss-section oss-section--path">
    <div class="container oss-path"><div><p class="oss-kicker">For maintainers</p><h2>Put Kody on your next pull request.</h2><p>Connect your repository, then read Kody's comments in the PR alongside your team's review. The public threads above show the kind of issues it can raise.</p></div><div class="oss-path__steps"><div><span>01</span><p>Create a Kodus account.</p></div><div><span>02</span><p>Connect the repository you maintain.</p></div><div><span>03</span><p>Review Kody's feedback on a pull request.</p></div></div></div>
  </section>

  <section class="oss-section oss-final"><div class="container oss-final__inner"><p class="oss-kicker">Start with a real PR</p><h2>See what Kody finds in your code.</h2><p>Add Kodus to a repository you maintain, or inspect the open source code first.</p><div class="oss-actions"><a class="btn btn--primary" href="https://app.kodus.io/sign-up">Add Kody to your repo <span aria-hidden="true">&rarr;</span></a><a class="btn btn--outline-light" href="https://github.com/kodustech/kodus-ai" target="_blank" rel="noopener noreferrer">View Kodus on GitHub &rarr;</a></div></div></section>
</main>
<?php get_footer('kodus'); ?>
