<?php
$pageTitle = 'Cookie Policy — Drivrr Group';
$pageDescription = 'Cookie Policy for DrivrrGroup.com detailing strictly necessary storage and optional consent-based cookie categories.';
$canonicalPath = '/cookies.php';
$includeOrgSchema = false;

include __DIR__ . '/includes/head.php';
include __DIR__ . '/includes/header.php';
?>

<main>
  <section class="legal-hero">
    <div class="container">
      <h1>Cookie Policy</h1>
      <p>Last updated: December 2026 &middot; DrivrrGroup.com</p>
    </div>
  </section>

  <section class="legal-content">
    <div class="container legal-prose">
      <h2>1. How We Use Cookies &amp; Local Storage</h2>
      <p>DrivrrGroup.com follows Irish Data Protection Commission (DPC) guidance on cookies and similar technologies. No analytics or marketing cookies are set before you give explicit consent.</p>

      <h2>2. Cookie Categories</h2>
      <table class="cookie-table">
        <thead>
          <tr>
            <th>Category</th>
            <th>Purpose</th>
            <th>Default State</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><strong>Strictly Necessary</strong></td>
            <td>Stores your cookie consent choice (<code>dg_cookie_consent_v1</code> in browser local storage) with a timestamp so we respect your preference on return visits.</td>
            <td>Always active</td>
          </tr>
          <tr>
            <td><strong>Analytics</strong></td>
            <td>Reserved for privacy-respecting aggregate traffic measurement if enabled in the future. Never loaded without your opt-in consent.</td>
            <td>Off by default</td>
          </tr>
          <tr>
            <td><strong>Marketing</strong></td>
            <td>Reserved for campaign measurement if enabled in the future. Never loaded without your opt-in consent.</td>
            <td>Off by default</td>
          </tr>
        </tbody>
      </table>

      <h2>3. Managing or Withdrawing Consent</h2>
      <p>You can change or withdraw your consent at any time using the button below or via the <strong>Cookie Preferences</strong> link in the footer of every page.</p>
      <p>
        <button type="button" class="btn btn-dark" data-consent-manage>Manage Cookie Preferences</button>
      </p>

      <h2>4. Contact</h2>
      <p>If you have any questions about this Cookie Policy, email <a href="mailto:hello@drivrr.ie">hello@drivrr.ie</a>.</p>
    </div>
  </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
