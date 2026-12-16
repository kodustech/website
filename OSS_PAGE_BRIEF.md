# Kodus for open source: page brief

- **Audience:** Maintainers evaluating AI review for public pull requests.
- **Page job:** Show bugs Kody found, link each review to the contributor's correction, then offer a single signup CTA.
- **Slug:** `/for-oss/` when a production WordPress page is created. This PR does not create or publish that page.
- **Proof:** Ten public findings across Silo Server, exchange-broker, Orcy, and Auger-Tizen. Each finding links directly to Kody's review and the contributor's correction. The page does not imply project endorsement or a production incident. `Artic0din/Auger-Tizen` has been renamed to `threadalus/Auger-Tizen`; links use the current canonical repository name.
- **CTA:** `Add Kody to your repo` links to the existing Kodus signup.
- **SEO title:** AI code review for open source maintainers | Kodus
- **Meta description:** See real bugs Kody found in open source pull requests, with links to the review comments and contributor corrections.
- **Design:** Shared header and footer, Kodus pixel headline and keycap button, theme grid and colors, public GitHub owner avatars, and a two-column project grid that becomes one column on mobile. Greptile Examples informed the grouped issue presentation; Pullfrog for OSS informed the project identity. No new offer, sponsorship, or model credits are claimed.
- **Content decision:** Whether to provide an OSS-specific benefit or application path remains Gabriel's decision; the current CTA uses the existing signup.
