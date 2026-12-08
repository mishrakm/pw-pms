<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$captcha_left = random_int(1, 9);
$captcha_right = random_int(1, 9);
$_SESSION['contact_captcha_answer'] = $captcha_left + $captcha_right;

$page_title = 'Contact — PlusWealth PMS';
include 'header.php';
?>

<section class="section-wrap" id="contact">
  <div class="inner">
    <div style="max-width:880px;margin:0 auto;">
      <?php if (isset($_GET['sent'])): ?>
        <?php if ($_GET['sent'] == '1'): ?>
          <div style="padding:14px 18px;border:1px solid var(--green);background:rgba(34,197,94,0.06);color:var(--green);border-radius:6px;margin-bottom:18px;">Thank you — your message was sent. We'll contact you shortly.</div>
        <?php else: ?>
          <div style="padding:14px 18px;border:1px solid var(--red);background:rgba(248,113,113,0.06);color:var(--red);border-radius:6px;margin-bottom:18px;">Sorry — we couldn't send your message. Please try again or email <a href="mailto:pmscompliance@pluswealth.com">pmscompliance@pluswealth.com</a>.</div>
        <?php endif; ?>
      <?php endif; ?>

      <h2 class="s-title">Get in touch</h2>
      <p class="s-body">Leave your details and we will reach out to schedule a conversation.</p>
      <p id="contact-required-note">An asterisk (*) indicates a required field.</p>

      <form action="assets/mail.php" method="POST" id="contact-form" class="contact-form" novalidate style="margin-top:18px;">
        <div id="contact-errors" role="alert" aria-live="assertive"></div>
        <div class="contact-grid">
          <div class="contact-field">
            <label for="name">Name <abbr title="required">*</abbr></label>
            <input type="text" id="name" name="name" autocomplete="name" required aria-required="true" aria-describedby="name-error" />
            <p id="name-error" class="field-error"></p>
          </div>
          <div class="contact-field">
            <label for="email">Email <abbr title="required">*</abbr></label>
            <input type="email" id="email" name="email" autocomplete="email" required aria-required="true" aria-describedby="email-error" placeholder="example@domain.com" />
            <p id="email-error" class="field-error"></p>
          </div>
          <div class="contact-field">
            <label for="phone">Phone <abbr title="required">*</abbr></label>
            <input type="tel" id="phone" name="phone" autocomplete="tel" inputmode="numeric" required aria-required="true" aria-describedby="phone-error" placeholder="10-digit number" />
            <p id="phone-error" class="field-error"></p>
          </div>
          <div class="contact-field">
            <label for="captcha">What is <?php echo $captcha_left; ?> + <?php echo $captcha_right; ?>? <abbr title="required">*</abbr></label>
            <input type="number" id="captcha" name="captcha" required aria-required="true" aria-describedby="captcha-error" inputmode="numeric" autocomplete="off" />
            <p id="captcha-error" class="field-error"></p>
          </div>
        </div>
        <div style="margin-top:16px;">
          <button type="submit" class="btn-gold">SEND MESSAGE</button>
        </div>
      </form>
    </div>
  </div>
</section>

<?php include 'footer.php'; ?>
