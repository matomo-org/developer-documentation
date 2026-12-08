---
category: Integrate
title: Hybrid Tracking
---
# Hybrid Tracking: measuring consenting visitors with fewer compliance restrictions

Hybrid Tracking (also called consent-aware analytics) lets a website measure every visitor under a compliance exemption, such as the [CNIL consent exemption](https://matomo.org/faq/how-to/how-do-i-configure-matomo-without-tracking-consent-for-french-visitors-cnil-exemption/), while collecting the data the exemption withholds from visitors who have given their consent.

Without Hybrid Tracking, a compliance policy applies the same restrictions to every visitor, because Matomo cannot tell a visitor who consented from one who did not. With Hybrid Tracking, both kinds of visitor are measured on the same website:

* **Visitors who have not given consent** are measured from their first page view, with the restrictions the policy requires.
* **Visitors who have given consent** are also measured with the data the policy withholds: campaign names and keywords, full referrer URLs, User ID, ecommerce order ID, device model, full browser and operating system versions, screen resolution, an IP address anonymised only as far as the website's own settings (and the location detected from it), and the URL parameters the policy's PII filter removes. Settings an administrator configured for the website, such as referrer or IP anonymisation and excluded URL parameters, still apply.

Heatmaps, Session Recordings, A/B Testing and Advertising Conversion Export also work for consenting visitors where a policy disables them (see [Premium features](#premium-features)).

This guide explains how to set up your tracking code and consent manager for Hybrid Tracking. If you are not using a compliance policy, see [Tracking & Cookie Consent](/guides/tracking-consent) instead.

## How it works

Consent lifts a policy's restrictions only when all three of these are true:

1. **A compliance policy is enforced for the website**, such as the CNIL consent exemption in *Administration → Privacy → Compliance*. Hybrid Tracking relaxes what that policy restricts, so without a policy every visitor is measured the same way.
2. **Hybrid Tracking is enabled for the website, or for all websites** in Matomo. It is off by default.
3. **Your tracking code reports consent.** It does this by calling `requireConsentForRestrictedData()` and then `setConsentGiven()` or `rememberConsentGiven()` when the visitor accepts. The tracker sends `consent=1` on each request made after that.

Matomo records consent on the visit itself, so later requests in the same visit are still treated as consenting even if they don't repeat the signal.

If Hybrid Tracking is off or the tracking code reports no consent, tracking works exactly as it does without Hybrid Tracking. Without a policy, consent is still recorded on the visit, but there is no restriction for it to lift.

Only a superuser can enforce a compliance policy or enable Hybrid Tracking, because both change what a compliance policy enforces. A website administrator does not see the setting at all.

## Step 1: enable Hybrid Tracking for the website

As a superuser, go to *Administration → Privacy → Compliance*, choose *All Websites* or a single website, and turn on **Activate hybrid tracking** in the *Hybrid Tracking* section. A website measures it when it is on for all websites or for that website. Setting `[PrivacyManager] consent_aware_analytics` in `config.ini.php` fixes the *All Websites* value, which can then no longer be changed on the page: with `1`, every website measures it; with `0`, each website still follows its own setting.

Hybrid Tracking has no effect if the website forces cookieless tracking (`forceCookielessTracking`). Such a website keeps every visitor under the policy's restrictions, and Matomo shows no warning about it.

If you turn the setting off again, the website returns to applying the policy to every visitor immediately, including visits already recorded as consented. Data already stored is not changed: only requests tracked after the change are affected.

## Step 2: declare that only restricted data requires consent

Add `requireConsentForRestrictedData()` to your tracking code on every page:

```js
var _paq = window._paq = window._paq || [];

// Measure every visitor under the compliance exemption from the first page view.
// The data the exemption withholds waits for the visitor's consent.
_paq.push(['requireConsentForRestrictedData']);

_paq.push(['trackPageView']);
_paq.push(['enableLinkTracking']);
(function() {
  var u = "//matomo.example.com/";
  _paq.push(['setTrackerUrl', u + 'matomo.php']);
  _paq.push(['setSiteId', '1']);
  var d = document, g = d.createElement('script'), s = d.getElementsByTagName('script')[0];
  g.async = true; g.src = u + 'matomo.js'; s.parentNode.insertBefore(g, s);
})();
```

`requireConsentForRestrictedData()`:

* **sends tracking requests straight away.** Nothing is held back waiting for the visitor to decide.
* **leaves your cookies as they are.** An exemption that lets you measure a visitor without their consent ordinarily covers the cookies that measurement uses, so this call does not withhold them and visitors who don't consent are still recognised when they come back. If your exemption does not cover them, call `requireCookieConsent()` as well: the two answer for one thing each and can be combined, in either order.
* **does not treat consent to being measured as consent to cookies.** On a website that also calls `requireCookieConsent()`, `setConsentGiven()` and `rememberConsentGiven()` leave cookies withheld; only `setCookieConsentGiven()` or `rememberCookieConsentGiven()` turn them on. Ask for both in your banner if that is what the visitor agreed to.
* **does not change anything else about cookies.** `disableCookies()` still works alongside it if your website tracks without cookies entirely.
* **is processed before other queued commands**, wherever you push it in `_paq`.
* **must not be combined with `requireConsent()`.** `requireConsent()` sends nothing until consent is given, and it takes priority if both are called. The tracker logs a console error if it sees both.
* **lets campaign parameters through once the visitor consents**, if you also call `disableCampaignParameters()`. Before consent, they are still removed.

This call is also what makes the tracker's consent-aware behaviour apply. A page that uses `requireConsent()` instead already sends `consent=1` once the visitor consents, so on a website with Hybrid Tracking its requests are measured as consenting too.

### Matomo Tag Manager

In your container, edit the **Matomo Configuration** variable and select **Require consent for data restricted by a compliance policy**. You don't need to add `requireConsentForRestrictedData()` to your website yourself.

This option cannot be combined with *Require Consent* on the same variable, and you won't see it while that is selected. *Require Cookie Consent* and *Disable Cookies* can be selected alongside it, for a website whose exemption does not cover its cookies.

## Step 3: report consent when the visitor gives it

When the visitor accepts in your consent banner, call one of the following:

```js
// report consent, and remember it for later page views and visits
_paq.push(['rememberConsentGiven']);

// OR report consent for the current page view only
_paq.push(['setConsentGiven']);
```

* `rememberConsentGiven( hoursToExpire )` stores the consent in a first-party cookie named `mtm_measurement_consent`, so later page views report it without calling the method again. As with the other consent cookies, it expires after 30 years unless you pass an expiry in hours.
* `setConsentGiven()` reports consent for the current page view only. If your consent manager stores the decision itself, call `setConsentGiven()` on every page view where the visitor has consented.

If you also call `requireCookieConsent()`, Matomo can store the consent only once cookies are allowed. When the visitor accepts both, call `rememberCookieConsentGiven()` before `rememberConsentGiven()`. In the other order, the consent is not stored and is lost on the next page view:

```js
myConsentManager.onAccept(function () {
    _paq.push(['rememberCookieConsentGiven']);
    _paq.push(['rememberConsentGiven']);
});
```

Until the visitor accepts cookies, call `setConsentGiven()` on every page view where they have consented, as any website tracking without cookies already has to.

Neither method requires `requireConsent()`. Requests already queued on the page carry the consent once it is given.

With `requireConsentForRestrictedData()`, neither method turns cookies on: consent to being measured is not an answer about cookies. A website that calls `disableCookies()` therefore stays cookieless after consent, and because the consent cannot be stored it is not carried to the next page view either, so call `setConsentGiven()` on every page view where the visitor has consented.

For example, with a consent manager that runs a callback when the visitor decides:

```js
myConsentManager.onAccept(function () {
    _paq.push(['rememberConsentGiven']);
});

myConsentManager.onReject(function () {
    _paq.push(['forgetConsentGiven']);
});
```

### Consent signals that do not count

Only `setConsentGiven()` and `rememberConsentGiven()` report consent to being measured. These do not:

* **`setCookieConsentGiven()` and `rememberCookieConsentGiven()`.** They record that the visitor accepted cookies, not that they agreed to be measured beyond what the policy allows. If your consent manager only calls these today, it also needs to call `setConsentGiven()` or `rememberConsentGiven()`.
* **The `mtm_consent` cookie alone.** A `requireConsent()` website writes it, and so does the opt-out form when it cannot find the tracker on the page. It answers whether the visitor wants to be tracked at all, not whether they agree to be measured without restrictions.

## Step 4: handle withdrawal and opt-out

On a page that calls `requireConsentForRestrictedData()`, "reject" and "opt out" mean different things and use different methods. On a page that uses `requireConsent()` instead, `forgetConsentGiven()` still opts the visitor out.

| Visitor action | Method | Result |
|---|---|---|
| Rejects, or withdraws consent | `forgetConsentGiven()` | Consent stops being reported and the `mtm_measurement_consent` and `mtm_consent` cookies are deleted. Your tracking cookies are left alone, so the visitor keeps their visitor ID: consent to cookies is a separate answer, withdrawn with `forgetCookieConsentGiven()`. The visitor is still measured under the compliance exemption. |
| Opts out of tracking | `optUserOut()` | Nothing more is measured for this visitor. Matomo's first-party cookies are still written on later page views, and no tracking request is sent — the same as on a website that does not use Hybrid Tracking. |
| Reverses an opt-out | `forgetUserOptOut()` | Measurement resumes under the compliance exemption. This does not report consent. |

Matomo records consent against the visit. If a visitor withdraws consent part way through a visit, the rest of that visit keeps the consented treatment, and the withdrawal takes full effect from their next visit. The tracker stops reporting consent immediately. Other open windows of the same website stop too when the consent was remembered with `rememberConsentGiven()`; a window where `setConsentGiven()` was called keeps reporting it until it is reloaded.

## Reporting consent through the HTTP Tracking API

If you track server-side or with a [tracking API client](/guides/tracking-api-clients), send the `consent` parameter:

* `consent=1`: the visitor had given consent when the request was sent.
* Any other value, or no `consent` parameter: no consent is being signalled. This is not recorded as a refusal.

`consent` is set by your own tracking code and Matomo does not authenticate it, as with the other tracking API parameters. It only has an effect on a website with Hybrid Tracking turned on (see Step 1). There, the consent is recorded on the visit, so later requests of the same visit are measured as consenting even without the parameter.

See the [Tracking HTTP API reference](/api-reference/tracking-api).

## When consent arrives part way through a visit

A visitor often gives consent after the first page view has already been tracked under the exemption. Matomo decides what happens to that visit from where the visitor is when consent arrives:

* **Still on the page they arrived on:** the same visit continues, and Matomo fills in the campaign, referrer URL and search keyword from the arrival. It also fills in the screen resolution, the device model and the full browser and operating system versions if the request comes from the same device, and the less anonymised IP address and its location if the request comes from the same IP address (a server that sends consent without `cip` does not). The page view is not sent again and the visit is not counted twice. This applies whichever request carries the consent, including the ping the tracker sends when consent is given, or an event your banner sends from that page.
* **Already moved to another page:** a page view carrying consent starts a new visit. The earlier visit keeps the treatment it was measured under. The new visit has the User ID but no campaign or referrer, because the arrival URL and original referrer are no longer in the request, and it appears as a direct entry.
* **A request that cannot start a visit** (a ping, an event, a download, an outlink, a site search or a manual goal conversion) sent after the visitor has moved on changes nothing. The next page view starts the consenting visit.

Visits are only split this way on a website where a policy restricts something for consent to lift. Visit length is decided by the usual visit timeout. There is no separate setting for Hybrid Tracking.

Data withheld before consent is not kept by Matomo, so it cannot be recovered afterwards.

Your visitor's attribution cookie is a separate matter. Hybrid Tracking leaves your cookies as they are, so that cookie is written on the arrival page view, before consent is given, and a conversion in a later visit is credited from it. If you also call `disableCampaignParameters()`, the campaign is left out of that cookie until the visitor consents. When consent is given on the same page load and in the same visit, even after a single-page app changed the URL, the request that first carries it adds the arrival campaign to the cookie, so a later conversion is credited to the campaign rather than to the referring website. Consent given after a new page load does not add it. After the visitor withdraws consent, the stored campaign is no longer sent, and the attribution getters leave it out. A referrer stored before consent is sent with the consented requests that follow it; what the policy withholds is still decided per visit on the server.

### What a consenting visitor's counters include

A visit recorded with consent reports the visitor's real visit count, visitor type and time since their first visit, counting the visits they made before they consented. That is the recognition across page views the exemption allows and the reason to keep cookies: without it every visit would look like a first one.

Those counters are not data a compliance policy restricts, and the earlier visits themselves are not revealed — on a website whose policy disables the visits log, only the visits of visitors who gave consent are listed.

## Where consent is stored

Consent is stored in the `consent` column of the `log_visit` table (see the [database schema](/guides/database-schema)). It is `1` for a visit where consent was reported, and `NULL` where no consent was ever signalled. `NULL` does not mean consent was refused.

To report on consenting visitors, use the `consentState` [segment](/api-reference/reporting-api-segmentation) or the *Consent state* visit dimension. `consentState==consented` matches visits stored with consent, and `consentState==unknown` matches every other visit.

On a website whose compliance policy disables the visits log, turning on Hybrid Tracking also brings back the Visits Log, the Visitor Profile, the Real-time widget and map, and the Ecommerce log, with only the visits of visitors who gave consent. The GDPR tools can find and export these visits too, even with Hybrid Tracking off, so that their visitors' requests to access or erase their data can still be answered.

## Premium features

Where a compliance policy disables one of these features on a website with Hybrid Tracking, it stays available for visitors who have given consent. Where an administrator disabled the feature themselves, it stays disabled. With an earlier version of the plugin than the one listed, the policy applies to every visitor.

* **Heatmaps and Session Recordings** (from version 6.0.12): heatmaps and session recordings are kept instead of being deleted, and record only visitors who have given consent. When consent is given on the page the visitor arrived on, recording starts straight away. When it is given on a later page, recording starts with the next page view, which starts a new consenting visit.
* **A/B Testing** (from version 6.1.5): experiments are kept instead of being deleted, and run only for visitors who have given consent. Nothing is recorded for other visitors. Redirect experiments only enrol a visitor whose consent is remembered in a cookie on the Matomo host, so they enrol nobody where the website is on another host, such as with Matomo Cloud, or where consent is given with `requireConsent()`.
* **Advertising Conversion Export** (from version 6.0.8): click IDs are stored only for visits with consent. Exports can be created and downloaded again, and only contain conversions whose visit, and the visit of the click they are attributed to, had consent.

If you turn Hybrid Tracking off while the policy is still enforced, the heatmaps, session recordings and experiments kept for consenting visitors stop, and are deleted as the policy requires.

## Known limitations

* **Marketing Campaigns Reporting plugin:** its campaign dimensions are kept for consenting visitors from version 6.1.0. With an earlier version, they stay masked for every visitor.
* **Provider plugin:** when consent arrives on the page the visitor arrived on and the visit's IP address is taken again, the provider is detected again from version 6.0.4. With an earlier version, the visit keeps the provider detected from the anonymised IP address.
* **Roll-up websites** offer the setting but never receive tracking requests, so it has no effect on them.
* **Third-party cookie:** where the policy disables it (`use_third_party_id_cookie`), it stays off for consenting visitors too.
* **Page URLs with parameters the PII filter removes** are recorded under two URLs: the full one for consenting visitors and the cleaned one for the others. Page URL lookups, the Overlay and the search by full URL in the pages report find both and report them together.
* **Device Model and Screen Resolution reports**, and the `deviceModel` and `resolution` segments, are available again for a single website with Hybrid Tracking. When several websites are requested at once, they can stay unavailable.

## For plugin developers

If your plugin withholds data under a compliance policy, you can relax it for consenting visitors with the same rule core uses:

* `Piwik\Plugins\CoreHome\Columns\Consent::visitConsentApplies()` returns whether the visit's consent may relax what this request writes. Core uses it for every restriction consent lifts. It also covers later requests of the visit that do not repeat `consent=1`, and it leaves out a consent that arrives after the visitor moved on, because that consent starts a new visit. Call it once it is known whether the request starts a new visit: from a dimension's `onNewVisit()` or `onExistingVisit()`, or from a request processor's `afterRequestProcessed()`.
* `Piwik\Tracker\Request::hasConsent()` only returns whether this request reports consent. It returns `false` when Hybrid Tracking is off for the website or the website forces cookieless tracking, whatever the request reports. It does not check whether a policy is enforced.
* `Piwik\Tracker\Request::measuresConsentAwareAnalytics()` returns whether Hybrid Tracking is on for the request's website and the website does not force cookieless tracking.
* `Piwik\Plugins\PrivacyManager\Config::getConfiguredValue()` returns the value an administrator configured for one of PrivacyManager's privacy settings, such as `anonymizeReferrer`, without the stricter value a policy may enforce on top of it. Use it so that consent relaxes only what the policy requires and never what the administrator chose. It reads the tracker cache, so it is safe to call while tracking. It only supports the settings PrivacyManager caches for this and throws an exception for any other one.
* `Piwik\Plugins\PrivacyManager\Settings\ConsentAwareAnalytics::isMeasuredForSite()` returns the same for a website outside of a tracking request, for example to decide whether a report is available.
* The `Tracker.setVisitorIp` event has a third parameter, `$hasConsent` (default `false`), which is `true` when the IP is stored for a consenting visit.

In the JavaScript tracker, `isRestrictedDataConsentRequired()` returns whether the page called `requireConsentForRestrictedData()`. `hasVisitorConsented()` returns whether the visitor has given consent; `hasConsent()` does not, because it can be `true` before consent on such a page. To run code when consent is given, listen to the `ConsentGiven` event: `Matomo.on('ConsentGiven', function (tracker) {})`.

See the [developer changelog](/changelog) for the full list of API changes.
