<?php
/*
 * Template Name: Kodus Pricing
 * Template Post Type: page
 */
?>
<?php get_header('kodus'); ?>

<main>

    <!-- ========== PRICING ========== -->
    <section class="pricing">
      <div class="container">
        <h1 class="section-title">Choose your plan</h1>
        <p class="pricing__subtitle">Open source, model-agnostic. Bring your own API keys like OpenAI, Anthropic, and Gemini, and pay providers directly. Zero markup on AI costs.</p>

        <!-- Toggle Monthly / Annual -->
        <div class="pricing__toggle">
          <span class="pricing__toggle-label pricing__toggle-label--active" data-period="monthly">Monthly</span>
          <button class="pricing__switch" id="pricingSwitch" aria-label="Toggle billing period">
            <span class="pricing__switch-knob"></span>
          </button>
          <span class="pricing__toggle-label" data-period="annual">Annual</span>
          <span class="pricing__save-badge">SAVE 20%</span>
        </div>

        <!-- Pricing grid -->
        <div class="pricing__grid">

          <!-- Card 1: Community -->
          <div class="pricing__card pricing__card--community">
            <div class="pricing__card-bar">
              <div class="pricing__card-dots">
                <span class="pricing__card-dot"></span>
                <span class="pricing__card-dot"></span>
                <span class="pricing__card-dot"></span>
              </div>
              <span class="pricing__card-bar-title">community.exe</span>
              <span class="pricing__card-badge">BYOK</span>
            </div>
            <div class="pricing__card-body">
              <div class="pricing__card-scanlines"></div>

              <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/opt/kody-community2-344.webp" alt="Kody Community" class="pricing__plan-kody pricing__plan-kody--community" width="344" height="247">
              <h3 class="pricing__plan-name">Community</h3>
              <p class="pricing__plan-desc">For indie devs, students and small teams getting started.</p>

              <div class="pricing__price">
                <span class="pricing__price-value">Free</span>
              </div>

              <a href="https://app.kodus.io/sign-up" class="btn btn--outline-light pricing__cta" id="pricingCommunityStartFreeBtn">Start Free</a>

              <div class="pricing__divider"></div>

              <ul class="pricing__features">
                <li class="pricing__feature"><span class="pricing__check">&#10003;</span> Self Hosted or Hosted by Kodus</li>
                <li class="pricing__feature"><span class="pricing__check">&#10003;</span> Unlimited PRs using your own API key</li>
                <li class="pricing__feature"><span class="pricing__check">&#10003;</span> Unlimited users</li>
                <li class="pricing__feature"><span class="pricing__check">&#10003;</span> Unlimited issues on Quality Radar</li>
                <li class="pricing__feature"><span class="pricing__check">&#10003;</span> Use up to 10 Kody Rules</li>
                <li class="pricing__feature"><span class="pricing__check">&#10003;</span> Use up to 3 active plugins</li>
                <li class="pricing__feature"><span class="pricing__check">&#10003;</span> Kody Learnings and Memory</li>
                <li class="pricing__feature"><span class="pricing__check">&#10003;</span> Discord Community Support</li>
              </ul>
            </div>
          </div>

          <!-- Card 2: Teams (Recommended) -->
          <div class="pricing__card pricing__card--teams pricing__card--recommended">
            <div class="pricing__recommended-tag">
              <span class="pricing__recommended-led"></span>
              RECOMMENDED
            </div>
            <div class="pricing__card-bar">
              <div class="pricing__card-dots">
                <span class="pricing__card-dot"></span>
                <span class="pricing__card-dot"></span>
                <span class="pricing__card-dot"></span>
              </div>
              <span class="pricing__card-bar-title">teams.exe</span>
              <span class="pricing__card-badge">BYOK</span>
            </div>
            <div class="pricing__card-body">
              <div class="pricing__card-scanlines"></div>

              <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/opt/kody-team-344.webp" alt="Kody Team" class="pricing__plan-kody pricing__plan-kody--team" width="344" height="247">
              <h3 class="pricing__plan-name">Teams</h3>
              <p class="pricing__plan-desc">For growing teams that need advanced features and priority support.</p>

              <div class="pricing__price">
                <span class="pricing__price-currency">$</span>
                <span class="pricing__price-value pricing__price-value--dynamic" data-monthly="10" data-annual="8">10</span>
                <span class="pricing__price-period">/dev/month</span>
              </div>
              <p class="pricing__price-note" id="teamsUsageNote">+ AI usage</p>
              <p class="pricing__price-detail">Tokens included during the free trial. No API key required.</p>

              <a href="https://app.kodus.io/sign-up" class="btn btn--primary pricing__cta" id="pricingTeamsStartFreeTrialBtn">Start Free Trial</a>
              <p class="pricing__trial-note">7-day trial &bull; up to 35 PR reviews</p>

              <div class="pricing__divider"></div>

              <ul class="pricing__features">
                <li class="pricing__feature"><span class="pricing__check">&#10003;</span> Hosted by Kodus</li>
                <li class="pricing__feature"><span class="pricing__check">&#10003;</span> Unlimited PRs using your own API key</li>
                <li class="pricing__feature"><span class="pricing__check">&#10003;</span> Unlimited users</li>
                <li class="pricing__feature pricing__feature--highlight"><span class="pricing__check">&#10003;</span> Use unlimited Kody Rules</li>
                <li class="pricing__feature pricing__feature--highlight"><span class="pricing__check">&#10003;</span> Use unlimited active plugins</li>
                <li class="pricing__feature pricing__feature--highlight"><span class="pricing__check">&#10003;</span> Priority queue for Kody Agents</li>
                <li class="pricing__feature pricing__feature--highlight"><span class="pricing__check">&#10003;</span> Custom Agents</li>
                <li class="pricing__feature pricing__feature--highlight"><span class="pricing__check">&#10003;</span> Engineering Metrics / Cockpit</li>
                <li class="pricing__feature"><span class="pricing__check">&#10003;</span> Discord Community and Email Support</li>
              </ul>
            </div>
          </div>

          <!-- Card 3: Enterprise -->
          <div class="pricing__card pricing__card--enterprise">
            <div class="pricing__card-bar">
              <div class="pricing__card-dots">
                <span class="pricing__card-dot"></span>
                <span class="pricing__card-dot"></span>
                <span class="pricing__card-dot"></span>
              </div>
              <span class="pricing__card-bar-title">enterprise.exe</span>
              <span class="pricing__card-badge">Custom setup</span>
            </div>
            <div class="pricing__card-body">
              <div class="pricing__card-scanlines"></div>

              <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/opt/kody-enterprise-344.webp" alt="Kody Enterprise" class="pricing__plan-kody pricing__plan-kody--enterprise" width="344" height="247">
              <h3 class="pricing__plan-name">Enterprise</h3>
              <p class="pricing__plan-desc">For organizations that need SSO, compliance and dedicated support.</p>

              <div class="pricing__price">
                <span class="pricing__price-value">Custom</span>
              </div>

              <button
                type="button"
                class="btn btn--outline-light pricing__cta"
                id="pricingContactSalesBtn"
                data-cal-link="gabrielmalinosqui/30min"
                data-cal-config='{"layout":"month_view"}'
              >Contact Sales</button>

              <div class="pricing__divider"></div>

              <ul class="pricing__features">
                <li class="pricing__feature"><span class="pricing__check">&#10003;</span> Self Hosted or Hosted by Kodus</li>
                <li class="pricing__feature pricing__feature--highlight"><span class="pricing__check">&#10003;</span> SSO</li>
                <li class="pricing__feature"><span class="pricing__check">&#10003;</span> Unlimited PRs using your own API key</li>
                <li class="pricing__feature"><span class="pricing__check">&#10003;</span> Unlimited users</li>
                <li class="pricing__feature"><span class="pricing__check">&#10003;</span> Use unlimited Kody Rules</li>
                <li class="pricing__feature"><span class="pricing__check">&#10003;</span> Use unlimited active plugins</li>
                <li class="pricing__feature"><span class="pricing__check">&#10003;</span> Priority queue for Kody Agents</li>
                <li class="pricing__feature"><span class="pricing__check">&#10003;</span> Custom Agents</li>
                <li class="pricing__feature"><span class="pricing__check">&#10003;</span> Engineering Metrics / Cockpit</li>
                <li class="pricing__feature pricing__feature--highlight"><span class="pricing__check">&#10003;</span> RBAC + Audit logs and analytics</li>
                <li class="pricing__feature"><span class="pricing__check">&#10003;</span> SOC 2</li>
                <li class="pricing__feature"><span class="pricing__check">&#10003;</span> Up to 5 hours month dedicated support with personalized onboarding</li>
                <li class="pricing__feature"><span class="pricing__check">&#10003;</span> Private Discord Channel and Email Support</li>
              </ul>
            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- ========== HOW TOKEN COSTS WORK ========== -->
    <section class="token-info">
      <div class="container">
        <h2 class="section-title">How token costs work</h2>
        <p class="token-info__subtitle">Understand how token pricing works with your own API keys</p>

        <div class="token-info__grid token-info__grid--cartridge">

          <article class="token-info__cartridge cartridge">
            <div class="cartridge__shell">
              <div class="cartridge__notch"></div>
              <div class="cartridge__screen">
                <div class="cartridge__screen-bar">
                  <span class="cartridge__screen-label">DEV_MODULE_V2</span>
                  <span class="cartridge__led cartridge__led--green"></span>
                </div>
                <div class="cartridge__screen-body cartridge__screen-body--love token-info__screen-body--love">
                  <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/opt/coin-50.webp" alt="" class="token-info__coin token-info__coin--1" aria-hidden="true" width="50" height="50">
                  <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/opt/coin-50.webp" alt="" class="token-info__coin token-info__coin--2" aria-hidden="true" width="50" height="50">
                  <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/opt/coin-50.webp" alt="" class="token-info__coin token-info__coin--3" aria-hidden="true" width="50" height="50">
                  <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/opt/kody-porta-236.webp" alt="Kody Porta" class="kody-love token-info__visual-love" width="236" height="236">
                </div>
              </div>
              <div class="cartridge__title-area">
                <h3 class="cartridge__title">How it works</h3>
              </div>
              <p class="token-info__copy-desc">You use your own API key and pay tokens directly to your AI provider.</p>
              <div class="cartridge__insert">
                <span class="cartridge__arrow">&#9650;</span>
                <span class="cartridge__insert-text">Insert</span>
              </div>
            </div>
          </article>

          <article class="token-info__cartridge cartridge">
            <div class="cartridge__shell">
              <div class="cartridge__notch"></div>
              <div class="cartridge__screen">
                <div class="cartridge__screen-bar">
                  <span class="cartridge__screen-label">DEV_MODULE_V2</span>
                  <span class="cartridge__led cartridge__led--blue"></span>
                </div>
                <div class="cartridge__screen-body token-info__screen-body token-info__screen-body--mountain">
                  <span class="token-info__pixel-cloud token-info__pixel-cloud--1"></span>
                  <span class="token-info__pixel-cloud token-info__pixel-cloud--2"></span>
                  <span class="token-info__pixel-cloud token-info__pixel-cloud--3"></span>
                  <span class="token-info__pixel-cloud token-info__pixel-cloud--4"></span>
                  <span class="token-info__pixel-cloud token-info__pixel-cloud--5"></span>
                  <span class="token-info__pixel-cloud token-info__pixel-cloud--6"></span>
                  <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/opt/kody-montanha-236.webp" alt="Kody Montanha" class="token-info__visual-mountain" width="236" height="236">
                </div>
              </div>
              <div class="cartridge__title-area">
                <h3 class="cartridge__title">How token costs scale</h3>
              </div>
              <p class="token-info__copy-desc">Token usage increases as your team reviews more PRs and larger code changes.</p>
              <div class="cartridge__insert">
                <span class="cartridge__arrow">&#9650;</span>
                <span class="cartridge__insert-text">Insert</span>
              </div>
            </div>
          </article>

          <article class="token-info__cartridge cartridge">
            <div class="cartridge__shell">
              <div class="cartridge__notch"></div>
              <div class="cartridge__screen">
                <div class="cartridge__screen-bar">
                  <span class="cartridge__screen-label">DEV_MODULE_V2</span>
                  <span class="cartridge__led cartridge__led--red"></span>
                </div>
                <div class="cartridge__screen-body token-info__screen-body token-info__screen-body--panel">
                  <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/opt/kody-painel-216.webp" alt="Kody Painel" class="token-info__visual-panel" width="216" height="216">
                  <span class="token-info__panel-swap">
                    <span class="token-info__panel-slot token-info__panel-slot--a"></span>
                    <span class="token-info__panel-slot token-info__panel-slot--b"></span>
                    <span class="token-info__panel-slot token-info__panel-slot--c"></span>
                    <span class="token-info__panel-block token-info__panel-block--1"></span>
                    <span class="token-info__panel-block token-info__panel-block--2"></span>
                  </span>
                </div>
              </div>
              <div class="cartridge__title-area">
                <h3 class="cartridge__title">What affects the cost</h3>
              </div>
              <p class="token-info__copy-desc">Number of PRs, size of the diffs, and the model you choose.</p>
              <div class="cartridge__insert">
                <span class="cartridge__arrow">&#9650;</span>
                <span class="cartridge__insert-text">Insert</span>
              </div>
            </div>
          </article>

        </div>
      </div>
    </section>

    <!-- ========== PRICING CALCULATOR ========== -->
    <section class="calculator">
      <div class="container">
        <h2 class="section-title">Pricing Calculator</h2>
        <p class="calculator__subtitle">
          Estimate your monthly Teams and AI costs based on how many PRs your team opens.
        </p>

        <div class="calculator__window" id="estimate" data-reviews-per-pr="2.12">
          <div class="calculator__window-bar">
            <div class="pricing__card-dots">
              <span class="pricing__card-dot"></span>
              <span class="pricing__card-dot"></span>
              <span class="pricing__card-dot"></span>
            </div>
            <span class="pricing__card-bar-title">cost_calculator.exe</span>
          </div>
          <div class="calculator__body">
            <div class="calculator__card-scanlines"></div>
            <div class="kc-heading">
              <strong>Teams plan</strong>
              <div class="kc-billing" role="group" aria-label="Teams billing">
                <button type="button" data-period="monthly" aria-pressed="true">Monthly</button>
                <button type="button" data-period="annual" aria-pressed="false">Annual</button>
              </div>
            </div>
            <div class="kc-row">
              <label for="kc-authors">PR authors</label>
              <input type="range" min="1" max="100" value="30" aria-label="PR authors" />
              <input type="number" id="kc-authors" min="1" max="10000" value="30" inputmode="numeric" />
              <span id="kc-price" class="kc-meta"></span>
            </div>
            <div class="kc-row">
              <label for="kc-avg">PRs per author</label>
              <input type="range" min="0" max="80" step=".01" value="40" aria-label="Monthly PRs per author" />
              <input type="number" id="kc-avg" min="0" max="10000" step="any" value="40" inputmode="decimal" />
              <span class="kc-meta">Monthly average</span>
            </div>
            <div class="kc-row kc-volume">
              <label for="kc-prs">PRs per month</label>
              <input type="range" min="0" max="3000" value="1200" aria-label="Total PRs per month" />
              <input type="number" id="kc-prs" min="0" max="1000000" value="1200" inputmode="numeric" />
              <span class="kc-meta">Unique PRs</span>
              <div class="kc-math">
                <output id="kc-reviews" for="kc-authors kc-avg kc-prs">
                  <span id="kc-equation"></span>
                  <strong id="kc-result"></strong>
                </output>
                <p>This average includes repeat reviews after changes to the same PR.</p>
              </div>
            </div>
            <fieldset class="kc-models" aria-describedby="kc-hint">
              <legend>
                <span>Review model</span>
                <small>USD per review</small>
              </legend>
              <div class="kc-grid">
                <label class="kc-choice">
                  <input type="radio" name="kc-model" value="0.9625" checked />
                  <span>GPT Sol</span>
                  <small>$0.96</small>
                </label>
                <label class="kc-choice">
                  <input type="radio" name="kc-model" value="6.6840" />
                  <span>GPT Astra</span>
                  <small>$6.68</small>
                </label>
                <label class="kc-choice">
                  <input type="radio" name="kc-model" value="0.2708" />
                  <span>GPT Terra</span>
                  <small>$0.27</small>
                </label>
                <label class="kc-choice">
                  <input type="radio" name="kc-model" value="0.0967" />
                  <span>DeepSeek Flash</span>
                  <small>$0.10</small>
                </label>
                <label class="kc-choice">
                  <input type="radio" name="kc-model" value="0.9220" />
                  <span>Claude Opus</span>
                  <small>$0.92</small>
                </label>
                <label class="kc-choice">
                  <input type="radio" name="kc-model" value="0.8518" />
                  <span>Claude Sonnet</span>
                  <small>$0.85</small>
                </label>
                <label class="kc-choice">
                  <input type="radio" name="kc-model" value="0.2223" />
                  <span>Claude Haiku</span>
                  <small>$0.22</small>
                </label>
                <label class="kc-choice">
                  <input type="radio" name="kc-model" value="0.0482" />
                  <span>GLM Flash</span>
                  <small>$0.05</small>
                </label>
              </div>
              <p id="kc-hint">These USD estimates use public rates. Costs vary with PR size and model version.</p>
            </fieldset>
            <div class="kc-summary" aria-live="polite">
              <div class="kc-breakdown">
                <div class="kc-cost">
                  <span>Teams license</span>
                  <strong id="kc-license"></strong>
                </div>
                <div class="kc-cost">
                  <span>AI provider (BYOK)</span>
                  <strong id="kc-ai"></strong>
                </div>
                <small id="kc-note"></small>
              </div>
              <div class="kc-total">
                <div class="kc-unit">
                  <div>
                    <small>Total per developer</small>
                    <span id="kc-dev"></span>
                  </div>
                  <div>
                    <small>Total per PR</small>
                    <span id="kc-unit"></span>
                  </div>
                </div>
                <div class="kc-sum">
                  <small id="kc-caption"></small>
                  <strong id="kc-total"></strong>
                </div>
              </div>
            </div>
            <details>
              <summary>How we estimate review costs</summary>
              <p>We start with 40 PRs per author per month. You can change that example to match your team.</p>
              <p>
                From Nov 17 to Dec 16, 2026, Kodus Cloud completed 110,750 reviews on 52,207 PRs after we excluded
                likely bots and unknown authors. That’s 2.12 reviews per PR on average, including repeat reviews after
                code changes.
              </p>
              <p>
                We could price every recorded task in 71,050 reviews (64.2%). We used the Dec 17, 2026
                <a href="https://models.dev/api.json">Models.dev catalog</a>
                to estimate each task’s cost. A review can use different models for different tasks. We grouped
                reviews by the model that used the most tokens during code review, then averaged the full cost of each
                review within its group.
              </p>
              <p>
                Those averages are $0.9625 for
                <a href="https://developers.openai.com/api/docs/pricing/">GPT-6.2 Sol</a>, $0.9220 for
                <a href="https://platform.claude.com/docs/en/about-claude/pricing">Claude Opus 5.5</a>, $0.8518 for Sonnet 5.5, $0.2223 for Haiku 5.5 and $0.0967 for
                <a href="https://api-docs.deepseek.com/quick_start/pricing">DeepSeek Flash</a>
                through the direct API.
              </p>
              <p>
                For the same period, we estimated $0.2708 per review for GPT-6.1 Terra across 1,325 reviews from 11
                organizations. GLM-5.3 Flash averaged $0.0482 across 711 reviews from 10 organizations using direct
                API rates. Other providers may charge different rates for the same model.
              </p>
              <p>
                We had too few GPT Astra reviews to use an average. To estimate $6.6840 per review, we applied
                <a href="https://developers.openai.com/api/docs/models/gpt-6.3-astra">GPT-6.3 Astra rates</a>
                to the token usage of 110,590 reviews as if Astra handled every task. We accounted for cache reads and
                writes. A usage record can combine several calls, so applying long-context rates to the whole record
                can overstate costs.
              </p>
              <p>
                We round PRs and reviews to whole numbers. We show prices per review to the nearest cent and use four
                decimal places for the calculation. Both per-developer and per-PR totals include AI usage and one
                Teams seat per author.
              </p>
            </details>
          </div>
        </div>

        <!-- Benchmark callout -->
        <div class="calculator__callout">
          <p>Model choice directly impacts review quality, noise, and team trust.</p>
          <p>Compare code review performance across different models in our <a href="https://codereviewbench.com/" class="calculator__callout-link">benchmark</a>.</p>
        </div>

      </div>
    </section>

    <!-- ========== GLOBAL BUILDERS CTA ========== -->
    <section class="builders-cta">
      <div class="container">
        <div class="builders-cta__window">
          <div class="builders-cta__bar">
            <div class="builders-cta__dots">
              <span></span>
              <span></span>
              <span></span>
            </div>
            <span class="builders-cta__bar-title">kodus-builders(1)</span>
            <span class="builders-cta__bar-status">bash</span>
          </div>
          <div class="builders-cta__body">
            <div class="builders-cta__art">
              <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/opt/kody-rocket-496.webp" alt="Kody Rocket" class="builders-cta__img" width="496" height="496">
            </div>

            <div class="builders-cta__content">
              <div class="builders-cta__badge"><span class="builders-cta__badge-led"></span>Kody Pilot Program</div>
              <h2 class="builders-cta__title">MISSION://GLOBAL_BUILDERS</h2>
              <p class="builders-cta__meta">priority_channel.bin :: active</p>
              <p class="builders-cta__text">
                We offer <strong>30–100% discounts</strong> for startups, open-source projects, and teams in countries with weaker currencies
                — so you can focus on shipping great software.
              </p>
              <a href="https://tally.so/r/npjK2P" class="btn btn--primary builders-cta__btn" id="pricingBuildersApplyNowBtn">Apply now</a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ========== TRUSTED BY ========== -->
    <section class="trusted-by">
      <div class="container">
        <h2 class="section-title">For teams that care how they ship.</h2>
        <div class="hero__clients">
          <div class="retro-window">
            <div class="retro-window__bar">
              <span class="retro-window__bar-title">trusted_by.exe</span>
              <div class="retro-window__bar-btns">
                <span class="retro-window__bar-btn">&#9472;</span>
                <span class="retro-window__bar-btn">&#9633;</span>
                <span class="retro-window__bar-btn">&times;</span>
              </div>
            </div>
            <div class="retro-window__body">
              <?php kodus_render_trusted_logo_carousel(); ?>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ========== FAQ (Terminal / Man Page) ========== -->
    <section class="faq" id="faq-pricing">
      <div class="container">
        <h2 class="section-title">FAQ</h2>

        <div class="faq__terminal">
          <div class="faq__bar">
            <div class="faq__bar-dots">
              <span class="faq__dot faq__dot--red"></span>
              <span class="faq__dot faq__dot--yellow"></span>
              <span class="faq__dot faq__dot--green"></span>
            </div>
            <span class="faq__bar-title">kodus-pricing-faq(1)</span>
            <span class="faq__bar-status">bash</span>
          </div>

          <div class="faq__body">
            <div class="faq__man-header">
              <span class="faq__man-section">KODUS-PRICING(1)</span>
              <span class="faq__man-center">Kodus Manual</span>
              <span class="faq__man-section">KODUS-PRICING(1)</span>
            </div>

            <div class="faq__man-block">
              <p class="faq__man-heading">NAME</p>
              <p class="faq__man-indent">kodus-pricing-faq &mdash; frequently asked questions about pricing and billing</p>
            </div>

            <div class="faq__man-block">
              <p class="faq__man-heading">SYNOPSIS</p>
              <p class="faq__man-indent"><span class="faq__man-cmd">kodus</span> --help pricing</p>
            </div>

            <div class="faq__list">
              <div class="faq__item">
                <button class="faq__question">
                  <span class="faq__prompt">$</span>
                  <span class="faq__question-text">kodus --help "Do I pay twice if I use BYOK (Kodus + OpenAI)?"</span>
                  <span class="faq__toggle">+</span>
                </button>
                <div class="faq__answer">
                  <p>You pay Kodus for the platform ($10/dev) and your LLM provider for API usage. We don’t charge any markup on your tokens.</p>
                </div>
              </div>

              <div class="faq__item">
                <button class="faq__question">
                  <span class="faq__prompt">$</span>
                  <span class="faq__question-text">kodus --help "Can I restrict the permissions Kodus uses?"</span>
                  <span class="faq__toggle">+</span>
                </button>
                <div class="faq__answer">
                  <p>Yes, you have full control over the permissions you grant. Kodus operates with the minimum access required to keep your code secure.</p>
                </div>
              </div>

              <div class="faq__item">
                <button class="faq__question">
                  <span class="faq__prompt">$</span>
                  <span class="faq__question-text">kodus --help "Will I be charged for all developers in my organization?"</span>
                  <span class="faq__toggle">+</span>
                </button>
                <div class="faq__answer">
                  <p>No, you decide who is included in the Kodus team and will only be charged for those users. You have full control over team management and billing.</p>
                </div>
              </div>

              <div class="faq__item">
                <button class="faq__question">
                  <span class="faq__prompt">$</span>
                  <span class="faq__question-text">kodus --help "Do you train your AI model with my code or data?"</span>
                  <span class="faq__toggle">+</span>
                </button>
                <div class="faq__answer">
                  <p>No, Kodus does not train its models with customer data. Your data is processed securely and is never used to improve or retrain our AI.</p>
                </div>
              </div>

              <div class="faq__item">
                <button class="faq__question">
                  <span class="faq__prompt">$</span>
                  <span class="faq__question-text">kodus --help "Do you store my source code?"</span>
                  <span class="faq__toggle">+</span>
                </button>
                <div class="faq__answer">
                  <p>No, Kodus does not store your source code. All processing happens in real-time, and no part of your repository is saved on our servers.</p>
                </div>
              </div>

              <div class="faq__item">
                <button class="faq__question">
                  <span class="faq__prompt">$</span>
                  <span class="faq__question-text">kodus --help "How does Kodus access my repositories?"</span>
                  <span class="faq__toggle">+</span>
                </button>
                <div class="faq__answer">
                  <p>Kodus uses your selected Git provider integration and only accesses what is required to review pull requests. You can control and revoke access at any time.</p>
                </div>
              </div>
            </div>

            <div class="faq__man-footer">
              <span class="faq__man-section">Kodus v2.0</span>
              <span class="faq__man-center">2026-01-01</span>
              <span class="faq__man-section">KODUS-PRICING(1)</span>
            </div>
          </div>
        </div>
      </div>
    </section>

  </main>

<?php get_footer('kodus'); ?>
